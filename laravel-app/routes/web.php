<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\POSController;
use App\Http\Controllers\MembershipController;
use App\Http\Controllers\SecurityController;
use App\Http\Controllers\FakeMoneyController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Authentication Routes (Rate Limited)
Route::middleware(['guest'])->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.post')
        ->middleware('throttle:5,1'); // 5 attempts per 1 minute

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.post')
        ->middleware('throttle:3,1');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

// Authenticated Routes with Security Stack
Route::middleware([
    'auth',                          // Check authentication
    'check.session.timeout',         // Check session not expired
    'security.header',               // Add security headers
    'validate.input',                // Sanitize input (XSS prevention)
    'audit.log',                     // Log requests
])->group(function () {

    // Admin Routes (Role-Protected)
    Route::middleware([
        'role:admin',                // Check admin role
        'detect.attacks',            // Detect attack patterns
    ])->prefix('admin')->name('admin-')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'adminDashboard'])->name('dashboard');

        // Security & Audit Logs
        Route::prefix('security')->name('security-')->group(function () {
            Route::get('/audit-log', [SecurityController::class, 'auditLog'])->name('audit-log');
            Route::get('/monitoring', [SecurityController::class, 'monitoring'])->name('monitoring');
            Route::get('/pentest', [SecurityController::class, 'pentestSimulation'])->name('pentest');
            Route::get('/pentest-results', [SecurityController::class, 'pentestResults'])->name('pentest-results');

            // Pentest Endpoints (Rate Limited)
            Route::post('/test-idor', [SecurityController::class, 'testIDOR'])
                ->name('test-idor')
                ->middleware('throttle:10,1');

            Route::post('/test-price-manipulation', [SecurityController::class, 'testPriceManipulation'])
                ->name('test-price-manipulation')
                ->middleware('throttle:10,1');

            Route::post('/test-privilege-escalation', [SecurityController::class, 'testPrivilegeEscalation'])
                ->name('test-privilege-escalation')
                ->middleware('throttle:10,1');
        });

        // Fake Money Detection
        Route::prefix('fake-money')->name('fake-money-')->group(function () {
            Route::get('/history', [FakeMoneyController::class, 'history'])->name('history');
            Route::get('/statistics', [FakeMoneyController::class, 'statistics'])->name('statistics');
            Route::get('/export', [FakeMoneyController::class, 'export'])->name('export');
            Route::get('/details/{log}', [FakeMoneyController::class, 'details'])->name('details');
            Route::post('/clear/{log}', [FakeMoneyController::class, 'clear'])->name('clear');
        });

        // Product Management (simple CRUD)
        Route::resource('products', \App\Http\Controllers\ProductController::class);
    });

    // Kasir Routes (Role-Protected)
    Route::middleware([
        'role:kasir',                // Check kasir role
        'detect.attacks',            // Detect attack patterns
    ])->prefix('kasir')->name('kasir-')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'cashierDashboard'])->name('dashboard');

        // POS System (Rate Limited)
        Route::prefix('pos')->name('pos-')->group(function () {
            Route::get('/', [POSController::class, 'index'])->name('index');

            Route::post('/create-transaction', [POSController::class, 'createTransaction'])
                ->name('create-transaction')
                ->middleware('throttle:60,1');

            Route::post('/add-item', [POSController::class, 'addItem'])
                ->name('add-item')
                ->middleware('throttle:120,1');

            Route::post('/remove-item', [POSController::class, 'removeItem'])
                ->name('remove-item')
                ->middleware('throttle:120,1');

            Route::post('/complete-transaction', [POSController::class, 'completeTransaction'])
                ->name('complete-transaction')
                ->middleware('throttle:60,1');

            Route::get('/receipt/{transaction}', [POSController::class, 'printReceipt'])->name('print-receipt');
            Route::get('/history', [POSController::class, 'history'])->name('history');
            Route::get('/transaction/{transaction}', [POSController::class, 'getTransaction'])->name('get-transaction');
        });

        // Membership System (Rate Limited)
        Route::prefix('membership')->name('membership-')->group(function () {
            Route::get('/register', [MembershipController::class, 'create'])->name('create');

            Route::post('/store', [MembershipController::class, 'store'])
                ->name('store')
                ->middleware('throttle:10,1');

            Route::get('/{member}/review-contract', [MembershipController::class, 'reviewContract'])->name('review-contract');

            Route::get('/{member}/download-contract', [MembershipController::class, 'downloadContract'])->name('download-contract');

            Route::post('/{member}/finalize', [MembershipController::class, 'finalize'])
                ->name('finalize')
                ->middleware('throttle:10,1');

            Route::get('/list', [MembershipController::class, 'index'])->name('list');
            Route::get('/{member}', [MembershipController::class, 'show'])->name('show');
        });

        // Fake Money Scanner (Rate Limited)
        Route::prefix('fake-money')->name('fake-money-')->group(function () {
            Route::get('/scanner', [FakeMoneyController::class, 'scanner'])->name('scanner');

            Route::post('/detect', [FakeMoneyController::class, 'detect'])
                ->name('detect')
                ->middleware('throttle:30,1');
        });
    });

    // Shared Routes (both admin and kasir)
    Route::get('/', function () {
        if (auth()->user()->isAdmin()) {
            return redirect()->route('admin-dashboard');
        }
        return redirect()->route('kasir-dashboard');
    })->name('home');
});

// Error Pages
Route::view('/unauthorized', 'errors.unauthorized')->name('unauthorized');
Route::view('/forbidden', 'errors.forbidden')->name('forbidden');
