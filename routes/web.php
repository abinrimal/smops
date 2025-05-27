<?php

use App\Http\Controllers\ClientController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\TeamController;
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

    
    Route::resource('clients', ClientController::class);
    Route::get('/clients/{id}', [ClientController::class, 'getClientDetails']);
    Route::post('/clients/ajax-store', [ClientController::class, 'ajaxStore']);


    Route::resource('invoices', InvoiceController::class);
    Route::post('/invoices/{invoice}/mark-paid', [InvoiceController::class, 'markPaid'])->name('invoices.markPaid');
    Route::get('/invoices/{invoice}/pdf', [InvoiceController::class, 'generatePDF'])->name('invoices.pdf');
    Route::delete('/invoices/bulk-delete', [InvoiceController::class, 'bulkDelete'])->name('invoices.bulkDelete');

    Route::resource('teams', TeamController::class);
    Route::post('teams/{team}/add-member', [TeamController::class, 'addMember'])->name('teams.add-member');

});
