<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SensorController;
use App\Http\Controllers\HistoryController; // <<< TAMBAHKAN INI
use App\Models\SensorData;

Route::get('/', function () {
    return view('welcome');
});

Route::post('/sensor', [SensorController::class, 'store']);

Route::get('/test-sensor', function () {
    SensorData::create([
        'location' => 'Tambak A',
        'ph' => 7.5,
        'temperature' => 28,
        'do' => 6.2,
        'salinity' => 30
    ]);

    return "Data berhasil masuk!";
});

Route::get('/dashboard', function () {
    $data = SensorData::latest()->get();
    return view('dashboard', compact('data'));
})->name('dashboard'); // <<< TAMBAHKAN NAME

// ===========================================
// ✅ ROUTE UNTUK HALAMAN HISTORY (TAMBAHKAN INI)
// ===========================================
Route::get('/history', [HistoryController::class, 'index'])->name('history');
Route::delete('/history/{id}', [HistoryController::class, 'destroy'])->name('history.destroy');