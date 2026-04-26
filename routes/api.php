<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\SensorData;

Route::get('/test', function () {
    return response()->json([
        'message' => 'API works'
    ]);
});

/**
 * Route untuk menerima data dari Raspberry Pi / Laptop (Python)
 */
Route::post('/sensor', function (Request $request) {
    // Validasi data (Opsional tapi sangat disarankan)
    $validated = $request->validate([
        'temperature' => 'required|numeric',
        'ph'          => 'required|numeric',
        'do'          => 'required|numeric',
        'salinity'    => 'required|numeric',
        'category'    => 'required|string', // Pastikan category dikirim dari Python
        'location'    => 'nullable|string'
    ]);

    $data = SensorData::create([
        'temperature' => $request->temperature,
        'ph'          => $request->ph,
        'do'          => $request->do,
        'salinity'    => $request->salinity,
        'category'    => $request->category, // Menambahkan field category
        'location'    => $request->location ?? 'Tambak A'
    ]);

    return response()->json([
        'message' => 'Data berhasil disimpan',
        'data'    => $data
    ], 201);
});

Route::get('/sensor/latest', function () {
    return SensorData::latest()->first();
});