<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\StockInController;
use App\Http\Controllers\StockOutController;
use App\Http\Controllers\StockOpeningController;
use App\Http\Controllers\StockReportController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\PushSubscriptionController;
use App\Http\Controllers\StockAdjustmentController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\FormDraftController;
use App\Http\Controllers\ItemReportController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/audit-logs', [AuditLogController::class, 'index'])
    ->name('audit-logs.index');

    Route::resource('items', ProductController::class)
        ->except(['show']);


    Route::get('/items/{item}/details', [ProductController::class, 'details'])
    ->name('items.details');

    Route::post('/stock-in/add-product', [ProductController::class, 'storeFromStockIn'])
    ->name('stock-in.product.store');
    
    Route::resource('suppliers', SupplierController::class)
    ->except(['show']);


   // Stock In
Route::get('/stock-in', [StockInController::class, 'index'])
    ->name('stock-in.index');

Route::get('/stock-in/create', [StockInController::class, 'create'])
    ->name('stock-in.create');

Route::post('/stock-in', [StockInController::class, 'store'])
    ->name('stock-in.store');

Route::get('/stock-in/product-lookup', [StockInController::class, 'lookupProduct'])
    ->name('stock-in.product-lookup');

Route::post('/stock-in/suppliers', [StockInController::class, 'storeSupplier'])
    ->name('stock-in.suppliers.store');

    Route::get('/stock-in/{referenceNo}/edit', [StockInController::class, 'edit'])
    ->name('stock-in.edit');

Route::put('/stock-in/{referenceNo}', [StockInController::class, 'update'])
    ->name('stock-in.update');

Route::delete('/stock-in/{referenceNo}', [StockInController::class, 'destroy'])
    ->name('stock-in.destroy');


    Route::get('/stock-in/deleted', [StockInController::class, 'deleted'])
    ->name('stock-in.deleted');

Route::patch('/stock-in/{referenceNo}/restore', [StockInController::class, 'restore'])
    ->name('stock-in.restore');






    // Stock Opening
Route::get('/stock-opening', [StockOpeningController::class, 'index'])
    ->name('stock-opening.index');

Route::get('/stock-opening/product-lookup', [StockOpeningController::class, 'lookupProduct'])
    ->name('stock-opening.product-lookup');

Route::post('/stock-opening', [StockOpeningController::class, 'store'])
    ->name('stock-opening.store');



    // Stock Adjustment
Route::get('/stock-adjustment', [StockAdjustmentController::class, 'index'])
    ->name('stock-adjustment.index');

Route::get('/stock-adjustment/product-lookup', [StockAdjustmentController::class, 'lookupProduct'])
    ->name('stock-adjustment.product-lookup');

Route::post('/stock-adjustment', [StockAdjustmentController::class, 'store'])
    ->name('stock-adjustment.store');
    
Route::get('/stock-in/check-reference', [StockInController::class, 'checkReference'])
    ->name('stock-in.check-reference');

// Stock Adjustment Report
Route::get('/stock-adjustment-report', [StockAdjustmentController::class, 'report'])
    ->name('stock-adjustment-report.index');

    // Stock Out
Route::get('/stock-out', [StockOutController::class, 'index'])
    ->name('stock-out.index');

Route::get('/stock-out/create', [StockOutController::class, 'create'])
    ->name('stock-out.create');

Route::post('/stock-out', [StockOutController::class, 'store'])
    ->name('stock-out.store');

Route::get('/stock-out/product-lookup', [StockOutController::class, 'lookupProduct'])
    ->name('stock-out.product-lookup');

Route::get('/stock-out/{referenceNo}/edit', [StockOutController::class, 'edit'])
    ->name('stock-out.edit');

Route::put('/stock-out/{referenceNo}', [StockOutController::class, 'update'])
    ->name('stock-out.update');

Route::delete('/stock-out/{referenceNo}', [StockOutController::class, 'destroy'])
    ->name('stock-out.destroy');



    // Stock Report
Route::get('/stock-report', [StockReportController::class, 'index'])
    ->name('stock-report.index');

// Stock Opening Report
Route::get('/stock-opening-report', [StockReportController::class, 'stockOpeningReport'])
    ->name('stock-opening-report.index');

// Stock In Report
Route::get('/stock-in-report', [StockReportController::class, 'stockInReport'])
    ->name('stock-in-report.index');

// Stock Out Report
Route::get('/stock-out-report', [StockReportController::class, 'stockOutReport'])
    ->name('stock-out-report.index');

Route::get('/stock-report/stock-in/{id}', [StockReportController::class, 'showStockIn'])
    ->name('stock-report.stock-in.show');

Route::get('/stock-report/stock-out/{id}', [StockReportController::class, 'showStockOut'])
    ->name('stock-report.stock-out.show');

Route::get('/stock-report/product/{id}', [StockReportController::class, 'showProduct'])
    ->name('stock-report.product.show');


    //categories
    Route::resource('categories', CategoryController::class)->except(['show']);

    //unit
    Route::resource('units', UnitController::class)->except(['show']);


    // Notifications

Route::get('/notifications', function () {

    $notifications = Auth::user()
        ->notifications()
        ->latest()
        ->paginate(15);

    return view('notifications.index', compact('notifications'));

})->name('notifications.index');


Route::post('/notifications/{id}/read', function ($id) {

    $notification = Auth::user()
        ->notifications()
        ->where('id', $id)
        ->firstOrFail();

    $notification->markAsRead();

    return back();

})->name('notifications.read');


Route::post('/notifications/read-all', function () {

    Auth::user()
        ->unreadNotifications
        ->markAsRead();

    return back();

})->name('notifications.read-all');


// Clear all notifications
Route::delete('/notifications/clear-all', function () {

    Auth::user()
        ->notifications()
        ->delete();

    return back()->with('success', 'All notifications cleared successfully.');

})->name('notifications.clear-all');



Route::post('/quick-add-category', [CategoryController::class, 'quickStore'])
    ->name('categories.quick-store');

Route::post('/quick-add-unit', [UnitController::class, 'quickStore'])
    ->name('units.quick-store');


    Route::get('/items/deleted', [ProductController::class, 'deleted'])
    ->name('items.deleted');

Route::patch('/items/{id}/restore', [ProductController::class, 'restore'])
    ->name('items.restore');
    
//PUSH NOTIFICATION
Route::post('/push-subscriptions', [PushSubscriptionController::class, 'store'])
    ->name('push-subscriptions.store');

Route::delete('/push-subscriptions', [PushSubscriptionController::class, 'destroy'])
    ->name('push-subscriptions.destroy');




    // Form Draft Routes
Route::get('/form-drafts/{formKey}', [FormDraftController::class, 'show'])
    ->name('form-drafts.show');

Route::post('/form-drafts/{formKey}', [FormDraftController::class, 'store'])
    ->name('form-drafts.store');

Route::delete('/form-drafts/{formKey}', [FormDraftController::class, 'destroy'])
    ->name('form-drafts.destroy');


// Item Report
Route::get('/item-report', [ItemReportController::class, 'index'])
    ->name('item-report.index');
 Route::get('/item-report/export-excel', [ItemReportController::class, 'exportExcel'])
    ->name('item-report.export');
});

require __DIR__.'/auth.php';