<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SensorData;

class HistoryController extends Controller
{
    public function index(Request $request)
    {
        // Ambil parameter filter
        $filterType = $request->filter_type ?? 'harian';
        $singleDate = $request->single_date;
        $startDate = $request->start_date;
        $endDate = $request->end_date;
        $location = $request->location;

        // Query utama
        $query = SensorData::query();

        /*
        |--------------------------------------------------------------------------
        | FILTER TANGGAL
        |--------------------------------------------------------------------------
        */

        if ($filterType == 'harian' && $singleDate) {

            $query->whereDate('created_at', $singleDate);

        } elseif (in_array($filterType, ['mingguan','bulanan','custom'])) {

            if ($startDate && $endDate) {

                $query->whereBetween('created_at', [$startDate, $endDate]);

            } elseif ($startDate) {

                $query->whereDate('created_at', '>=', $startDate);

            } elseif ($endDate) {

                $query->whereDate('created_at', '<=', $endDate);

            }

        }

        /*
        |--------------------------------------------------------------------------
        | FILTER LOKASI
        |--------------------------------------------------------------------------
        */

        if ($location) {
            $query->where('location', 'like', '%' . $location . '%');
        }

        /*
        |--------------------------------------------------------------------------
        | DATA TABEL
        |--------------------------------------------------------------------------
        */

        $tableData = $query->clone()->latest()->paginate(15);

        /*
        |--------------------------------------------------------------------------
        | DATA GRAFIK
        |--------------------------------------------------------------------------
        */

        $chartData = $query->clone()
            ->latest()
            ->take(30)
            ->get()
            ->reverse();

        $labels = [];
        $temperatures = [];
        $phs = [];
        $dos = [];
        $salinities = [];

        foreach ($chartData as $item) {

            $labels[] = $item->created_at->format('d/m H:i');
            $temperatures[] = $item->temperature;
            $phs[] = $item->ph;
            $dos[] = $item->do;
            $salinities[] = $item->salinity;

        }

        /*
        |--------------------------------------------------------------------------
        | DATA STATISTIK
        |--------------------------------------------------------------------------
        */

        $stats = [
            'avg_temp' => $query->clone()->avg('temperature'),
            'avg_ph' => $query->clone()->avg('ph'),
            'avg_do' => $query->clone()->avg('do'),
            'avg_salinity' => $query->clone()->avg('salinity'),

            'min_temp' => $query->clone()->min('temperature'),
            'max_temp' => $query->clone()->max('temperature'),

            'min_ph' => $query->clone()->min('ph'),
            'max_ph' => $query->clone()->max('ph'),

            'min_do' => $query->clone()->min('do'),
            'max_do' => $query->clone()->max('do'),

            'min_salinity' => $query->clone()->min('salinity'),
            'max_salinity' => $query->clone()->max('salinity'),

            'total_data' => $query->clone()->count(),
        ];

        /*
        |--------------------------------------------------------------------------
        | DAFTAR LOKASI
        |--------------------------------------------------------------------------
        */

        $locations = SensorData::distinct()->pluck('location');

        /*
        |--------------------------------------------------------------------------
        | RETURN VIEW
        |--------------------------------------------------------------------------
        */

        return view('history', compact(
            'tableData',
            'locations',
            'singleDate',
            'startDate',
            'endDate',
            'location',
            'filterType',
            'labels',
            'temperatures',
            'phs',
            'dos',
            'salinities',
            'stats',
            'chartData',
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | DELETE DATA
    |--------------------------------------------------------------------------
    */

    public function destroy($id)
    {
        $sensorData = SensorData::findOrFail($id);
        $sensorData->delete();

        return redirect()->route('history')
            ->with('success', 'Data berhasil dihapus');
    }
}