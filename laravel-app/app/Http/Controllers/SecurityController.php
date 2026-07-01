<?php

namespace App\Http\Controllers;

use App\Models\SecurityLog;
use App\Models\FakeMoneyLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class SecurityController extends Controller
{
    /**
     * Show security audit log
     */
    public function auditLog()
    {
        $logs = SecurityLog::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(50);

        return view('admin.security.audit-log', ['logs' => $logs]);
    }

    /**
     * Show security monitoring dashboard
     */
    public function monitoring()
    {
        // Recent attacks
        $recentAttacks = SecurityLog::where('detected_attack', true)
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();

        // Attack statistics
        $attackStats = SecurityLog::selectRaw('module, COUNT(*) as count')
            ->where('detected_attack', true)
            ->groupBy('module')
            ->get();

        // Severity statistics
        $severityStats = SecurityLog::selectRaw('severity, COUNT(*) as count')
            ->groupBy('severity')
            ->get();

        return view('admin.security.monitoring', [
            'recentAttacks' => $recentAttacks,
            'attackStats' => $attackStats,
            'severityStats' => $severityStats,
        ]);
    }

    /**
     * Show pentest simulation page
     */
    public function pentestSimulation()
    {
        return view('admin.security.pentest-simulation');
    }

    /**
     * PENTEST 1: IDOR (Insecure Direct Object Reference) Simulation
     */
    public function testIDOR(Request $request)
    {
        $transactionId = $request->input('transaction_id');

        // Simulate vulnerable endpoint that doesn't check authorization
        $transaction = \App\Models\Transaction::find($transactionId);

        if (!$transaction) {
            return response()->json(['error' => 'Transaction not found'], 404);
        }

        // SECURITY CHECK: Check if user owns this transaction or is admin
        if ($transaction->cashier_id !== auth()->id() && !auth()->user()->isAdmin()) {
            // Log the attack attempt
            SecurityLog::logEvent(
                'IDOR Attack Detected',
                "User attempted IDOR attack accessing transaction {$transactionId}",
                'danger',
                'pentest',
                true
            );

            return response()->json([
                'vulnerable' => false,
                'message' => 'IDOR Protection Active: Access Denied',
                'attack_detected' => true,
            ]);
        }

        return response()->json([
            'vulnerable' => false,
            'transaction' => $transaction,
            'message' => 'Authorized access granted',
        ]);
    }

    /**
     * PENTEST 2: Price Manipulation Simulation
     */
    public function testPriceManipulation(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'manipulated_price' => 'required|numeric',
        ]);

        // Try to use manipulated price
        $product = \App\Models\Product::find($request->product_id);
        $validPrice = \App\Models\Product::getValidPrice($request->product_id);

        if ($request->manipulated_price != $validPrice) {
            // Log the attack attempt
            SecurityLog::logEvent(
                'Price Manipulation Detected',
                "User attempted price manipulation. Product ID: {$request->product_id}, Manipulated Price: {$request->manipulated_price}, Valid Price: {$validPrice}",
                'danger',
                'pentest',
                true
            );

            return response()->json([
                'vulnerable' => false,
                'message' => 'Price Manipulation Protection Active: Price Validation Failed',
                'attack_detected' => true,
                'expected_price' => $validPrice,
                'received_price' => $request->manipulated_price,
            ]);
        }

        return response()->json([
            'vulnerable' => false,
            'message' => 'Price matched database value',
        ]);
    }

    /**
     * PENTEST 3: Privilege Escalation Simulation
     */
    public function testPrivilegeEscalation(Request $request)
    {
        $targetRole = $request->input('target_role', 'admin');
        $user = auth()->user();

        // Try to escalate privileges by modifying role in request
        if ($user->role !== $targetRole) {
            // Log the attack attempt
            SecurityLog::logEvent(
                'Privilege Escalation Detected',
                "User {$user->email} attempted privilege escalation to role: {$targetRole}",
                'critical',
                'pentest',
                true
            );

            return response()->json([
                'vulnerable' => false,
                'message' => 'Privilege Escalation Protection Active: Unauthorized Role Change Blocked',
                'attack_detected' => true,
                'current_role' => $user->role,
                'attempted_role' => $targetRole,
            ]);
        }

        return response()->json([
            'vulnerable' => false,
            'message' => 'User already has this role',
        ]);
    }

    /**
     * Pentest simulation results
     */
    public function pentestResults()
    {
        $attackAttempts = SecurityLog::where('module', 'pentest')
            ->where('detected_attack', true)
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.security.pentest-results', ['attackAttempts' => $attackAttempts]);
    }
}
