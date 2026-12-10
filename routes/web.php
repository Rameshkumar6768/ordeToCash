<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebDashboardController;
use App\Http\Controllers\ShipmentController;
use App\Http\Controllers\InvoiceController;

// Auth
Route::get('/login',  [WebDashboardController::class, 'showLogin'])->name('login');
Route::post('/login', [WebDashboardController::class, 'login'])->name('web.login');
Route::post('/logout', [WebDashboardController::class, 'logout'])->name('web.logout');

// Dashboard (requires auth)
Route::middleware('auth')->group(function () {
    Route::get('/', [WebDashboardController::class, 'index'])->name('dashboard');
    Route::post('/switch-user', [WebDashboardController::class, 'switchUser'])->name('web.switch-user');

    // Sales Orders
    Route::post('/web/orders', [WebDashboardController::class, 'createOrder'])->name('web.orders.create');
    Route::post('/web/orders/{id}/release', [WebDashboardController::class, 'releaseHold'])->name('web.orders.release');
    Route::post('/web/orders/{id}/cancel', [WebDashboardController::class, 'cancelOrder'])->name('web.orders.cancel');

    // Inventory Inward
    Route::post('/web/inventory/inward', [WebDashboardController::class, 'recordInward'])->name('web.inventory.inward');

    // Shipments & Challan
    Route::post('/web/shipments', [WebDashboardController::class, 'createShipment'])->name('web.shipments.create');
    Route::get('/web/shipments/{id}/challan', [ShipmentController::class, 'challan'])->name('web.shipments.challan');

    // Invoices & Print
    Route::post('/web/shipments/{id}/invoice', [WebDashboardController::class, 'generateInvoice'])->name('web.invoices.generate');
    Route::get('/web/invoices/{id}/print', [InvoiceController::class, 'print'])->name('web.invoices.print');

    // Returns & Credit Notes
    Route::post('/web/returns', [WebDashboardController::class, 'processReturn'])->name('web.returns.create');

    // Payments
    Route::post('/web/payments', [WebDashboardController::class, 'recordPayment'])->name('web.payments.create');
    Route::post('/web/invoices/{id}/pay', [WebDashboardController::class, 'quickPayInvoice'])->name('web.invoices.pay');

    // Customers CRUD
    Route::post('/web/customers', [WebDashboardController::class, 'storeCustomer'])->name('web.customers.store');
    Route::put('/web/customers/{id}', [WebDashboardController::class, 'updateCustomer'])->name('web.customers.update');
    Route::delete('/web/customers/{id}', [WebDashboardController::class, 'destroyCustomer'])->name('web.customers.destroy');

    // Products CRUD
    Route::post('/web/products', [WebDashboardController::class, 'storeProduct'])->name('web.products.store');
    Route::put('/web/products/{id}', [WebDashboardController::class, 'updateProduct'])->name('web.products.update');
    Route::delete('/web/products/{id}', [WebDashboardController::class, 'destroyProduct'])->name('web.products.destroy');

    // Warehouses CRUD
    Route::post('/web/warehouses', [WebDashboardController::class, 'storeWarehouse'])->name('web.warehouses.store');
    Route::put('/web/warehouses/{id}', [WebDashboardController::class, 'updateWarehouse'])->name('web.warehouses.update');
    Route::delete('/web/warehouses/{id}', [WebDashboardController::class, 'destroyWarehouse'])->name('web.warehouses.destroy');
});
