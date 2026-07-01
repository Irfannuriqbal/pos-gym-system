<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Contract;
use App\Models\SecurityLog;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class MembershipController extends Controller
{
    /**
     * Show membership registration form
     */
    public function create()
    {
        return view('kasir.membership.create', [
            'packages' => Member::packages(),
        ]);
    }

    /**
     * Store new member
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'nik' => 'required|string|size:16|unique:members',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email',
            'membership_package' => 'required|in:basic,standard,premium',
            'duration_months' => 'required|integer|min:1|max:36',
            'signature' => 'required|image|mimes:jpeg,png|max:2048',
        ]);

        // Validate NIK format (simple check)
        if (!preg_match('/^[0-9]{16}$/', $validated['nik'])) {
            return back()->withErrors(['nik' => 'NIK must be 16 digits']);
        }

        // Upload and store signature
        $signaturePath = null;
        if ($request->hasFile('signature')) {
            $file = $request->file('signature');
            $filename = 'signature_' . time() . '.' . $file->getClientOriginalExtension();
            $signaturePath = $file->storeAs('signatures', $filename);
        }

        $member = Member::create([
            'name' => $validated['name'],
            'nik' => $validated['nik'],
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'membership_package' => $validated['membership_package'],
            'duration_months' => $validated['duration_months'],
            'start_date' => Carbon::now(),
            'end_date' => Carbon::now()->addMonths((int) $validated['duration_months']),
            'signature_path' => $signaturePath,
            'status' => 'active',
        ]);

        // Generate contract automatically
        $this->generateContract($member);

        // Log membership creation
        SecurityLog::logEvent(
            'Member Created',
            "New member {$member->name} registered with signature upload",
            'info',
            'membership'
        );

        return redirect()->route('kasir-membership-review-contract', $member->id)
            ->with('success', 'Member registered successfully. Please review contract.');
    }

    /**
     * Generate contract PDF
     */
    private function generateContract(Member $member)
    {
        $contract = Contract::create([
            'member_id' => $member->id,
            'contract_number' => Contract::generateContractNumber(),
            'contract_type' => 'membership',
            'status' => 'draft',
            'created_by' => auth()->id(),
        ]);

        // Generate PDF
        $html = view('kasir.membership.contract-template', [
            'member' => $member,
            'contract' => $contract,
        ])->render();

        $pdf = Pdf::loadHTML($html)
            ->setOption('isHtml5ParserEnabled', true)
            ->setOption('isRemoteEnabled', true);

        $filename = "contract_{$contract->contract_number}.pdf";
        $path = storage_path("app/contracts/{$filename}");

        $pdf->save($path);

        $contract->file_path = "contracts/{$filename}";
        $contract->save();

        return $contract;
    }

    /**
     * Show contract review page
     */
    public function reviewContract($memberId)
    {
        $member = Member::findOrFail($memberId);
        $contract = $member->contract;

        if (!$contract) {
            return redirect()->back()->withErrors('Contract not found');
        }

        return view('kasir.membership.review-contract', [
            'member' => $member,
            'contract' => $contract,
        ]);
    }

    /**
     * Download contract PDF (inline viewer)
     */
    public function downloadContract($memberId)
    {
        $member = Member::findOrFail($memberId);
        $contract = $member->contract;

        if (!$contract) {
            return redirect()->back()->withErrors('Contract not found');
        }

        // Generate fresh PDF to ensure signature is included
        $html = view('kasir.membership.contract-template', [
            'member' => $member,
            'contract' => $contract,
        ])->render();

        $pdf = Pdf::loadHTML($html)
            ->setOption('isHtml5ParserEnabled', true)
            ->setOption('isRemoteEnabled', true);

        // Log download
        SecurityLog::logEvent(
            'Contract Downloaded',
            "Contract for member {$member->name} downloaded",
            'info',
            'membership'
        );

        return $pdf->stream("contract_{$contract->contract_number}.pdf");
    }

    /**
     * Finalize contract (sign and confirm)
     */
    public function finalize($memberId)
    {
        $member = Member::findOrFail($memberId);
        $contract = $member->contract;

        if (!$contract) {
            return redirect()->back()->withErrors('Contract not found');
        }

        // Update contract status to signed
        $contract->status = 'signed';
        $contract->save();

        // Log contract finalization
        SecurityLog::logEvent(
            'Contract Finalized',
            "Contract {$contract->contract_number} for member {$member->name} finalized and signed",
            'info',
            'membership'
        );

        return redirect()->route('kasir-membership-show', $member->id)
            ->with('success', 'Kontrak telah disimpan dan ditandatangani. Member siap untuk pembayaran.');
    }

    /**
     * List all members
     */
    public function index()
    {
        $members = Member::paginate(15);
        return view('kasir.membership.list', ['members' => $members]);
    }

    /**
     * View member details
     */
    public function show($memberId)
    {
        $member = Member::with('contract')->findOrFail($memberId);
        return view('kasir.membership.show', ['member' => $member]);
    }
}
