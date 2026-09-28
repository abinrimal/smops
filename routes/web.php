<?php

use App\Http\Controllers\ClientController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\StandardInvoicePdfController;
use App\Livewire\StandardInvoices\Create as StandardInvoiceCreate;
use App\Livewire\StandardInvoices\Edit as StandardInvoiceEdit;
use App\Livewire\StandardInvoices\Index as StandardInvoiceIndex;
use App\Livewire\StandardInvoices\Show as StandardInvoiceShow;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Artisan;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [DashboardController::class, 'index'])->name('dashboard.index');
Route::get('/dashboard/chart-data', [DashboardController::class, 'getChartData'])->name('dashboard.chart-data');
Route::get('/dashboard/export-csv', [DashboardController::class, 'exportCSV'])->name('dashboard.export-csv');
Route::get('/dashboard/export-pdf', [DashboardController::class, 'exportPDF'])->name('dashboard.export-pdf');

Route::get('/clients/search', [ClientController::class, 'search'])->name('clients.search');


Route::get('/fix-storage-link', function () {
    if (request()->get('key') !== env('STORAGE_LINK_SECRET')) {
        abort(403, 'Unauthorized');
    }

    Artisan::call('storage:link');
    return 'Symlink created (or already exists).';
});


Route::middleware('auth')->group(function () {
    
    Route::get('/my-profile', [UserProfileController::class, 'show'])->name('profile.show');
    Route::get('/my-profile/edit', [UserProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/my-profile', [UserProfileController::class, 'update'])->name('profile.update');
    Route::get('/setup', [UserProfileController::class, 'setup'])->name('setup.show');
    Route::put('/setup', [UserProfileController::class, 'completeSetup'])->name('setup.complete');
    Route::get('/contact-us', [EnquiryController::class, 'create'])->name('enquiries.create');
    Route::post('/contact-us', [EnquiryController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('enquiries.store');

    
    Route::resource('clients', ClientController::class);
    Route::get('/clients/{id}', [ClientController::class, 'getClientDetails']);

    Route::resource('invoices', InvoiceController::class);
    Route::post('/invoices/{invoice}/mark-paid', [InvoiceController::class, 'markPaid'])->name('invoices.markPaid');
    Route::get('/invoices/{invoice}/pdf', [InvoiceController::class, 'generatePDF'])->name('invoices.pdf');
    Route::delete('/invoices/bulk-delete', [InvoiceController::class, 'bulkDelete'])->name('invoices.bulkDelete');

    Route::get('/standard-invoices', StandardInvoiceIndex::class)->name('standard-invoices.index');
    Route::get('/standard-invoices/create', StandardInvoiceCreate::class)->name('standard-invoices.create');
    Route::get('/standard-invoices/{standardInvoice}/pdf', StandardInvoicePdfController::class)->name('standard-invoices.pdf');
    Route::get('/standard-invoices/{standardInvoice}/edit', StandardInvoiceEdit::class)->name('standard-invoices.edit');
    Route::get('/standard-invoices/{standardInvoice}', StandardInvoiceShow::class)->name('standard-invoices.show');

    

});
