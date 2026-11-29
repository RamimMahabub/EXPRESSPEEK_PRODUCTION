<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\ShipmentController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\RateController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('companies', CompanyController::class);
Route::resource('shipments', ShipmentController::class);
Route::resource('invoices', InvoiceController::class);
Route::get('rates', [RateController::class, 'index'])->name('rates.index');
Route::post('rates/sync', [RateController::class, 'sync'])->name('rates.sync');

Route::get('/rates', [App\Http\Controllers\RateController::class, 'index'])->name('rates.index');
Route::post('/rates/sync', [App\Http\Controllers\RateController::class, 'sync'])->name('rates.sync');

Route::get('/migrate', function () {
    \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
    return "Migration completed successfully! Output: <br><pre>" . \Illuminate\Support\Facades\Artisan::output() . "</pre><br><a href='/rates'>Go back to Rates</a>";
});
