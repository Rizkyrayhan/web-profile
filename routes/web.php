<?php
// routes/web.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\lat10_Keahlian_Controller_23312171;
use App\Http\Controllers\lat10_Proyek_Controller_23312171;

// Route Biodata (halaman utama)
Route::get('/', function () {
    return view('lat10_biodata_23312171');
})->name('lat10.biodata');

// ============ WEB ROUTES KEAHLIAN ============
Route::resource('lat10-keahlian', lat10_Keahlian_Controller_23312171::class);
Route::post('lat10-keahlian/{id}/toggle-visibility', [lat10_Keahlian_Controller_23312171::class, 'toggleVisibility'])
    ->name('lat10-keahlian.toggleVisibility');

// ============ WEB ROUTES PROYEK ============
Route::resource('lat10-proyek', lat10_Proyek_Controller_23312171::class);
Route::post('lat10-proyek/{id}/toggle-visibility', [lat10_Proyek_Controller_23312171::class, 'toggleVisibility'])
    ->name('lat10-proyek.toggleVisibility');

// ============ API ROUTES ============
Route::prefix('api')->group(function () {
    
    // Keahlian API
    Route::get('lat10-keahlian', [lat10_Keahlian_Controller_23312171::class, 'apiIndex']);
    Route::get('lat10-keahlian/search', [lat10_Keahlian_Controller_23312171::class, 'search']);
    Route::get('lat10-keahlian/{id}', [lat10_Keahlian_Controller_23312171::class, 'show']);
    Route::post('lat10-keahlian', [lat10_Keahlian_Controller_23312171::class, 'store']);
    Route::put('lat10-keahlian/{id}', [lat10_Keahlian_Controller_23312171::class, 'update']);
    Route::delete('lat10-keahlian/{id}', [lat10_Keahlian_Controller_23312171::class, 'destroy']);
    Route::post('lat10-keahlian/{id}/toggle', [lat10_Keahlian_Controller_23312171::class, 'toggleVisibility']);

    // Proyek API
    Route::get('lat10-proyek', [lat10_Proyek_Controller_23312171::class, 'apiIndex']);
    Route::get('lat10-proyek/search', [lat10_Proyek_Controller_23312171::class, 'search']);
    Route::get('lat10-proyek/{id}', [lat10_Proyek_Controller_23312171::class, 'apiShow']);
    Route::post('lat10-proyek', [lat10_Proyek_Controller_23312171::class, 'store']);
    Route::put('lat10-proyek/{id}', [lat10_Proyek_Controller_23312171::class, 'update']);
    Route::delete('lat10-proyek/{id}', [lat10_Proyek_Controller_23312171::class, 'destroy']);
    Route::post('lat10-proyek/{id}/toggle', [lat10_Proyek_Controller_23312171::class, 'toggleVisibility']);
});