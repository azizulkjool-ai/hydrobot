<?php

namespace App\Http\Controllers;

use App\Models\ParameterTrigger;
use App\Models\PlantBatch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Helpers\PlantParameterHelper;

class ParameterTriggerController extends Controller
{
    public function index()
    {
        if (Auth::user()->role !== 'petani') {
            return redirect()->route('dashboard');
        }

        $userId = Auth::id();
        
        // Ambil semua alat aktif
        $activeBatches = PlantBatch::where('user_id', $userId)
            ->where('status', 'aktif')
            ->get()
            ->keyBy('tool_number');
        
        // Ambil semua trigger aktif
        $activeTriggers = ParameterTrigger::where('user_id', $userId)
            ->where('is_active', true)
            ->where('expires_at', '>', now())
            ->get()
            ->keyBy('tool_number');
        
        // Siapkan data untuk setiap alat
        $devices = [];
        for ($i = 1; $i <= 8; $i++) {
            $batch = $activeBatches[$i] ?? null;
            $trigger = $activeTriggers->where('tool_number', $i)->first();
            
            $parameterRanges = null;
            if ($batch) {
                $parameterRanges = PlantParameterHelper::getParameterRanges($batch->jenis_tanaman);
            }
            
            $devices[$i] = [
                'batch' => $batch,
                'trigger' => $trigger,
                'parameter_ranges' => $parameterRanges,
            ];
        }
        
        return view('parameter-trigger.index', compact('devices'));
    }

    public function store(Request $request)
    {
        if (Auth::user()->role !== 'petani') {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'tool_number' => 'required|integer|min:1|max:8',
            'parameter' => 'required|in:ph,tds,suhu,level_air,cahaya',
            'trigger_type' => 'required|in:tinggi,rendah',
        ]);

        $userId = Auth::id();
        $toolNumber = $request->tool_number;
        $parameter = $request->parameter;
        $triggerType = $request->trigger_type;
        $durationSeconds = 60; // Otomatis 1 menit (60 detik)
        
        // Cek apakah alat aktif
        $batch = PlantBatch::where('user_id', $userId)
            ->where('tool_number', $toolNumber)
            ->where('status', 'aktif')
            ->first();
        
        if (!$batch) {
            return response()->json([
                'status' => 'error',
                'message' => 'Alat tidak aktif atau tidak tersedia'
            ], 422);
        }
        
        // Cek apakah sudah ada trigger aktif untuk alat ini
        $existingTrigger = ParameterTrigger::where('user_id', $userId)
            ->where('tool_number', $toolNumber)
            ->where('is_active', true)
            ->where('expires_at', '>', now())
            ->first();
        
        if ($existingTrigger) {
            return response()->json([
                'status' => 'error',
                'message' => 'Sudah ada trigger aktif untuk alat ini. Silakan tunggu hingga selesai atau batalkan trigger yang ada.'
            ], 422);
        }
        
        // Ambil range parameter
        $ranges = PlantParameterHelper::getParameterRanges($batch->jenis_tanaman);
        $paramRange = $ranges[$parameter] ?? null;
        
        if (!$paramRange) {
            return response()->json([
                'status' => 'error',
                'message' => 'Parameter range tidak ditemukan'
            ], 422);
        }
        
        // Hitung target value berdasarkan trigger type
        // Target lebih dekat ke batas range dengan variasi kecil
        $min = $paramRange['min'];
        $max = $paramRange['max'];
        $optimal = $paramRange['optimal'];
        
        // Hitung range size untuk menentukan variasi
        $rangeSize = $max - $min;
        
        if ($triggerType === 'tinggi') {
            // Trigger tinggi: nilai sedikit di atas max dengan variasi
            // Contoh: max 7, target bisa 7.1-7.9 (variasi 0.1-0.9)
            if ($parameter === 'ph' || $parameter === 'suhu') {
                // Untuk pH dan suhu: variasi 0.1-0.9 (fixed)
                $variationAmount = rand(1, 9) / 10; // 0.1 sampai 0.9
            } else {
                // Untuk TDS, level_air, cahaya: variasi 1-10% dari range size
                $variationPercent = rand(1, 10) / 100; // 1-10% variasi
                $variationAmount = max(1, $rangeSize * $variationPercent);
            }
            $targetValue = $max + $variationAmount;
        } else {
            // Trigger rendah: nilai sedikit di bawah min dengan variasi
            if ($parameter === 'ph' || $parameter === 'suhu') {
                // Untuk pH dan suhu: variasi 0.1-0.9 (fixed)
                $variationAmount = rand(1, 9) / 10; // 0.1 sampai 0.9
            } else {
                // Untuk TDS, level_air, cahaya: variasi 1-10% dari range size
                $variationPercent = rand(1, 10) / 100; // 1-10% variasi
                $variationAmount = max(1, $rangeSize * $variationPercent);
            }
            $targetValue = $min - $variationAmount;
        }
        
        // Bulatkan sesuai parameter
        if ($parameter === 'ph' || $parameter === 'suhu') {
            $targetValue = round($targetValue, 1);
        } elseif ($parameter === 'tds' || $parameter === 'level_air' || $parameter === 'cahaya') {
            $targetValue = round($targetValue);
        }
        
        // Buat trigger
        $startedAt = now();
        $expiresAt = $startedAt->copy()->addSeconds($durationSeconds);
        
        $trigger = ParameterTrigger::create([
            'user_id' => $userId,
            'tool_number' => $toolNumber,
            'parameter' => $parameter,
            'trigger_type' => $triggerType,
            'target_value' => $targetValue,
            'duration_seconds' => $durationSeconds,
            'started_at' => $startedAt,
            'expires_at' => $expiresAt,
            'is_active' => true,
        ]);
        
        return response()->json([
            'status' => 'success',
            'message' => 'Trigger berhasil dibuat! Parameter akan mulai berubah secara halus.',
            'trigger' => $trigger
        ]);
    }

    public function destroy($id)
    {
        if (Auth::user()->role !== 'petani') {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 403);
        }

        $trigger = ParameterTrigger::where('id', $id)
            ->where('user_id', Auth::id())
            ->first();
        
        if (!$trigger) {
            return response()->json([
                'status' => 'error',
                'message' => 'Trigger tidak ditemukan'
            ], 404);
        }
        
        $trigger->update(['is_active' => false]);
        
        return response()->json([
            'status' => 'success',
            'message' => 'Trigger dibatalkan. Parameter akan kembali normal secara bertahap.'
        ]);
    }
}
