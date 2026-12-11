<?php

use App\Http\Controllers\MateriModulController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

Route::get('/', [MateriModulController::class, 'index'])->name('modul.index');
Route::post('/modul', [MateriModulController::class, 'store'])->name('modul.store');
Route::delete('/modul/{materiRecord}', [MateriModulController::class, 'destroy'])->name('modul.destroy');

Route::get('/modul/export/pdf', [MateriModulController::class, 'exportPdf'])->name('modul.export.pdf');
Route::get('/modul/export/excel', [MateriModulController::class, 'exportExcel'])->name('modul.export.excel');
Route::post('/modul/import/excel', [MateriModulController::class, 'importExcel'])->name('modul.import.excel');
Route::get('/run-migrate-uas-991', function () {
    Artisan::call('migrate', ['--force' => true]);
    return nl2br(Artisan::output());
});