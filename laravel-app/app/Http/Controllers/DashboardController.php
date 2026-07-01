<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Member;
use App\Models\Product;
use App\Models\SecurityLog;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Admin dashboard
     */
    public function adminDashboard()
    {
        // Total omset (revenue)
        $totalRevenue = Transaction::where('payment_status', 'completed')
            ->sum('total');

        // Total transactions
        $totalTransactions = Transaction::count();

        // Total members
        $totalMembers = Member::count();

        // Transactions this month
        $monthlyRevenue = Transaction::where('payment_status', 'completed')
            ->whereMonth('created_at', Carbon::now()->month)
            ->sum('total');

        // Recent transactions
        $recentTransactions = Transaction::with('cashier')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Security events
        $recentSecurityEvents = SecurityLog::where('detected_attack', true)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Chart data - Daily transactions
        $dailyTransactions = Transaction::selectRaw('DATE(created_at) as date, COUNT(*) as count, SUM(total) as total')
            ->where('payment_status', 'completed')
            ->whereDate('created_at', '>=', Carbon::now()->subDays(30))
            ->groupBy('date')
            ->get();

        // Fake money detection stats
        $fakeMoneyStats = \App\Models\FakeMoneyLog::selectRaw('result, COUNT(*) as count')
            ->groupBy('result')
            ->get();

        return view('admin.dashboard', [
            'totalRevenue' => $totalRevenue,
            'totalTransactions' => $totalTransactions,
            'totalMembers' => $totalMembers,
            'monthlyRevenue' => $monthlyRevenue,
            'recentTransactions' => $recentTransactions,
            'recentSecurityEvents' => $recentSecurityEvents,
            'dailyTransactions' => $dailyTransactions,
            'fakeMoneyStats' => $fakeMoneyStats,
        ]);
    }

    /**
     * Cashier dashboard
     */
    public function cashierDashboard()
    {
        // Today's transactions
        $todayTransactions = Transaction::where('cashier_id', auth()->id())
            ->whereDate('created_at', today())
            ->get();

        $todayRevenue = $todayTransactions->sum('total');
        $todayCount = $todayTransactions->count();

        // Products available
        $products = Product::where('stock', '>', 0)->get();

        // Recent transactions by this cashier
        $recentTransactions = Transaction::where('cashier_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('kasir.dashboard', [
            'todayRevenue' => $todayRevenue,
            'todayCount' => $todayCount,
            'products' => $products,
            'recentTransactions' => $recentTransactions,
        ]);
    }
}
