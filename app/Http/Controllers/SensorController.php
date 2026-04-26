<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SensorData;

class SensorController extends Controller
{
    public function store(Request $request)
    {
        SensorData::create([
            'location' => $request->location,
            'ph' => $request->ph,
            'temperature' => $request->temperature,
            'do' => $request->do,
            'salinity' => $request->salinity,
        ]);

        return response()->json(['message' => 'Data saved']);
    }
}