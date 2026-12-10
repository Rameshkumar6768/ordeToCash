<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\SalesOrderController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\ShipmentController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\ReturnController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReportController;

// Authentication endpoint for API / testing
Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (Auth::attempt($credentials)) {
        $user = Auth::user()->load(['roles', 'company']);
        return response()->json([
            'message' => 'Login successful',
            'user' => $user,
        ]);
    }

    return response()->json(['message' => 'Invalid credentials'], 401);
});

// Authenticated Routes
Route::middleware(['auth', 'company'])->group(function () {
    // Current authenticated user profile
    Route::get('/me', function (Request $request) {
        return response()->json($request->user()->load(['roles', 'company']));
    });

    // Sales Orders
    Route::get('/orders', [SalesOrderController::class, 'index']);
    Route::post('/orders', [SalesOrderController::class, 'store']);
    Route::get('/orders/{id}', [SalesOrderController::class, 'show']);
    Route::post('/orders/{id}/confirm', [SalesOrderController::class, 'confirm']);
    Route::post('/orders/{id}/release', [SalesOrderController::class, 'release']);
    Route::post('/orders/{id}/cancel', [SalesOrderController::class, 'cancel']);

    // Inventory
    Route::post('/inventory/inward', [InventoryController::class, 'inward']);
    Route::get('/inventory/summary', [InventoryController::class, 'stockSummary']);

    // Stage 2: Shipments & Delivery Challans
    Route::get('/shipments', [ShipmentController::class, 'index']);
    Route::post('/shipments', [ShipmentController::class, 'store']);
    Route::get('/shipments/{id}', [ShipmentController::class, 'show']);

    // Stage 2: Invoices & Tax Calculations
    Route::get('/invoices', [InvoiceController::class, 'index']);
    Route::post('/invoices', [InvoiceController::class, 'store']);
    Route::get('/invoices/{id}', [InvoiceController::class, 'show']);

    // Stage 3: Customer Returns & Credit Notes
    Route::get('/returns', [ReturnController::class, 'index']);
    Route::post('/returns', [ReturnController::class, 'store']);
    Route::get('/returns/{id}', [ReturnController::class, 'show']);

    // Stage 3: Customer Payments
    Route::get('/payments', [PaymentController::class, 'index']);
    Route::post('/payments', [PaymentController::class, 'store']);
    Route::get('/payments/{id}', [PaymentController::class, 'show']);

    // Stage 3: Reports
    Route::get('/reports/customer-ledger/{customerId}', [ReportController::class, 'customerLedger']);
    Route::get('/reports/ageing', [ReportController::class, 'ageingReport']);
    Route::get('/reports/stock-valuation', [ReportController::class, 'stockValuation']);
    Route::get('/reports/gross-margin', [ReportController::class, 'grossMargin']);
    Route::get('/reports/backorders', [ReportController::class, 'backorders']);
});
