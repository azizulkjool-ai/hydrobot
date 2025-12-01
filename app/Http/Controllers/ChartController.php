<?php

namespace App\Http\Controllers;

use App\Models\SensorData;
use Illuminate\Http\Request;

class ChartController extends Controller
{
    /**
     * Menampilkan halaman grafik sensor.
     */
    public function index()
    {
        // Ambil 100 data sensor terakhir untuk ditampilkan di grafik, lalu balik urutannya
        // .reverse() penting agar grafik menampilkan data dari yang terlama ke yang terbaru
        $sensorData = SensorData::latest()->take(100)->get()->reverse();

        // Siapkan data label (sumbu X) untuk Chart.js
        $labels = $sensorData->pluck('created_at')->map(function ($date) {
            return $date->format('H:i'); // Format waktu menjadi Jam:Menit
        });

        // Siapkan data untuk setiap grafik (sumbu Y)
        $phData = $sensorData->pluck('ph');
        $tdsData = $sensorData->pluck('tds');
        $suhuData = $sensorData->pluck('suhu_air');

        // Kirim semua data yang sudah diformat ke view
        return view('charts.index', compact('labels', 'phData', 'tdsData', 'suhuData'));
    }
}

