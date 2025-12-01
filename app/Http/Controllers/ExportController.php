<?php

namespace App\Http\Controllers;

use App\Models\PlantBatch;
use App\Models\SensorData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ExportController extends Controller
{
    public function export()
    {
        $userId = Auth::id();
        $now = Carbon::now()->format('Y-m-d_H-i');
        $filename = "laporan_hydrobot_{$now}.csv";

        // Header CSV
        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        // Data 1: Riwayat Panen
        $harvests = PlantBatch::where('user_id', $userId)
                              ->where('status', 'selesai')
                              ->latest()
                              ->get();

        // Data 2: Rata-rata Sensor (Ambil 100 data terakhir untuk dihitung)
        $sensorStats = SensorData::where('user_id', $userId)
                                 ->latest()
                                 ->take(100)
                                 ->get();
        
        $avgPh = $sensorStats->avg('ph');
        $avgTds = $sensorStats->avg('tds');
        $avgTemp = $sensorStats->avg('suhu_air');

        // Fungsi Callback untuk menulis isi CSV
        $callback = function() use ($harvests, $avgPh, $avgTds, $avgTemp) {
            $file = fopen('php://output', 'w');

            // BAGIAN A: RINGKASAN SENSOR
            fputcsv($file, ['=== RINGKASAN KINERJA ALAT (Rata-rata 100 Data Terakhir) ===']);
            fputcsv($file, ['Parameter', 'Nilai Rata-rata', 'Status']);
            fputcsv($file, ['pH Air', number_format($avgPh, 2), ($avgPh >= 6 && $avgPh <= 7.5) ? 'Normal' : 'Perlu Perhatian']);
            fputcsv($file, ['Nutrisi (TDS)', number_format($avgTds, 0) . ' PPM', ($avgTds > 800) ? 'Cukup' : 'Rendah']);
            fputcsv($file, ['Suhu Air', number_format($avgTemp, 1) . ' C', 'Normal']);
            
            fputcsv($file, []); // Baris kosong
            fputcsv($file, []); // Baris kosong

            // BAGIAN B: DATA RIWAYAT PANEN
            fputcsv($file, ['=== LAPORAN RIWAYAT PANEN ===']);
            fputcsv($file, ['No Alat', 'Jenis Tanaman', 'Tanggal Tanam', 'Tanggal Panen', 'Durasi (Hari)']);

            foreach ($harvests as $item) {
                $tanam = Carbon::parse($item->tanggal_tanam);
                $panen = Carbon::parse($item->updated_at);
                $durasi = $tanam->diffInDays($panen);

                fputcsv($file, [
                    'Alat #' . $item->tool_number,
                    $item->jenis_tanaman,
                    $tanam->format('Y-m-d'),
                    $panen->format('Y-m-d'),
                    $durasi . ' Hari'
                ]);
            }

            // BAGIAN C: LOG ALERT TERAKHIR (Opsional, ambil dari logic dummy controller kalau mau)
            // Karena alert kita realtime & dummy, kita skip log historis alert di CSV ini agar file tidak membingungkan.
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}