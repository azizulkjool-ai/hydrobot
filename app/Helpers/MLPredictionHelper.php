<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Storage;
use Exception;

class MLPredictionHelper
{
    /**
     * Prediksi pH menggunakan model ML
     * Berdasarkan kode ML: Input = TDS, DHT_temp, DHT_humidity, water_temp, water_level
     * 
     * @param float $tds
     * @param float $dht_temp (suhu udara)
     * @param float $dht_humidity (kelembapan udara)
     * @param float $water_temp (suhu air)
     * @param float $water_level (level air)
     * @return float|null
     */
    public static function predictPH($tds, $dht_temp, $dht_humidity, $water_temp, $water_level)
    {
        try {
            // Cache key berdasarkan input data (dengan rounding untuk cache hit lebih baik)
            $cacheKey = 'ml_pred_ph_' . md5(round($tds) . '_' . round($dht_temp, 1) . '_' . round($dht_humidity) . '_' . round($water_temp, 1) . '_' . round($water_level));
            
            // Cek cache dulu (TTL 5 menit)
            $cached = \Illuminate\Support\Facades\Cache::get($cacheKey);
            if ($cached !== null) {
                return $cached;
            }
            
            // Load scaler dan model
            $scalerPath = storage_path('app/ml_models/scaler_pH.pkl');
            $modelPath = storage_path('app/ml_models/xgb_pH.joblib');
            
            if (!file_exists($scalerPath) || !file_exists($modelPath)) {
                return null;
            }
            
            // Gunakan Python untuk prediksi
            $pythonScript = storage_path('app/ml_models/predict_ph.py');
            
            // Buat script Python sesuai dengan kode ML: TDS, DHT_temp, DHT_humidity, water_temp, water_level
            $pythonCode = <<<'PYTHON'
import sys
import os
import pickle
import joblib
import numpy as np

try:
    scaler_path = sys.argv[1]
    model_path = sys.argv[2]
    tds = float(sys.argv[3])
    dht_temp = float(sys.argv[4])
    dht_humidity = float(sys.argv[5])
    water_temp = float(sys.argv[6])
    water_level = float(sys.argv[7])
    
    # Check if files exist
    if not os.path.exists(scaler_path):
        print("ERROR: Scaler file not found: " + scaler_path, file=sys.stderr)
        sys.exit(1)
    
    if not os.path.exists(model_path):
        print("ERROR: Model file not found: " + model_path, file=sys.stderr)
        sys.exit(1)
    
    # Load scaler dan model - gunakan joblib untuk keduanya karena lebih kompatibel
    try:
        # Coba load dengan joblib dulu (lebih kompatibel)
        try:
            scaler = joblib.load(scaler_path)
        except:
            # Fallback ke pickle dengan berbagai encoding
            with open(scaler_path, 'rb') as f:
                try:
                    scaler = pickle.load(f, encoding='latin1')
                except:
                    f.seek(0)
                    try:
                        scaler = pickle.load(f, encoding='bytes')
                    except:
                        f.seek(0)
                        # Coba dengan protokol pickle yang lebih rendah
                        import pickle5
                        scaler = pickle5.load(f)
    except Exception as e:
        print("ERROR loading scaler: " + str(e), file=sys.stderr)
        import traceback
        traceback.print_exc(file=sys.stderr)
        sys.exit(1)
    
    try:
        model = joblib.load(model_path)
    except Exception as e:
        print("ERROR loading model: " + str(e), file=sys.stderr)
        import traceback
        traceback.print_exc(file=sys.stderr)
        sys.exit(1)
    
    # Prepare input data sesuai urutan: TDS, DHT_temp, DHT_humidity, water_temp, water_level
    input_data = np.array([[tds, dht_temp, dht_humidity, water_temp, water_level]])
    
    # Scale data
    scaled_data = scaler.transform(input_data)
    
    # Predict
    prediction = model.predict(scaled_data)[0]
    
    print(prediction)
    
except Exception as e:
    print("ERROR: " + str(e), file=sys.stderr)
    import traceback
    traceback.print_exc(file=sys.stderr)
    sys.exit(1)
PYTHON;
            file_put_contents($pythonScript, $pythonCode);
            
            // Execute Python script dengan timeout - gunakan absolute path
            $pythonScriptAbs = str_replace('/', DIRECTORY_SEPARATOR, $pythonScript);
            $scalerPathAbs = str_replace('/', DIRECTORY_SEPARATOR, $scalerPath);
            $modelPathAbs = str_replace('/', DIRECTORY_SEPARATOR, $modelPath);
            
            // Escape paths untuk Windows
            $pythonScriptEscaped = escapeshellarg($pythonScriptAbs);
            $scalerPathEscaped = escapeshellarg($scalerPathAbs);
            $modelPathEscaped = escapeshellarg($modelPathAbs);
            
            $command = sprintf(
                'python %s %s %s %f %f %f %f %f 2>&1',
                $pythonScriptEscaped,
                $scalerPathEscaped,
                $modelPathEscaped,
                $tds,
                $dht_temp,
                $dht_humidity,
                $water_temp,
                $water_level
            );
            
            $output = @shell_exec($command);
            
            // Log output untuk debugging (hanya jika error)
            if (empty($output)) {
                \Log::error('ML Prediction PH: Empty output from Python script');
                return null;
            }
            
            // Cek jika output mengandung error SEBENARNYA (bukan warning)
            // Skip jika hanya warning (UserWarning, InconsistentVersionWarning, dll)
            $realErrorPatterns = [
                '/Traceback \(most recent call last\)/i',
                '/File ".*", line \d+/i',
                '/Exception:/i',
                '/^ERROR:/im',
                '/SyntaxError:/i',
                '/NameError:/i',
                '/ImportError:/i',
            ];
            
            $hasRealError = false;
            foreach ($realErrorPatterns as $pattern) {
                if (preg_match($pattern, $output)) {
                    $hasRealError = true;
                    break;
                }
            }
            
            // Jika ada error sebenarnya, log dan return null
            if ($hasRealError) {
                \Log::error('ML Prediction PH Python Error: ' . substr($output, 0, 1000));
                return null;
            }
            
            // Extract hanya angka dari output (bisa ada warning di output)
            // Cari baris yang berisi angka saja (bukan warning)
            $lines = explode("\n", trim($output));
            $prediction = null;
            
            // Cari dari belakang (output biasanya di akhir setelah semua warning)
            for ($i = count($lines) - 1; $i >= 0; $i--) {
                $line = trim($lines[$i]);
                // Skip baris kosong
                if (empty($line)) {
                    continue;
                }
                
                // Skip baris yang jelas-jelas warning atau error message
                if (stripos($line, 'warning') !== false || 
                    stripos($line, 'warn(') !== false ||
                    stripos($line, 'UserWarning') !== false ||
                    stripos($line, 'InconsistentVersion') !== false ||
                    stripos($line, 'setstate') !== false ||
                    stripos($line, 'validation.py') !== false ||
                    stripos($line, 'base.py') !== false ||
                    stripos($line, 'pickle.py') !== false ||
                    stripos($line, 'error_msg.h') !== false) {
                    continue;
                }
                
                // Cek jika baris ini hanya angka (bisa dengan titik desimal)
                // Pattern: hanya angka dan titik, bisa negatif
                if (preg_match('/^-?\d+\.?\d*$/', $line)) {
                    $val = floatval($line);
                    // Validasi range pH (0-14, tapi biasanya 4-10)
                    if ($val > 0 && $val <= 14) {
                        $prediction = $val;
                        break;
                    }
                }
            }
            
            if ($prediction === null) {
                \Log::error('ML Prediction PH: Could not extract prediction. Last 300 chars: ' . substr($output, -300));
                return null;
            }
            
            $result = round($prediction, 2);
            
            // Cache hasil prediksi (5 menit)
            \Illuminate\Support\Facades\Cache::put($cacheKey, $result, 300);
            
            return $result;
            
        } catch (Exception $e) {
            \Log::error('ML Prediction PH Error: ' . $e->getMessage() . ' | Trace: ' . $e->getTraceAsString());
            return null;
        }
    }
    
    /**
     * Prediksi TDS menggunakan model ML
     * Berdasarkan kode ML: Input = pH, DHT_temp, DHT_humidity, water_temp, water_level
     * 
     * @param float $ph
     * @param float $dht_temp (suhu udara)
     * @param float $dht_humidity (kelembapan udara)
     * @param float $water_temp (suhu air)
     * @param float $water_level (level air)
     * @return float|null
     */
    public static function predictTDS($ph, $dht_temp, $dht_humidity, $water_temp, $water_level)
    {
        try {
            // Cache key berdasarkan input data (dengan rounding untuk cache hit lebih baik)
            $cacheKey = 'ml_pred_tds_' . md5(round($ph, 1) . '_' . round($dht_temp, 1) . '_' . round($dht_humidity) . '_' . round($water_temp, 1) . '_' . round($water_level));
            
            // Cek cache dulu (TTL 5 menit)
            $cached = \Illuminate\Support\Facades\Cache::get($cacheKey);
            if ($cached !== null) {
                return $cached;
            }
            
            // Load scaler dan model
            $scalerPath = storage_path('app/ml_models/scaler_TDS.pkl');
            $modelPath = storage_path('app/ml_models/xgb_TDS.joblib');
            
            if (!file_exists($scalerPath) || !file_exists($modelPath)) {
                return null;
            }
            
            // Gunakan Python untuk prediksi
            $pythonScript = storage_path('app/ml_models/predict_tds.py');
            
            // Buat script Python sesuai dengan kode ML: pH, DHT_temp, DHT_humidity, water_temp, water_level
            $pythonCode = <<<'PYTHON'
import sys
import os
import pickle
import joblib
import numpy as np

try:
    scaler_path = sys.argv[1]
    model_path = sys.argv[2]
    ph = float(sys.argv[3])
    dht_temp = float(sys.argv[4])
    dht_humidity = float(sys.argv[5])
    water_temp = float(sys.argv[6])
    water_level = float(sys.argv[7])
    
    # Check if files exist
    if not os.path.exists(scaler_path):
        print("ERROR: Scaler file not found: " + scaler_path, file=sys.stderr)
        sys.exit(1)
    
    if not os.path.exists(model_path):
        print("ERROR: Model file not found: " + model_path, file=sys.stderr)
        sys.exit(1)
    
    # Load scaler dan model - gunakan joblib untuk keduanya karena lebih kompatibel
    try:
        # Coba load dengan joblib dulu (lebih kompatibel)
        try:
            scaler = joblib.load(scaler_path)
        except:
            # Fallback ke pickle dengan berbagai encoding
            with open(scaler_path, 'rb') as f:
                try:
                    scaler = pickle.load(f, encoding='latin1')
                except:
                    f.seek(0)
                    try:
                        scaler = pickle.load(f, encoding='bytes')
                    except:
                        f.seek(0)
                        # Coba dengan protokol pickle yang lebih rendah
                        import pickle5
                        scaler = pickle5.load(f)
    except Exception as e:
        print("ERROR loading scaler: " + str(e), file=sys.stderr)
        import traceback
        traceback.print_exc(file=sys.stderr)
        sys.exit(1)
    
    try:
        model = joblib.load(model_path)
    except Exception as e:
        print("ERROR loading model: " + str(e), file=sys.stderr)
        import traceback
        traceback.print_exc(file=sys.stderr)
        sys.exit(1)
    
    # Prepare input data sesuai urutan: pH, DHT_temp, DHT_humidity, water_temp, water_level
    input_data = np.array([[ph, dht_temp, dht_humidity, water_temp, water_level]])
    
    # Scale data
    scaled_data = scaler.transform(input_data)
    
    # Predict
    prediction = model.predict(scaled_data)[0]
    
    print(prediction)
    
except Exception as e:
    print("ERROR: " + str(e), file=sys.stderr)
    import traceback
    traceback.print_exc(file=sys.stderr)
    sys.exit(1)
PYTHON;
            file_put_contents($pythonScript, $pythonCode);
            
            // Execute Python script dengan timeout - gunakan absolute path
            $pythonScriptAbs = str_replace('/', DIRECTORY_SEPARATOR, $pythonScript);
            $scalerPathAbs = str_replace('/', DIRECTORY_SEPARATOR, $scalerPath);
            $modelPathAbs = str_replace('/', DIRECTORY_SEPARATOR, $modelPath);
            
            // Escape paths untuk Windows
            $pythonScriptEscaped = escapeshellarg($pythonScriptAbs);
            $scalerPathEscaped = escapeshellarg($scalerPathAbs);
            $modelPathEscaped = escapeshellarg($modelPathAbs);
            
            // Redirect stderr ke null untuk suppress warning, stdout tetap diambil
            $command = sprintf(
                'python %s %s %s %f %f %f %f %f 2>$null',
                $pythonScriptEscaped,
                $scalerPathEscaped,
                $modelPathEscaped,
                $ph,
                $dht_temp,
                $dht_humidity,
                $water_temp,
                $water_level
            );
            
            $output = @shell_exec($command);
            
            // Jika output kosong, coba dengan 2>&1 (untuk debug)
            if (empty($output)) {
                $command = sprintf(
                    'python %s %s %s %f %f %f %f %f 2>&1',
                    $pythonScriptEscaped,
                    $scalerPathEscaped,
                    $modelPathEscaped,
                    $ph,
                    $dht_temp,
                    $dht_humidity,
                    $water_temp,
                    $water_level
                );
                $output = @shell_exec($command);
            }
            
            // Log output untuk debugging (hanya jika error)
            if (empty($output)) {
                \Log::error('ML Prediction TDS: Empty output from Python script');
                return null;
            }
            
            // Cek jika output mengandung error SEBENARNYA (bukan warning)
            // Skip jika hanya warning (UserWarning, InconsistentVersionWarning, dll)
            $realErrorPatterns = [
                '/Traceback \(most recent call last\)/i',
                '/File ".*", line \d+/i',
                '/Exception:/i',
                '/^ERROR:/im',
                '/SyntaxError:/i',
                '/NameError:/i',
                '/ImportError:/i',
            ];
            
            $hasRealError = false;
            foreach ($realErrorPatterns as $pattern) {
                if (preg_match($pattern, $output)) {
                    $hasRealError = true;
                    break;
                }
            }
            
            // Jika ada error sebenarnya, log dan return null
            if ($hasRealError) {
                \Log::error('ML Prediction TDS Python Error: ' . substr($output, 0, 1000));
                return null;
            }
            
            // Extract hanya angka dari output (bisa ada warning di output)
            // Cari baris yang berisi angka saja (bukan warning)
            $lines = explode("\n", trim($output));
            $prediction = null;
            
            // Cari dari belakang (output biasanya di akhir setelah semua warning)
            for ($i = count($lines) - 1; $i >= 0; $i--) {
                $line = trim($lines[$i]);
                // Skip baris kosong
                if (empty($line)) {
                    continue;
                }
                
                // Skip baris yang jelas-jelas warning atau error message
                if (stripos($line, 'warning') !== false || 
                    stripos($line, 'warn(') !== false ||
                    stripos($line, 'UserWarning') !== false ||
                    stripos($line, 'InconsistentVersion') !== false ||
                    stripos($line, 'setstate') !== false ||
                    stripos($line, 'validation.py') !== false ||
                    stripos($line, 'base.py') !== false ||
                    stripos($line, 'pickle.py') !== false ||
                    stripos($line, 'error_msg.h') !== false) {
                    continue;
                }
                
                // Cek jika baris ini hanya angka (bisa dengan titik desimal)
                // Pattern: hanya angka dan titik, bisa negatif
                if (preg_match('/^-?\d+\.?\d*$/', $line)) {
                    $val = floatval($line);
                    // Validasi range TDS (harus positif, biasanya 100-3000)
                    if ($val > 0 && $val < 10000) {
                        $prediction = $val;
                        break;
                    }
                }
            }
            
            if ($prediction === null) {
                \Log::error('ML Prediction TDS: Could not extract prediction. Last 300 chars: ' . substr($output, -300));
                return null;
            }
            
            $result = round($prediction);
            
            // Cache hasil prediksi (5 menit)
            \Illuminate\Support\Facades\Cache::put($cacheKey, $result, 300);
            
            return $result;
            
        } catch (Exception $e) {
            \Log::error('ML Prediction TDS Error: ' . $e->getMessage() . ' | Trace: ' . $e->getTraceAsString());
            return null;
        }
    }
}

