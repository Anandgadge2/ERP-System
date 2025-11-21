<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HR\DepartmentController;
use App\Http\Controllers\HR\DesignationController;
use App\Http\Controllers\Inventory\CategoryController;
use App\Http\Controllers\Inventory\SupplierController; 
use App\Http\Controllers\Inventory\ProductController;
use App\Http\Controllers\Inventory\StockController;
use App\Http\Controllers\Sales\CustomerController;
use App\Http\Controllers\Sales\SaleController;
use App\Http\Controllers\Sales\PaymentController;
use App\Http\Controllers\Sales\ReportController;
use App\Http\Controllers\Sales\InvoiceController;
use App\Http\Controllers\Sales\OrderController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:Super Admin'])->group(function () {
    Route::resource('employees', App\Http\Controllers\HR\EmployeeController::class);
});
  Route::resource('departments', DepartmentController::class);
Route::resource('departments', App\Http\Controllers\HR\DepartmentController::class);


Route::resource('designations', DesignationController::class);

Route::resource('categories', CategoryController::class);

Route::resource('suppliers', SupplierController::class);

Route::resource('products', ProductController::class);

Route::get('/stock', [StockController::class, 'index'])->name('stock.index');
Route::post('/stock', [StockController::class, 'store'])->name('stock.store');
Route::resource('customers', CustomerController::class);

Route::get('/sales', [SaleController::class,'index'])->name('sales.create');
Route::post('/sales', [SaleController::class,'store'])->name('sales.store');
Route::get('/invoice/{id}', [SaleController::class,'invoice'])->name('sales.invoice');


Route::get('/payment/{id}', [PaymentController::class, 'pay'])->name('payment.pay');
Route::get('/payment-success/{id}', [PaymentController::class, 'success'])->name('payment.success');
Route::get('/reports/sales', [ReportController::class, 'sales'])->name('reports.sales');
Route::get('/invoice-pdf/{id}', [InvoiceController::class, 'download'])->name('invoice.pdf');

Route::resource('orders', OrderController::class)->middleware(['auth', 'role:Super Admin']);
require __DIR__.'/auth.php';
