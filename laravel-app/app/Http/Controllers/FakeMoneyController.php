<?php

namespace App\Http\Controllers;

use App\Models\FakeMoneyLog;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class FakeMoneyController extends Controller
{
    /**
     * Show fake money scanner page
     */
    public function scanner()
    {
        return view('kasir.fake-money.scanner');
    }

    /**
     * Handle image upload and detection
     */
    public function detect(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg|max:5120',
            'transaction_id' => 'nullable|exists:transactions,id',
        ]);

        // Save image temporarily
        $image = $request->file('image');
        $imagePath = $image->store('fake-money-scans', 'local');
        $imageFullPath = storage_path("app/{$imagePath}");

        try {
            // Call Python Flask API for detection
            $response = Http::timeout(30)
                ->post(env('FLASK_API_URL') . env('FLASK_API_FAKE_MONEY_DETECTION'), [
                    'image_path' => $imageFullPath,
                ])
                ->json();

            if (isset($response['success']) && $response['success'] === false) {
                return response()->json([
                    'success' => false,
                    'error' => $response['error'] ?? 'Deteksi gagal: respons API tidak valid.',
                ], 500);
            }

            $status = $response['status'] ?? null;
            if ($status === 'Kemungkinan Asli') {
                $result = 'genuine';
                $isDetectedAsFake = false;
            } elseif ($status === 'Terindikasi Palsu') {
                $result = 'fake';
                $isDetectedAsFake = true;
            } else {
                $result = $response['result'] ?? 'uncertain';
                $isDetectedAsFake = $response['is_fake'] ?? false;
            }

            $confidence = $response['confidence'] ?? 0.5;

            // Log the detection
            $fakeMoneyLog = FakeMoneyLog::create([
                'transaction_id' => $request->input('transaction_id'),
                'scan_image_path' => $imagePath,
                'result' => $result,
                'confidence' => $confidence,
                'is_detected_as_fake' => $isDetectedAsFake,
            ]);

            // If associated with transaction
            if ($request->input('transaction_id')) {
                $transaction = Transaction::find($request->input('transaction_id'));
                if ($transaction && $isDetectedAsFake) {
                    // Flag transaction for review
                    $transaction->payment_status = 'pending_review';
                    $transaction->notes = 'Fake money detected. Requires manual review.';
                    $transaction->save();

                    \App\Models\SecurityLog::logEvent(
                        'Fake Money Detected',
                        "Fake money detected in transaction {$transaction->transaction_number}",
                        'danger',
                        'fake_money_detection',
                        true
                    );
                }
            }

            return response()->json([
                'success' => true,
                'result' => FakeMoneyLog::results()[$result] ?? $result,
                'is_fake' => $isDetectedAsFake,
                'confidence' => round($confidence * 100, 2),
                'message' => $this->getDetectionMessage($result, $isDetectedAsFake),
                'details' => $response['details'] ?? null,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Failed to process image: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get detection message
     */
    private function getDetectionMessage($result, $isFake)
    {
        if ($isFake) {
            return '⚠️ PERINGATAN: Uang terindikasi palsu! Transaksi ditolak.';
        }

        if ($result === 'genuine') {
            return '✓ Uang kemungkinan asli. Transaksi dapat dilanjutkan.';
        }

        return '? Hasil tidak pasti. Silakan lakukan verifikasi manual.';
    }

    /**
     * Get detection history
     */
    public function history()
    {
        $logs = FakeMoneyLog::with('transaction')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.fake-money.history', ['logs' => $logs]);
    }

    /**
     * Statistics
     */
    public function statistics()
    {
        $stats = [
            'total_scans' => FakeMoneyLog::count(),
            'genuine' => FakeMoneyLog::where('result', 'genuine')->count(),
            'fake' => FakeMoneyLog::where('result', 'fake')->count(),
            'uncertain' => FakeMoneyLog::where('result', 'uncertain')->count(),
            'detection_rate' => FakeMoneyLog::where('is_detected_as_fake', true)->count(),
        ];

        return view('admin.fake-money.statistics', ['stats' => $stats]);
    }

    /**
     * Export fake money detection history to CSV
     */
    public function export()
    {
        $logs = FakeMoneyLog::with('transaction')
            ->orderBy('created_at', 'desc')
            ->get();

        $filename = 'fake-money-detection-history-' . now()->format('Y-m-d-H-i-s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($logs) {
            $file = fopen('php://output', 'w');

            // CSV headers
            fputcsv($file, [
                'Date & Time',
                'Transaction ID',
                'Amount',
                'Status',
                'Confidence Score',
                'Detection Details'
            ]);

            // CSV data
            foreach ($logs as $log) {
                fputcsv($file, [
                    $log->created_at->format('Y-m-d H:i:s'),
                    $log->transaction->transaction_id ?? 'N/A',
                    $log->transaction->amount ?? 0,
                    $log->status,
                    $log->confidence_score ?? 'N/A',
                    $log->detection_details ?? ''
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Get details of a specific fake money detection log
     */
    public function details(FakeMoneyLog $log)
    {
        return response()->json([
            'id' => $log->id,
            'status' => $log->status,
            'confidence_score' => $log->confidence_score,
            'detection_details' => $log->detection_details,
            'raw_data' => $log->raw_data,
            'created_at' => $log->created_at->format('Y-m-d H:i:s'),
            'transaction' => $log->transaction ? [
                'id' => $log->transaction->id,
                'transaction_id' => $log->transaction->transaction_id,
                'amount' => $log->transaction->amount,
            ] : null
        ]);
    }

    /**
     * Clear a fake money detection (mark as cleared)
     */
    public function clear(FakeMoneyLog $log)
    {
        $log->update(['status' => 'cleared']);

        return response()->json([
            'success' => true,
            'message' => 'Detection cleared successfully'
        ]);
    }
}
