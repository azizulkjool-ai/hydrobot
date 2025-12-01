<?php

namespace App\Http\Controllers;

use App\Models\PlantBatch;
use App\Models\SensorData; 
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class PlantBatchController extends Controller
{
    private $plantDurations = [
        'Selada' => 45, 'Pakcoy' => 40, 'Bayam' => 30, 'Kangkung' => 25, 'Mint' => 60,
    ];

    // --- HELPER: RENDER GRID HTML ---
    private function getFreshGridHtml($userId)
    {
        $batches = PlantBatch::where('user_id', $userId)
                             ->where('status', 'aktif')
                             ->get()
                             ->keyBy('tool_number');

        // Generate data dummy untuk tampilan grid
        $activeTools = $batches->keys()->toArray();
        $monitoringData = [];
        
        foreach ($activeTools as $toolNum) {
            // Ambil data terakhir dari DB (Real)
            // Jika belum ada data sensor, return null (akan ditampilkan sebagai "-" di grid)
            $lastSensor = SensorData::where('user_id', $userId)
                                    ->where('tool_number', $toolNum)
                                    ->latest()
                                    ->first();

            // Hanya set data jika ada data sensor di database
            // Jika tidak ada, biarkan null (akan ditampilkan sebagai "-")
            if ($lastSensor) {
                $monitoringData[$toolNum] = [
                    'ph' => $lastSensor->ph,
                    'tds' => $lastSensor->tds,
                    'suhu' => $lastSensor->suhu,
                    'suhu_air' => $lastSensor->suhu,
                    'level_air' => $lastSensor->level_air,
                    'cahaya' => $lastSensor->cahaya,
                ];
            }
            // Jika tidak ada data sensor, biarkan $monitoringData[$toolNum] tidak diset (null)
        }

        return view('partials.dashboard-grid', [
            'batches' => $batches,
            'monitoringData' => $monitoringData
        ])->render();
    }

    // --- STORE (MULAI TANAM) ---
    public function store(Request $request)
    {
        $request->validate([
            'tool_number' => 'required|integer|min:1|max:8',
            'jenis_tanaman' => 'required|string',
            'tanggal_tanam' => 'required|date',
        ]);
        
        $userId = Auth::id();

        // Cek Validasi Alat
        $existingBatch = PlantBatch::where('user_id', $userId)
                                   ->where('tool_number', $request->tool_number)
                                   ->where('status', 'aktif')
                                   ->first();

        if ($existingBatch) {
            if ($request->ajax()) return response()->json(['status' => 'error', 'message' => 'Alat sedang digunakan!'], 422);
            return back()->with('error', 'Alat sedang digunakan.');
        }

        $duration = $this->plantDurations[$request->jenis_tanaman] ?? 30; 
        $tglTanam = Carbon::parse($request->tanggal_tanam);
        
        // 1. Simpan Data Tanaman (Data sensor akan di-generate oleh sistem simulation setelah refresh berikutnya)
        PlantBatch::create([
            'user_id' => $userId,
            'tool_number' => $request->tool_number,
            'nama_batch' => $request->jenis_tanaman . ' - Alat ' . $request->tool_number,
            'jenis_tanaman' => $request->jenis_tanaman,
            'tanggal_tanam' => $tglTanam,
            'perkiraan_panen' => $tglTanam->copy()->addDays($duration),
            'status' => 'aktif',
        ]);

        // 2. Respon (Data sensor akan muncul setelah refresh berikutnya dari sistem simulation)
        if ($request->ajax()) {
            return response()->json([
                'status' => 'success', 
                'message' => 'Berhasil menanam!',
                'html' => $this->getFreshGridHtml($userId)
            ]);
        }

        return redirect()->route('dashboard');
    }

    // --- UPDATE (PANEN) ---
    public function update(Request $request, PlantBatch $plantBatch)
    {
        if ($plantBatch->user_id !== Auth::id()) {
            if ($request->ajax()) return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 403);
            return back();
        }

        if ($request->has('status') && $request->status == 'selesai') {
            $plantBatch->update(['status' => 'selesai']);

            // Hapus data sensor alat ini saat panen (Opsional, biar bersih)
            // SensorData::where('user_id', Auth::id())->where('tool_number', $plantBatch->tool_number)->delete();

            if ($request->ajax()) {
                return response()->json([
                    'status' => 'success', 
                    'message' => 'Panen berhasil!',
                    'html' => $this->getFreshGridHtml(Auth::id())
                ]);
            }
            
            return redirect()->route('dashboard')->with('success', 'Panen berhasil!');
        }
        
        return back();
    }
}