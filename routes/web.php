<?php
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\InvoiceController;
use Illuminate\Support\Facades\Route;

Route::get('/', [InvoiceController::class, 'dashboard'])->name('dashboard');
Route::resource('customers', CustomerController::class)->only(['index', 'store', 'update', 'destroy']);
Route::resource('products', ProductController::class)->only(['index', 'store', 'update', 'destroy']);
Route::resource('invoices', InvoiceController::class)->except(['destroy']);
Route::patch('invoices/{invoice}/status', [InvoiceController::class, 'status'])->name('invoices.status');
