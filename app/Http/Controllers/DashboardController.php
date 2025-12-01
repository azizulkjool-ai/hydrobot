<?php

namespace App\Http\Controllers;

use App\Models\PlantBatch;
use App\Models\SensorData;
use App\Models\ParameterTrigger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use App\Helpers\PlantParameterHelper;
use Carbon\Carbon;

class DashboardController extends Controller
{
    // =======================================================================
    // 1. FUNGSI BANTUAN (CORE LOGIC)
    // =======================================================================

    /**
     * MESIN GENERATOR DATA (JANTUNG SIMULASI)
     * Fungsi ini akan mengecek alat aktif dan membuatkan data sensor baru.
     * Dipanggil otomatis oleh halaman Dashboard maupun Devices.
     * Data di-generate setiap 15 detik dengan variasi 0-10% dari nilai sebelumnya
     * tapi tetap dalam range aman parameter.
     * Data yang di-generate otomatis tersimpan ke database dan muncul di Riwayat Data Sensor.
     */
    private function runSimulation($userId)
    {
        $activeBatches = PlantBatch::where('user_id', $userId)->where('status', 'aktif')->get();
        
        if ($activeBatches->count() > 0) {
            // Ambil semua trigger aktif
            $activeTriggers = ParameterTrigger::where('user_id', $userId)
                ->where('is_active', true)
                ->where('expires_at', '>', now())
                ->get()
                ->keyBy('tool_number');
            
            foreach ($activeBatches as $batch) {
                // Ambil data terakhir untuk variasi 0-10%
                $lastSensor = SensorData::where('user_id', $userId)
                    ->where('tool_number', $batch->tool_number)
                    ->latest()
                    ->first();
                
                // Ambil range parameter untuk tanaman ini
                $ranges = \App\Helpers\PlantParameterHelper::getParameterRanges($batch->jenis_tanaman);
                
                // Cek apakah ada trigger aktif untuk alat ini
                $trigger = $activeTriggers->get($batch->tool_number);
                
                // Generate data baru dengan variasi random 0-10% dari nilai sebelumnya
                // Tapi tetap dalam range aman
                $newData = [];
                
                // Tentukan parameter yang sedang di-trigger
                $triggeredParam = $trigger ? $trigger->parameter : null;
                
                if ($lastSensor) {
                    // Generate variasi untuk semua parameter
                    foreach (['ph', 'tds', 'suhu', 'level_air', 'cahaya'] as $paramKey) {
                        // Skip variasi normal jika parameter ini sedang di-trigger
                        if ($paramKey === $triggeredParam) {
                            continue;
                        }
                        // Variasi random 0-10% dari nilai sebelumnya untuk parameter non-trigger
                        $newData[$paramKey] = $this->generateWithVariation(
                            $lastSensor->{$paramKey}, 
                            0.10, 
                            $ranges[$paramKey]['min'], 
                            $ranges[$paramKey]['max']
                        );
                    }
                } else {
                    // Data pertama, gunakan nilai optimal untuk semua parameter
                    $newData['ph'] = $ranges['ph']['optimal'];
                    $newData['tds'] = $ranges['tds']['optimal'];
                    $newData['suhu'] = $ranges['suhu']['optimal'];
                    $newData['level_air'] = $ranges['level_air']['optimal'];
                    $newData['cahaya'] = $ranges['cahaya']['optimal'];
                }
                
                // Terapkan trigger jika ada (override untuk parameter yang di-trigger)
                if ($trigger && $trigger->parameter) {
                    $paramKey = $trigger->parameter;
                    $targetValue = $trigger->target_value;
                    $optimalValue = $ranges[$paramKey]['optimal'];
                    
                    // Hitung progress trigger dengan timestamp yang lebih akurat
                    $now = now();
                    $startedAt = Carbon::parse($trigger->started_at);
                    $elapsedSeconds = max(0, $now->diffInSeconds($startedAt));
                    $totalDuration = $trigger->duration_seconds;
                    $phase1Duration = 15; // 15 detik pertama: langsung ke target (sekali saja)
                    $phase2Duration = $totalDuration - $phase1Duration; // Sisa waktu: kembali ke optimal perlahan
                    
                    // Fase 1: Langsung set ke target value (0-15 detik) - hanya sekali
                    if ($elapsedSeconds < $phase1Duration) {
                        // Langsung set ke target value saat trigger aktif
                        // Data yang disimpan ke database harus sama persis dengan target
                        $newData[$paramKey] = $targetValue;
                    }
                    // Fase 2: Turun kembali ke optimal secara perlahan (15-60 detik)
                    elseif ($elapsedSeconds < $totalDuration) {
                        $phase2Elapsed = $elapsedSeconds - $phase1Duration;
                        $returnProgress = min(1.0, max(0, $phase2Elapsed / max(1, $phase2Duration)));
                        
                        // Easing untuk return yang lebih smooth (perlahan-lahan)
                        $easedReturn = 1 - pow(1 - $returnProgress, 2); // Quadratic ease-out
                        
                        $distanceFromOptimal = $targetValue - $optimalValue;
                        $newData[$paramKey] = $targetValue - ($distanceFromOptimal * $easedReturn);
                    }
                    // Fase 3: Sudah selesai, kembalikan ke optimal
                    else {
                        $newData[$paramKey] = $optimalValue;
                    }
                }
                
                // Buat 1 baris data baru untuk setiap alat aktif
                // Data ini otomatis tersimpan ke database dan muncul di Riwayat Data Sensor
                $sensorData = SensorData::create([
                    'user_id' => $userId,
                    'tool_number' => $batch->tool_number,
                    'ph' => round($newData['ph'], 1),
                    'tds' => round($newData['tds']),
                    'suhu' => round($newData['suhu'], 1),
                    'level_air' => round($newData['level_air']),
                    'cahaya' => round($newData['cahaya']),
                ]);
                
                // Cek dan generate notifikasi untuk trigger
                if ($trigger) {
                    $this->checkTriggerNotifications($userId, $batch->tool_number, $sensorData, $trigger, $ranges);
                }
                
                // Nonaktifkan trigger jika sudah expired
                if ($trigger && now() >= $trigger->expires_at) {
                    $trigger->update(['is_active' => false]);
                }
            }

            // Bersih-bersih data lama (Keep 2000 data terakhir per user per tool)
            // Supaya database tidak meledak penuhnya, tapi tetap cukup untuk riwayat
            foreach ($activeBatches as $batch) {
                $latestIds = SensorData::where('user_id', $userId)
                    ->where('tool_number', $batch->tool_number)
                    ->latest()
                    ->take(2000)
                    ->pluck('id');
                SensorData::where('user_id', $userId)
                    ->where('tool_number', $batch->tool_number)
                    ->whereNotIn('id', $latestIds)
                    ->delete();
            }
        }
    }
    
    /**
     * Cek dan generate notifikasi untuk parameter trigger
     */
    private function checkTriggerNotifications($userId, $toolNumber, $sensorData, $trigger, $ranges)
    {
        $paramKey = $trigger->parameter;
        $value = $sensorData->{$paramKey};
        $min = $ranges[$paramKey]['min'];
        $max = $ranges[$paramKey]['max'];
        $optimal = $ranges[$paramKey]['optimal'] ?? null;
        
        $cacheKey = "trigger_notif_{$userId}_{$toolNumber}_{$paramKey}";
        $lastNotifStatus = Cache::get($cacheKey, 'normal'); // 'normal', 'out_of_range', 'returned'
        
        // Cache key untuk menyimpan trigger type sebelumnya (tinggi/rendah)
        $triggerTypeCacheKey = "trigger_type_{$userId}_{$toolNumber}_{$paramKey}";
        
        $now = now();
        $waktu = $now->format('H:i');
        $timestamp = $now->timestamp;
        
        $paramNames = [
            'ph' => 'pH Air',
            'tds' => 'TDS',
            'suhu' => 'Suhu',
            'level_air' => 'Level Air',
            'cahaya' => 'Cahaya',
        ];
        $paramName = $paramNames[$paramKey] ?? $paramKey;
        
        // Cek apakah sudah keluar range
        if ($value > $max || $value < $min) {
            if ($lastNotifStatus !== 'out_of_range') {
                // Tentukan trigger type berdasarkan apakah nilai di atas atau di bawah range
                $triggerType = $value > $max ? 'tinggi' : 'rendah';
                $actuatorName = $this->getActuatorName($paramKey, $triggerType);
                
                // Simpan trigger type untuk digunakan saat kembali normal
                Cache::put($triggerTypeCacheKey, $triggerType, 3600); // 1 hour
                
                // Generate alert out of range (warning)
                $alerts = Cache::get("system_alerts_{$userId}", []);
                $alerts[] = [
                    'alat' => $toolNumber,
                    'pesan' => "⚠️ Parameter {$paramName} di Meja {$toolNumber} Keluar Range ({$value}) - Dikontrol oleh {$actuatorName}",
                    'tipe' => 'danger',
                    'waktu' => $waktu,
                    'timestamp' => $timestamp
                ];
                Cache::put("system_alerts_{$userId}", $alerts, 86400);
                Cache::put($cacheKey, 'out_of_range', 300); // 5 minutes cooldown
            }
        } else {
            // Kembali ke range normal
            if ($lastNotifStatus === 'out_of_range') {
                // Ambil trigger type yang disimpan sebelumnya
                $savedTriggerType = Cache::get($triggerTypeCacheKey, null);
                
                // Jika tidak ada yang disimpan, tentukan berdasarkan nilai sekarang vs optimal
                if (!$savedTriggerType) {
                    $savedTriggerType = $value >= $optimal ? 'tinggi' : 'rendah';
                }
                
                $actuatorName = $this->getActuatorName($paramKey, $savedTriggerType);
                
                // Hapus cache trigger type karena sudah kembali normal
                Cache::forget($triggerTypeCacheKey);
                
                // Generate alert kembali normal (hijau/success)
                $alerts = Cache::get("system_alerts_{$userId}", []);
                $alerts[] = [
                    'alat' => $toolNumber,
                    'pesan' => "✅ Parameter {$paramName} di Meja {$toolNumber} sudah normal ({$value}) - Dikontrol oleh {$actuatorName}",
                    'tipe' => 'success',
                    'waktu' => $waktu,
                    'timestamp' => $timestamp
                ];
                Cache::put("system_alerts_{$userId}", $alerts, 86400);
                Cache::put($cacheKey, 'returned', 300); // 5 minutes cooldown
            }
        }
    }

    /**
     * Generate label waktu adaptif untuk grafik
     * Logika: per 3 jam -> per 6 jam -> per hari (jika masih ramai)
     * Threshold lebih ketat: maksimal 5-6 label agar tidak ramai
     */
    private function generateAdaptiveLabels($history)
    {
        if ($history->isEmpty()) {
            return collect([]);
        }

        $timestamps = $history->pluck('created_at');
        $firstTime = $timestamps->first();
        $lastTime = $timestamps->last();
        $totalHours = $firstTime->diffInHours($lastTime);
        $totalDays = $firstTime->diffInDays($lastTime);
        
        // Tentukan interval berdasarkan rentang waktu
        // LOGIKA KETAT: maksimal 4 label saja agar TIDAK RAMAI
        $intervalHours = 3; // Default per 3 jam
        
        // Hitung estimasi jumlah label untuk setiap interval
        $estimatedLabels3H = $totalHours > 0 ? ceil($totalHours / 3) + 1 : 1;
        $estimatedLabels6H = $totalHours > 0 ? ceil($totalHours / 6) + 1 : 1;
        $estimatedLabelsDay = $totalDays > 0 ? $totalDays + 1 : 1;
        
        // LOGIKA SANGAT AGRESIF: langsung ke per hari kalau data banyak
        // - Kalau data lebih dari 12 jam, langsung per hari
        // - Kalau per 3 jam > 3 label, langsung per 6 jam  
        // - Kalau per 6 jam > 3 label, langsung per hari
        if ($totalHours > 12 || $estimatedLabels3H > 3) {
            // Langsung ke 6 jam
            $intervalHours = 6;
            
            // Kalau per 6 jam masih banyak (> 3 label) atau data > 12 jam, LANGSUNG PER HARI
            if ($estimatedLabels6H > 3 || $totalHours > 12) {
                $intervalHours = 24; // Per hari
            }
        }

        // Generate labels sesuai interval yang dipilih
        $labels = collect([]);
        $lastLabelTime = null;
        $intervalSeconds = $intervalHours * 3600; // Convert to seconds
        $lastShownIndex = -1;
        
        foreach ($timestamps as $index => $timestamp) {
            $shouldShow = false;
            
            if ($intervalHours == 24) {
                // Tampilkan per hari (format: d/m)
                $day = $timestamp->format('Y-m-d');
                $lastDay = $lastLabelTime ? $lastLabelTime->format('Y-m-d') : null;
                if ($day !== $lastDay) {
                    $shouldShow = true;
                    $lastLabelTime = $timestamp;
                    $lastShownIndex = $index;
                }
            } else {
                // Tampilkan per 3 jam atau 6 jam (format: H:i)
                if (!$lastLabelTime || $timestamp->diffInSeconds($lastLabelTime) >= $intervalSeconds) {
                    $shouldShow = true;
                    $lastLabelTime = $timestamp;
                    $lastShownIndex = $index;
                }
            }
            
            // Hanya tampilkan label pertama
            if ($index === 0) {
                $shouldShow = true;
                $lastLabelTime = $timestamp;
                $lastShownIndex = $index;
            }
            
            // Label terakhir hanya jika jaraknya cukup jauh (minimal 50% dari interval)
            if ($index === $timestamps->count() - 1 && $index !== $lastShownIndex) {
                if ($lastLabelTime && $timestamp->diffInSeconds($lastLabelTime) >= ($intervalSeconds * 0.5)) {
                    $shouldShow = true;
                } elseif (!$lastLabelTime) {
                    $shouldShow = true;
                }
            }
            
            if ($shouldShow) {
                if ($intervalHours == 24) {
                    $labels->push($timestamp->format('d/m'));
                } else {
                    $labels->push($timestamp->format('H:i'));
                }
            } else {
                $labels->push('');
            }
        }
        
        return $labels;
    }
    
    /**
     * Generate nilai baru dengan variasi persentase dari nilai sebelumnya
     * Variasi random antara 0-10% dengan presisi 2 desimal
     * Tapi tetap dalam range min-max
     */
    private function generateWithVariation($currentValue, $maxVariationPercent, $min, $max)
    {
        // Random variasi antara 0% sampai maxVariationPercent (0-10%) dengan presisi 2 desimal
        // Contoh: 0.00%, 0.15%, 1.23%, 3.45%, 7.89%, 10.00%
        $randomVariationPercent = rand(0, $maxVariationPercent * 10000) / 10000;
        
        // Hitung variasi (bisa naik atau turun)
        $variation = $currentValue * $randomVariationPercent;
        $change = (rand(0, 1) === 1 ? 1 : -1) * $variation;
        $newValue = $currentValue + $change;
        
        // Pastikan tetap dalam range
        return max($min, min($max, $newValue));
    }

    /**
     * Ambil data terakhir untuk ditampilkan di kartu (Optimized dengan single query)
     */
    private function getLiveDeviceData($userId)
    {
        // Optimasi: Ambil semua data terakhir dalam 1 query menggunakan subquery
        $activeToolNumbers = PlantBatch::where('user_id', $userId)
            ->where('status', 'aktif')
            ->pluck('tool_number')
            ->toArray();
        
        if (empty($activeToolNumbers)) {
            return [];
        }
        
        // Ambil data terakhir untuk semua tool dalam 1 query
        $latestSensorIds = SensorData::where('user_id', $userId)
            ->whereIn('tool_number', $activeToolNumbers)
            ->select('tool_number', DB::raw('MAX(id) as max_id'))
            ->groupBy('tool_number')
            ->pluck('max_id', 'tool_number');
        
        if ($latestSensorIds->isEmpty()) {
            return [];
        }
        
        // Ambil data sensor terakhir
        $sensors = SensorData::whereIn('id', $latestSensorIds->values())
            ->get()
            ->keyBy('tool_number');
        
        $data = [];
        foreach ($activeToolNumbers as $toolNumber) {
            $sensor = $sensors->get($toolNumber);
            if ($sensor) {
                $data[$toolNumber] = [
                    'ph' => $sensor->ph,
                    'tds' => $sensor->tds,
                    'suhu' => $sensor->suhu,
                    'level_air' => $sensor->level_air,
                    'cahaya' => $sensor->cahaya
                ];
            }
        }
        
        return $data;
    }

    private function getActuatorName($parameter, $triggerType)
    {
        $actuators = [
            'ph' => ['tinggi' => 'Pompa pH Down', 'rendah' => 'Pompa pH Up'],
            'tds' => ['tinggi' => 'Pompa Nutrisi', 'rendah' => 'Pompa Nutrisi'],
            'suhu' => ['tinggi' => 'Kipas Pendingin', 'rendah' => 'Pemanas Air'],
            'level_air' => ['tinggi' => 'Pompa Pembuangan', 'rendah' => 'Pompa Pengisian'],
            'cahaya' => ['tinggi' => 'Lampu LED', 'rendah' => 'Lampu LED'],
        ];
        return $actuators[$parameter][$triggerType] ?? 'Aktuator';
    }

    private function checkAndGenerateAlerts($lastSensor, $userId)
    {
        $alerts = [];
        $batch = PlantBatch::where('user_id', $userId)
            ->where('tool_number', $lastSensor->tool_number)
            ->where('status', 'aktif')
            ->first();
        
        if (!$batch) return $alerts;
        
        // Cek apakah ada trigger aktif untuk alat ini
        $activeTrigger = ParameterTrigger::where('user_id', $userId)
            ->where('tool_number', $lastSensor->tool_number)
            ->where('is_active', true)
            ->where('expires_at', '>', now())
            ->first();
        
        $plantType = $batch->jenis_tanaman;
        $parameterRanges = PlantParameterHelper::getParameterRanges($plantType);
        
        if (!$parameterRanges) return $alerts;
        
        $now = now();
        $timestamp = $now->timestamp;
        $waktu = $now->format('H:i');
        
        // Check each parameter
        $parameters = [
            'ph' => ['value' => $lastSensor->ph, 'name' => 'pH Air'],
            'tds' => ['value' => $lastSensor->tds, 'name' => 'TDS'],
            'suhu' => ['value' => $lastSensor->suhu, 'name' => 'Suhu'],
            'level_air' => ['value' => $lastSensor->level_air, 'name' => 'Level Air'],
            'cahaya' => ['value' => $lastSensor->cahaya, 'name' => 'Cahaya'],
        ];
        
        $cacheKey = "alert_tracking_{$userId}_{$lastSensor->tool_number}";
        $sentAlerts = Cache::get($cacheKey, []);
        
        foreach ($parameters as $paramKey => $paramInfo) {
            // Skip parameter yang sedang di-trigger (notifikasi sudah di-handle oleh checkTriggerNotifications)
            if ($activeTrigger && $activeTrigger->parameter === $paramKey) {
                continue;
            }
            
            $value = $paramInfo['value'];
            $name = $paramInfo['name'];
            $optimal = $parameterRanges[$paramKey]['optimal'] ?? null;
            $min = $parameterRanges[$paramKey]['min'] ?? null;
            $max = $parameterRanges[$paramKey]['max'] ?? null;
            
            if ($optimal === null || $min === null || $max === null) continue;
            
            $alertKey = "{$paramKey}_{$lastSensor->tool_number}";
            $lastAlertTime = $sentAlerts[$alertKey] ?? 0;
            
            // Check if out of range
            if ($value > $max) {
                if ($timestamp - $lastAlertTime > 60) { // Prevent spam (1 minute cooldown)
                    $actuatorName = $this->getActuatorName($paramKey, 'tinggi');
                    $alerts[] = [
                        'alat' => $lastSensor->tool_number,
                        'pesan' => "{$name} Tinggi ({$value}) - Dikontrol oleh {$actuatorName}",
                        'tipe' => 'danger',
                        'waktu' => $waktu,
                        'timestamp' => $timestamp
                    ];
                    $sentAlerts[$alertKey] = $timestamp;
                }
            } elseif ($value < $min) {
                if ($timestamp - $lastAlertTime > 60) {
                    $actuatorName = $this->getActuatorName($paramKey, 'rendah');
                    $alerts[] = [
                        'alat' => $lastSensor->tool_number,
                        'pesan' => "{$name} Rendah ({$value}) - Dikontrol oleh {$actuatorName}",
                        'tipe' => 'danger',
                        'waktu' => $waktu,
                        'timestamp' => $timestamp
                    ];
                    $sentAlerts[$alertKey] = $timestamp;
                }
            } else {
                // Back to normal
                if (isset($sentAlerts[$alertKey]) && $sentAlerts[$alertKey] > 0) {
                    $actuatorName = $this->getActuatorName($paramKey, $value > $optimal ? 'tinggi' : 'rendah');
                    $alerts[] = [
                        'alat' => $lastSensor->tool_number,
                        'pesan' => "Parameter {$name} sudah kembali normal - Dikontrol oleh {$actuatorName}",
                        'tipe' => 'success',
                        'waktu' => $waktu,
                        'timestamp' => $timestamp
                    ];
                    unset($sentAlerts[$alertKey]);
                }
            }
        }
        
        Cache::put($cacheKey, $sentAlerts, 86400); // 1 day
        return $alerts;
    }

    private function checkSystemHealth($currentSensors)
    {
        $alerts = [];
        $now = now()->format('H:i');
        foreach ($currentSensors as $toolId => $data) {
            if ($data['ph'] > 0 && $data['ph'] < 6.0) $alerts[] = ['alat' => $toolId, 'pesan' => "pH Rendah ({$data['ph']})", 'tipe' => 'danger', 'waktu' => $now];
            if ($data['level_air'] > 0 && $data['level_air'] < 30) $alerts[] = ['alat' => $toolId, 'pesan' => "Air Kritis ({$data['level_air']}%)", 'tipe' => 'danger', 'waktu' => $now];
        }
        return $alerts;
    }

    private function getAverageChartData($userId)
    {
        $history = SensorData::where('user_id', $userId)
            ->select(
                'created_at',
                DB::raw('AVG(ph) as avg_ph'),
                DB::raw('AVG(tds) as avg_tds'),
                DB::raw('AVG(suhu) as avg_suhu'),
                DB::raw('AVG(level_air) as avg_level'),
                DB::raw('AVG(cahaya) as avg_cahaya')
            )
            ->groupBy('created_at')
            ->latest()
            ->take(20)
            ->get()
            ->reverse();

        return [
            'labels' => $history->pluck('created_at')->map(fn($d) => $d->format('H:i')),
            'ph' => $history->pluck('avg_ph'),
            'tds' => $history->pluck('avg_tds'),
            'suhu' => $history->pluck('avg_suhu'),
            'level_air' => $history->pluck('avg_level'),
            'cahaya' => $history->pluck('avg_cahaya'),
        ];
    }

    // =======================================================================
    // 2. PAGES
    // =======================================================================

    public function index()
    {
        $user = Auth::user();
        if ($user->role === 'admin') return redirect()->route('admin.dashboard');
        if ($user->role === 'user') return redirect()->route('pembelian.index');

        $userId = Auth::id();
        
        // Jalankan simulasi hanya jika belum dijalankan dalam 15 detik terakhir (optimasi)
        // Simulasi akan dijalankan via AJAX update, tidak perlu di sini
        // $simulationCacheKey = "simulation_run_{$userId}";
        // if (!Cache::has($simulationCacheKey)) {
        //     $this->runSimulation($userId);
        //     Cache::put($simulationCacheKey, true, 15);
        // }
        
        // Ambil semua batch aktif
        $activeBatches = PlantBatch::where('user_id', $userId)
            ->where('status', 'aktif')
            ->get()
            ->keyBy('tool_number');
        
        // Ambil data monitoring
        $monitoringData = $this->getLiveDeviceData($userId);
        
        // Ambil parameter ranges untuk setiap batch
        $batchesData = [];
        foreach ($activeBatches as $batch) {
            $sensorData = $monitoringData[$batch->tool_number] ?? null;
            $parameterRanges = \App\Helpers\PlantParameterHelper::getParameterRanges($batch->jenis_tanaman);
            
            // ML prediction tidak dihitung otomatis, hanya via AJAX saat tombol ditekan
            $mlPredictions = null;
            
            // Cek status parameter
            $hasOutOfRange = false;
            if ($sensorData && $parameterRanges) {
                foreach (['ph', 'tds', 'suhu', 'level_air', 'cahaya'] as $param) {
                    $value = $sensorData[$param] ?? 0;
                    $min = $parameterRanges[$param]['min'] ?? null;
                    $max = $parameterRanges[$param]['max'] ?? null;
                    
                    if ($min !== null && $max !== null && ($value < $min || $value > $max)) {
                        $hasOutOfRange = true;
                        break;
                    }
                }
            }
            
            $batchesData[$batch->tool_number] = [
                'batch' => $batch,
                'sensor' => $sensorData,
                'ml_predictions' => $mlPredictions,
                'has_out_of_range' => $hasOutOfRange,
                'parameter_ranges' => $parameterRanges,
            ];
        }
        
        $harvestHistory = PlantBatch::where('user_id', $userId)->where('status', 'selesai')->latest('updated_at')->paginate(5);
        $alerts = []; 

        return view('dashboard', compact('batchesData', 'alerts', 'harvestHistory'));
    }

    public function devices()
    {
        if (Auth::user()->role !== 'petani') return redirect()->route('dashboard');
        $userId = Auth::id();
        
        $activeBatches = PlantBatch::where('user_id', $userId)->where('status', 'aktif')->get()->keyBy('tool_number');
        $monitoringData = $this->getLiveDeviceData($userId);
        
        // Ambil semua trigger aktif untuk ditampilkan target-nya
        $activeTriggers = ParameterTrigger::where('user_id', $userId)
            ->where('is_active', true)
            ->where('expires_at', '>', now())
            ->get()
            ->keyBy('tool_number');

        return view('devices', compact('activeBatches', 'monitoringData', 'activeTriggers'));
    }

    public function showDeviceDetail($toolNumber)
    {
        $userId = Auth::id();
        
        $allTools = [];
        for ($i = 1; $i <= 8; $i++) {
            $b = PlantBatch::where('user_id', $userId)->where('tool_number', $i)->where('status', 'aktif')->first();
            $allTools[] = ['number' => $i, 'status' => $b ? 'Aktif' : 'Idle', 'plant' => $b ? $b->jenis_tanaman : 'Kosong'];
        }

        $currentBatch = PlantBatch::where('user_id', $userId)->where('tool_number', $toolNumber)->where('status', 'aktif')->first();
        
        $liveDataRaw = $this->getLiveDeviceData($userId);
        $liveData = $liveDataRaw[$toolNumber] ?? ['ph'=>0, 'tds'=>0, 'suhu'=>0, 'level_air'=>0, 'cahaya'=>0];

        $history = SensorData::where('user_id', $userId)->where('tool_number', $toolNumber)->latest()->take(30)->get()->reverse();
        // Format label waktu dengan spacing yang lebih baik (setiap 3 data point) - KEMBALI KE AWAL
        $labels = $history->pluck('created_at')->map(function($d, $index) use ($history) {
            // Tampilkan label setiap 3 data point untuk menghindari numpuk
            if ($index % 3 === 0 || $index === $history->count() - 1) {
                return $d->format('H:i');
            }
            return '';
        });
        $chartData = [
            'labels' => $labels,
            'ph' => $history->pluck('ph'), 'tds' => $history->pluck('tds'), 'suhu' => $history->pluck('suhu'),
            'level_air' => $history->pluck('level_air'), 'cahaya' => $history->pluck('cahaya'),
        ];
        
        // Ambil parameter ranges untuk tanaman ini
        $parameterRanges = null;
        $parameterStatus = null;
        $chartRanges = null;
        
        if ($currentBatch) {
            $parameterRanges = \App\Helpers\PlantParameterHelper::getParameterRanges($currentBatch->jenis_tanaman);
            
            // Hitung status untuk setiap parameter
            $parameterStatus = [];
            foreach (['ph', 'tds', 'suhu', 'level_air', 'cahaya'] as $param) {
                $value = $liveData[$param] ?? 0;
                if ($value > 0) {
                    $parameterStatus[$param] = \App\Helpers\PlantParameterHelper::calculatePosition(
                        $value,
                        $parameterRanges[$param]['min'],
                        $parameterRanges[$param]['max'],
                        $parameterRanges[$param]['optimal']
                    );
                    $parameterStatus[$param]['value'] = $value;
                }
            }
            
            // Chart ranges: ±1 dari range ideal (misal pH 5.5-6.5, grafik 4.5-7.5)
            // Untuk parameter lain, tambahkan margin yang sesuai
            $chartRanges = [
                'ph' => ['min' => max(0, $parameterRanges['ph']['min'] - 1), 'max' => min(14, $parameterRanges['ph']['max'] + 1)],
                'tds' => ['min' => max(0, $parameterRanges['tds']['min'] - 200), 'max' => $parameterRanges['tds']['max'] + 200],
                'suhu' => ['min' => max(0, $parameterRanges['suhu']['min'] - 1), 'max' => min(50, $parameterRanges['suhu']['max'] + 1)],
                'level_air' => ['min' => max(0, $parameterRanges['level_air']['min'] - 10), 'max' => min(100, $parameterRanges['level_air']['max'] + 10)],
                'cahaya' => ['min' => max(0, $parameterRanges['cahaya']['min'] - 500), 'max' => $parameterRanges['cahaya']['max'] + 500],
            ];
        }

        return view('detail', compact('allTools', 'currentBatch', 'toolNumber', 'liveData', 'chartData', 'parameterRanges', 'parameterStatus', 'chartRanges'));
    }
    
    /**
     * API untuk update data detail secara AJAX
     */
    public function getDeviceDetailData($toolNumber)
    {
        $userId = Auth::id();
        
        // Jalankan simulasi untuk generate data baru
        $this->runSimulation($userId);
        
        $currentBatch = PlantBatch::where('user_id', $userId)->where('tool_number', $toolNumber)->where('status', 'aktif')->first();
        
        $liveDataRaw = $this->getLiveDeviceData($userId);
        $liveData = $liveDataRaw[$toolNumber] ?? ['ph'=>0, 'tds'=>0, 'suhu'=>0, 'level_air'=>0, 'cahaya'=>0];

        $history = SensorData::where('user_id', $userId)->where('tool_number', $toolNumber)->latest()->take(30)->get()->reverse();
        // Format label waktu dengan spacing yang lebih baik (setiap 3 data point) - KEMBALI KE AWAL
        $labels = $history->pluck('created_at')->map(function($d, $index) use ($history) {
            // Tampilkan label setiap 3 data point untuk menghindari numpuk
            if ($index % 3 === 0 || $index === $history->count() - 1) {
                return $d->format('H:i');
            }
            return '';
        });
        $chartData = [
            'labels' => $labels,
            'ph' => $history->pluck('ph'), 'tds' => $history->pluck('tds'), 'suhu' => $history->pluck('suhu'),
            'level_air' => $history->pluck('level_air'), 'cahaya' => $history->pluck('cahaya'),
        ];
        
        // Ambil parameter ranges untuk tanaman ini
        $parameterRanges = null;
        $parameterStatus = null;
        $chartRanges = null;
        
        if ($currentBatch) {
            $parameterRanges = \App\Helpers\PlantParameterHelper::getParameterRanges($currentBatch->jenis_tanaman);
            
            // Hitung status untuk setiap parameter
            $parameterStatus = [];
            foreach (['ph', 'tds', 'suhu', 'level_air', 'cahaya'] as $param) {
                $value = $liveData[$param] ?? 0;
                if ($value > 0) {
                    $parameterStatus[$param] = \App\Helpers\PlantParameterHelper::calculatePosition(
                        $value,
                        $parameterRanges[$param]['min'],
                        $parameterRanges[$param]['max'],
                        $parameterRanges[$param]['optimal']
                    );
                    $parameterStatus[$param]['value'] = $value;
                }
            }
            
            // Chart ranges: ±1 dari range ideal (misal pH 5.5-6.5, grafik 4.5-7.5)
            // Untuk parameter lain, tambahkan margin yang sesuai
            $chartRanges = [
                'ph' => ['min' => max(0, $parameterRanges['ph']['min'] - 1), 'max' => min(14, $parameterRanges['ph']['max'] + 1)],
                'tds' => ['min' => max(0, $parameterRanges['tds']['min'] - 200), 'max' => $parameterRanges['tds']['max'] + 200],
                'suhu' => ['min' => max(0, $parameterRanges['suhu']['min'] - 1), 'max' => min(50, $parameterRanges['suhu']['max'] + 1)],
                'level_air' => ['min' => max(0, $parameterRanges['level_air']['min'] - 10), 'max' => min(100, $parameterRanges['level_air']['max'] + 10)],
                'cahaya' => ['min' => max(0, $parameterRanges['cahaya']['min'] - 500), 'max' => $parameterRanges['cahaya']['max'] + 500],
            ];
        }
        
        return response()->json([
            'liveData' => $liveData,
            'chartData' => $chartData,
            'parameterStatus' => $parameterStatus,
            'chartRanges' => $chartRanges
        ]);
    }


    // =======================================================================
    // 3. API AJAX (REALTIME)
    // =======================================================================

    // Dipanggil oleh Halaman DEVICES (Tiap 15 Detik)
    public function getBatchGrid()
    {
        $userId = Auth::id();
        
        // 1. Jalankan Simulasi (Generate Data Baru dan Simpan ke Database)
        // Data yang di-generate otomatis masuk ke Riwayat Data Sensor
        $this->runSimulation($userId); 

        // 2. Ambil Data Terbaru
        $batches = PlantBatch::where('user_id', $userId)->where('status', 'aktif')->get()->keyBy('tool_number');
        $monitoringData = $this->getLiveDeviceData($userId);
        
        // Ambil semua trigger aktif untuk ditampilkan target-nya
        $activeTriggers = ParameterTrigger::where('user_id', $userId)
            ->where('is_active', true)
            ->where('expires_at', '>', now())
            ->get()
            ->keyBy('tool_number');
        
        return view('partials.dashboard-grid', ['batches' => $batches, 'monitoringData' => $monitoringData, 'activeTriggers' => $activeTriggers]);
    }

    // Dipanggil oleh Halaman DASHBOARD (Tiap 15 Detik)
    public function getAlerts()
    {
        if (Auth::user()->role !== 'petani') {
            return response()->json(['error' => 'Unauthorized'], 403);
        }
        
        $userId = Auth::id();
        
        // Get alerts from cache (actuator triggers and system alerts)
        $actuatorAlerts = Cache::get("actuator_alerts_{$userId}", []);
        $systemAlerts = Cache::get("system_alerts_{$userId}", []);
        
        // Real-time checking with 10-second cache to prevent excessive queries
        $cacheKey = "realtime_alerts_check_{$userId}";
        $lastCheck = Cache::get($cacheKey);
        
        if (!$lastCheck || (now()->timestamp - $lastCheck) > 10) {
            // Get latest sensor data for all active batches
            $activeBatches = PlantBatch::where('user_id', $userId)
                ->where('status', 'aktif')
                ->pluck('tool_number');
            
            $lastSensors = SensorData::where('user_id', $userId)
                ->whereIn('tool_number', $activeBatches)
                ->select('tool_number', DB::raw('MAX(id) as max_id'))
                ->groupBy('tool_number')
                ->get()
                ->map(function($item) use ($userId) {
                    return SensorData::where('user_id', $userId)
                        ->where('tool_number', $item->tool_number)
                        ->where('id', $item->max_id)
                        ->first();
                })
                ->filter();
            
            $realtimeAlerts = [];
            foreach ($lastSensors as $lastSensor) {
                $realtimeAlerts = array_merge($realtimeAlerts, $this->checkAndGenerateAlerts($lastSensor, $userId));
            }
            
            // Merge with cached alerts
            $systemAlerts = array_merge($systemAlerts, $realtimeAlerts);
            Cache::put("system_alerts_{$userId}", $systemAlerts, 86400); // 1 day
            Cache::put($cacheKey, now()->timestamp, 10); // 10 seconds
        }
        
        // Merge all alerts
        $allAlerts = array_merge($actuatorAlerts, $systemAlerts);
        
        // Add support messages
        $supportMsg = \App\Models\HelpMessage::where('user_id', $userId)
            ->where('is_admin_reply', true)
            ->where('is_read', false)
            ->latest()
            ->get();
        foreach($supportMsg as $msg) {
            $allAlerts[] = [
                'tipe' => 'info',
                'alat' => 'Support',
                'pesan' => 'Pesan Admin',
                'waktu' => $msg->created_at->format('H:i'),
                'timestamp' => $msg->created_at->timestamp
            ];
        }
        
        // Sort by timestamp (newest first)
        usort($allAlerts, function($a, $b) {
            $timeA = $a['timestamp'] ?? (isset($a['waktu']) ? strtotime($a['waktu']) : 0);
            $timeB = $b['timestamp'] ?? (isset($b['waktu']) ? strtotime($b['waktu']) : 0);
            return $timeB - $timeA;
        });
        
        return view('dashboard-alerts', ['alerts' => $allAlerts]);
    }

    public function getChartData()
    {
        $userId = Auth::id();
        return response()->json($this->getAverageChartData($userId));
    }

    public function getHarvestHistory(Request $request)
    {
        $query = PlantBatch::where('user_id', Auth::id())->where('status', 'selesai');
        if ($request->sort == 'terlama') $query->oldest('updated_at');
        else $query->latest('updated_at');
        $history = $query->paginate(5);
        return view('partials.harvest-history', compact('history'));
    }

    /**
     * Get ML Prediction untuk tool tertentu (via AJAX) - Menggunakan file pkl dan joblib
     */
    public function getMLPrediction($toolNumber)
    {
        if (Auth::user()->role !== 'petani') {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $userId = Auth::id();
        
        // Ambil data sensor terakhir
        $lastSensor = SensorData::where('user_id', $userId)
            ->where('tool_number', $toolNumber)
            ->latest()
            ->first();
        
        if (!$lastSensor) {
            return response()->json([
                'success' => false,
                'message' => 'Data sensor tidak ditemukan'
            ]);
        }
        
        try {
            // Mapping data sensor ke parameter ML
            // DHT_temp dan water_temp: gunakan suhu yang sama
            // DHT_humidity: default 60% (karena tidak ada sensor kelembapan)
            $dht_temp = $lastSensor->suhu ?? 25.0;
            $dht_humidity = 60.0; // Default kelembapan 60%
            $water_temp = $lastSensor->suhu ?? 25.0;
            $water_level = $lastSensor->level_air ?? 50.0;
            
            $phPrediction = \App\Helpers\MLPredictionHelper::predictPH(
                $lastSensor->tds ?? 0,
                $dht_temp,
                $dht_humidity,
                $water_temp,
                $water_level
            );
            
            $tdsPrediction = \App\Helpers\MLPredictionHelper::predictTDS(
                $lastSensor->ph ?? 6.5,
                $dht_temp,
                $dht_humidity,
                $water_temp,
                $water_level
            );
            
            if ($phPrediction === null && $tdsPrediction === null) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal mendapatkan prediksi ML. Pastikan file pkl dan joblib tersedia di storage/app/ml_models/'
                ]);
            }
            
            return response()->json([
                'success' => true,
                'predictions' => [
                    'ph' => $phPrediction,
                    'tds' => $tdsPrediction,
                ],
                'real' => [
                    'ph' => $lastSensor->ph,
                    'tds' => $lastSensor->tds,
                ]
            ]);
            
        } catch (\Exception $e) {
            \Log::error('ML Prediction Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }
}