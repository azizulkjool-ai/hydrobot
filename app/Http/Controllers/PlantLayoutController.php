<?php

namespace App\Http\Controllers;

use App\Models\Plant;
use App\Models\PlantBatch;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PlantLayoutController extends Controller
{
    /**
     * Menampilkan halaman tata letak (antarmuka "kursi bioskop").
     */
    public function index()
    {
        // Ambil semua batch yang sedang aktif
        $activeBatches = PlantBatch::where('status', 'aktif')->get();

        // Ambil semua tanaman yang sedang tumbuh,
        // dan buat "peta" lokasi mereka agar mudah dicek di view
        $plantedMap = Plant::where('status', 'growing')
            ->get()
            ->keyBy(function ($item) {
                return $item['gully_id'] . '-' . $item['slot_id'];
            });
        
        // Data layout (bisa kamu ubah nanti)
        // Saya buat 5 Pipa (A-E), masing-masing 10 lubang (1-10)
        $layout = [
            'gullies' => ['A', 'B', 'C', 'D', 'E'],
            'slots' => range(1, 10)
        ];

        return view('plant-layout.index', compact('activeBatches', 'plantedMap', 'layout'));
    }

    /**
     * Menyimpan tanaman baru dari modal.
     */
    public function store(Request $request)
    {
        $request->validate([
            'plant_batch_id' => 'required|exists:plant_batches,id',
            'gully_id' => 'required|string|max:10',
            'slot_id' => 'required|integer',
            'nama_tanaman' => 'required|string|max:255',
        ]);

        // Cek dulu apakah slot sudah terisi
        $existing = Plant::where('status', 'growing')
                         ->where('gully_id', $request->gully_id)
                         ->where('slot_id', $request->slot_id)
                         ->first();

        if ($existing) {
            return back()->withErrors(['error' => 'Slot ' . $request->gully_id . '-' . $request->slot_id . ' sudah terisi.']);
        }

        Plant::create([
            'plant_batch_id' => $request->plant_batch_id,
            'gully_id' => $request->gully_id,
            'slot_id' => $request->slot_id,
            'nama_tanaman' => $request->nama_tanaman,
            'tanggal_pindah_tanam' => Carbon::now(),
            'status' => 'growing',
        ]);

        return redirect()->route('plant-layout.index')->with('success', 'Tanaman berhasil ditambahkan di slot ' . $request->gully_id . '-' . $request->slot_id . '!');
    }
}
