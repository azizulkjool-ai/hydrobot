<?php

namespace App\Http\Controllers;

use App\Models\PlantBatch;
use App\Models\SensorData;
use App\Helpers\PlantParameterHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SensorHistoryController extends Controller
{
    public function index(Request $request)
    {
        if (Auth::user()->role !== 'petani') {
            return redirect()->route('dashboard');
        }

        $userId = Auth::id();
        
        // Get tool number from query parameter (from Kelola Meja)
        $toolNumber = $request->input('tool');
        
        // Get filter parameters
        $selectedTool = $request->input('tool_filter', $toolNumber);
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        
        // DEFAULT: Jika tidak ada filter tanggal, tampilkan data hari ini saja
        if (!$startDate && !$endDate) {
            $startDate = Carbon::today()->format('Y-m-d');
            $endDate = Carbon::today()->format('Y-m-d');
        }
        
        $sensors = $request->input('sensors', ['ph', 'tds', 'suhu', 'level_air', 'cahaya']); // Default all sensors
        
        // Get selected batch based on tool number
        $selectedBatch = null;
        if ($selectedTool) {
            $selectedBatch = PlantBatch::where('user_id', $userId)
                ->where('tool_number', $selectedTool)
                ->where('status', 'aktif')
                ->first();
        }
        
        // If no batch found, get first active batch
        if (!$selectedBatch) {
            $selectedBatch = PlantBatch::where('user_id', $userId)
                ->where('status', 'aktif')
                ->first();
            if ($selectedBatch) {
                $selectedTool = $selectedBatch->tool_number;
            }
        }
        
        // Get all active batches for dropdown
        $activeBatches = PlantBatch::where('user_id', $userId)
            ->where('status', 'aktif')
            ->get();
        
        // Build query for sensor data
        $query = SensorData::where('user_id', $userId);
        
        if ($selectedTool) {
            $query->where('tool_number', $selectedTool);
        }
        
        // Apply date filters (default sudah di-set ke hari ini jika tidak ada filter)
        if ($startDate) {
            $query->whereDate('created_at', '>=', Carbon::parse($startDate)->format('Y-m-d'));
        }
        
        if ($endDate) {
            $query->whereDate('created_at', '<=', Carbon::parse($endDate)->format('Y-m-d'));
        }
        
        // Get total count before pagination
        $totalData = $query->count();
        
        // Get all data for chart (not paginated, sesuai filter)
        $chartDataRaw = (clone $query)->latest('created_at')->get();
        
        // Prepare chart data with day format
        $chartData = $this->prepareChartData($chartDataRaw, $selectedBatch);
        
        // Paginate results (50 per page) untuk tabel
        $sensorData = $query->latest('created_at')->paginate(50);
        
        return view('sensor-history.index', compact(
            'activeBatches', 
            'selectedBatch', 
            'selectedTool',
            'startDate',
            'endDate',
            'sensors',
            'sensorData',
            'totalData',
            'chartData'
        ));
    }

    public function export(Request $request)
    {
        if (Auth::user()->role !== 'petani') {
            return redirect()->route('dashboard');
        }

        $userId = Auth::id();
        $format = $request->input('format', 'csv');
        $selectedTool = $request->input('tool');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $sensors = $request->input('sensors', ['ph', 'tds', 'suhu', 'level_air', 'cahaya']); // Get selected sensors

        // Build query
        $query = SensorData::where('user_id', $userId);
        
        if ($selectedTool) {
            $query->where('tool_number', $selectedTool);
        }
        
        if ($startDate) {
            $query->whereDate('created_at', '>=', Carbon::parse($startDate)->format('Y-m-d'));
        }
        
        if ($endDate) {
            $query->whereDate('created_at', '<=', Carbon::parse($endDate)->format('Y-m-d'));
        }
        
        $sensorData = $query->latest('created_at')->get();
        
        // Get batch info (cari yang aktif dulu, kalau tidak ada cari yang baru selesai)
        $batch = null;
        if ($selectedTool) {
            // Cari batch aktif dulu
            $batch = PlantBatch::where('user_id', $userId)
                ->where('tool_number', $selectedTool)
                ->where('status', 'aktif')
                ->first();
            
            // Kalau tidak ada yang aktif, cari yang baru selesai (untuk export setelah panen)
            if (!$batch) {
                $batch = PlantBatch::where('user_id', $userId)
                    ->where('tool_number', $selectedTool)
                    ->where('status', 'selesai')
                    ->latest('updated_at')
                    ->first();
            }
        }

        switch ($format) {
            case 'csv':
                return $this->exportCSV($sensorData, $batch, $sensors);
            case 'excel':
                return $this->exportExcel($sensorData, $batch, $sensors);
            case 'pdf':
                return $this->exportPDF($sensorData, $batch, $sensors);
            default:
                return redirect()->route('sensor-history.index');
        }
    }

    private function exportCSV($sensorData, $batch, $sensors)
    {
        // Generate filename: Meja_X_Tanaman_TanggalBatch.csv
        $filename = 'sensor_history_';
        if ($batch) {
            $filename .= 'Meja_' . $batch->tool_number . '_';
            $filename .= str_replace(' ', '_', $batch->jenis_tanaman) . '_';
            if ($batch->tanggal_tanam) {
                $filename .= Carbon::parse($batch->tanggal_tanam)->format('Y-m-d');
            } else {
                $filename .= date('Y-m-d');
            }
        } else {
            $filename .= date('Y-m-d_His');
        }
        $filename .= '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        // Map sensor names
        $sensorLabels = [
            'ph' => 'pH',
            'tds' => 'TDS (ppm)',
            'suhu' => 'Suhu (°C)',
            'level_air' => 'Level Air (%)',
            'cahaya' => 'Cahaya (lumens)',
        ];

        $callback = function() use ($sensorData, $batch, $sensors, $sensorLabels) {
            $file = fopen('php://output', 'w');
            
            // BOM for UTF-8
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Build header based on selected sensors
            $header = ['Tanggal & Waktu'];
            foreach ($sensors as $sensor) {
                if (isset($sensorLabels[$sensor])) {
                    $header[] = $sensorLabels[$sensor];
                }
            }
            fputcsv($file, $header);
            
            // Data
            foreach ($sensorData as $data) {
                $row = [$data->created_at->format('d/m/Y H:i:s')];
                
                foreach ($sensors as $sensor) {
                    switch ($sensor) {
                        case 'ph':
                            $row[] = number_format($data->ph, 1);
                            break;
                        case 'tds':
                            $row[] = number_format($data->tds, 0);
                            break;
                        case 'suhu':
                            $row[] = number_format($data->suhu, 1);
                            break;
                        case 'level_air':
                            $row[] = number_format($data->level_air, 0);
                            break;
                        case 'cahaya':
                            $row[] = number_format($data->cahaya, 0);
                            break;
                    }
                }
                
                fputcsv($file, $row);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function exportExcel($sensorData, $batch, $sensors)
    {
        // Generate filename: Meja_X_Tanaman_TanggalBatch.xls
        // Using .xls extension for Excel XML format (Excel 2003 XML Spreadsheet)
        // This format can be opened by modern Excel without external libraries
        $filename = 'sensor_history_';
        if ($batch) {
            $filename .= 'Meja_' . $batch->tool_number . '_';
            $filename .= str_replace(' ', '_', $batch->jenis_tanaman) . '_';
            if ($batch->tanggal_tanam) {
                $filename .= Carbon::parse($batch->tanggal_tanam)->format('Y-m-d');
            } else {
                $filename .= date('Y-m-d');
            }
        } else {
            $filename .= date('Y-m-d_His');
        }
        $filename .= '.xls';
        
        // Generate Excel XML format (Excel 2003 XML Spreadsheet)
        // This format can be opened by Excel without external libraries
        $excelContent = $this->generateExcelXMLContent($sensorData, $sensors);
        
        $headers = [
            'Content-Type' => 'application/vnd.ms-excel',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Content-Transfer-Encoding' => 'binary',
            'Cache-Control' => 'must-revalidate',
            'Pragma' => 'public',
        ];
        
        return response($excelContent, 200, $headers);
    }
    
    private function generateExcelXMLContent($sensorData, $sensors)
    {
        // Map sensor names
        $sensorLabels = [
            'ph' => 'pH',
            'tds' => 'TDS (ppm)',
            'suhu' => 'Suhu (°C)',
            'level_air' => 'Level Air (%)',
            'cahaya' => 'Cahaya (lumens)',
        ];
        
        // Start Excel XML
        $xml = '<?xml version="1.0"?>' . "\n";
        $xml .= '<?mso-application progid="Excel.Sheet"?>' . "\n";
        $xml .= '<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet"' . "\n";
        $xml .= ' xmlns:o="urn:schemas-microsoft-com:office:office"' . "\n";
        $xml .= ' xmlns:x="urn:schemas-microsoft-com:office:excel"' . "\n";
        $xml .= ' xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet"' . "\n";
        $xml .= ' xmlns:html="http://www.w3.org/TR/REC-html40">' . "\n";
        $xml .= '<Worksheet ss:Name="Sensor Data">' . "\n";
        $xml .= '<Table>' . "\n";
        
        // Header row
        $xml .= '<Row>' . "\n";
        $xml .= '<Cell><Data ss:Type="String">Tanggal &amp; Waktu</Data></Cell>' . "\n";
        foreach ($sensors as $sensor) {
            if (isset($sensorLabels[$sensor])) {
                $xml .= '<Cell><Data ss:Type="String">' . htmlspecialchars($sensorLabels[$sensor]) . '</Data></Cell>' . "\n";
            }
        }
        $xml .= '</Row>' . "\n";
        
        // Data rows
        foreach ($sensorData as $data) {
            $xml .= '<Row>' . "\n";
            $xml .= '<Cell><Data ss:Type="String">' . htmlspecialchars($data->created_at->format('d/m/Y H:i:s')) . '</Data></Cell>' . "\n";
            
            foreach ($sensors as $sensor) {
                $value = '';
                $type = 'String';
                
                switch ($sensor) {
                    case 'ph':
                        $value = number_format($data->ph, 1);
                        $type = 'Number';
                        break;
                    case 'tds':
                        $value = number_format($data->tds, 0);
                        $type = 'Number';
                        break;
                    case 'suhu':
                        $value = number_format($data->suhu, 1);
                        $type = 'Number';
                        break;
                    case 'level_air':
                        $value = number_format($data->level_air, 0);
                        $type = 'Number';
                        break;
                    case 'cahaya':
                        $value = number_format($data->cahaya, 0);
                        $type = 'Number';
                        break;
                }
                
                $xml .= '<Cell><Data ss:Type="' . $type . '">' . htmlspecialchars($value) . '</Data></Cell>' . "\n";
            }
            
            $xml .= '</Row>' . "\n";
        }
        
        $xml .= '</Table>' . "\n";
        $xml .= '</Worksheet>' . "\n";
        $xml .= '</Workbook>';
        
        return $xml;
    }
    
    private function generateCSVContent($sensorData, $sensors)
    {
        // Map sensor names
        $sensorLabels = [
            'ph' => 'pH',
            'tds' => 'TDS (ppm)',
            'suhu' => 'Suhu (°C)',
            'level_air' => 'Level Air (%)',
            'cahaya' => 'Cahaya (lumens)',
        ];
        
        $output = fopen('php://temp', 'r+');
        
        // BOM for UTF-8
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        // Build header based on selected sensors
        $header = ['Tanggal & Waktu'];
        foreach ($sensors as $sensor) {
            if (isset($sensorLabels[$sensor])) {
                $header[] = $sensorLabels[$sensor];
            }
        }
        fputcsv($output, $header);
        
        // Data
        foreach ($sensorData as $data) {
            $row = [$data->created_at->format('d/m/Y H:i:s')];
            
            foreach ($sensors as $sensor) {
                switch ($sensor) {
                    case 'ph':
                        $row[] = number_format($data->ph, 1);
                        break;
                    case 'tds':
                        $row[] = number_format($data->tds, 0);
                        break;
                    case 'suhu':
                        $row[] = number_format($data->suhu, 1);
                        break;
                    case 'level_air':
                        $row[] = number_format($data->level_air, 0);
                        break;
                    case 'cahaya':
                        $row[] = number_format($data->cahaya, 0);
                        break;
                }
            }
            
            fputcsv($output, $row);
        }
        
        rewind($output);
        $content = stream_get_contents($output);
        fclose($output);
        
        return $content;
    }

    private function exportPDF($sensorData, $batch, $sensors)
    {
        // Generate filename: Meja_X_Tanaman_TanggalBatch.pdf
        $filename = 'sensor_history_';
        if ($batch) {
            $filename .= 'Meja_' . $batch->tool_number . '_';
            $filename .= str_replace(' ', '_', $batch->jenis_tanaman) . '_';
            if ($batch->tanggal_tanam) {
                $filename .= Carbon::parse($batch->tanggal_tanam)->format('Y-m-d');
            } else {
                $filename .= date('Y-m-d');
            }
        } else {
            $filename .= date('Y-m-d_His');
        }
        $filename .= '.pdf';
        
        // Generate HTML content
        $html = view('sensor-history.export-pdf', [
            'sensorData' => $sensorData,
            'batch' => $batch,
            'sensors' => $sensors,
            'filename' => $filename
        ])->render();
        
        // Return as download (force download HTML as PDF file)
        // Note: For actual PDF generation, use DomPDF or similar library
        return response($html, 200)
            ->header('Content-Type', 'application/octet-stream')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->header('Content-Transfer-Encoding', 'binary')
            ->header('Cache-Control', 'must-revalidate')
            ->header('Pragma', 'public');
    }

    /**
     * Prepare chart data with day format for x-axis
     * Logika: per 3 hari -> per 6 hari -> per hari (jika masih ramai)
     */
    private function prepareChartData($sensorData, $batch)
    {
        if ($sensorData->isEmpty() || !$batch) {
            return [
                'labels' => [],
                'ph' => [],
                'tds' => [],
                'suhu' => [],
                'level_air' => [],
                'cahaya' => []
            ];
        }

        // Get tanggal tanam sebagai referensi
        $tanggalTanam = Carbon::parse($batch->tanggal_tanam)->startOfDay();
        
        // Sort data from oldest to newest untuk grafik (chronological order)
        $sortedData = $sensorData->sortBy('created_at');
        
        // Hitung total hari dari data
        $firstDataDate = Carbon::parse($sortedData->first()->created_at)->startOfDay();
        $lastDataDate = Carbon::parse($sortedData->last()->created_at)->startOfDay();
        $totalDays = $firstDataDate->diffInDays($lastDataDate);
        
        // Tentukan interval hari: per hari -> per 3 hari -> per 6 hari (jika masih ramai)
        $intervalDays = 1; // Default per hari
        
        // Hitung estimasi jumlah label berdasarkan unique hari
        $uniqueDays = [];
        foreach ($sortedData as $data) {
            $dataDate = Carbon::parse($data->created_at)->startOfDay();
            $hari = $tanggalTanam->diffInDays($dataDate);
            $uniqueDays[$hari] = true;
        }
        $totalUniqueDays = count($uniqueDays);
        
        $estimatedLabelsPer3Days = $totalUniqueDays > 0 ? ceil($totalUniqueDays / 3) + 1 : 1;
        $estimatedLabelsPer6Days = $totalUniqueDays > 0 ? ceil($totalUniqueDays / 6) + 1 : 1;
        
        // LOGIKA KETAT: maksimal 4-5 label saja
        if ($totalUniqueDays > 5) {
            // Jika per hari masih ramai (> 5 hari unik), coba per 3 hari
            $intervalDays = 3;
            
            // Jika per 3 hari masih ramai (> 5 label), coba per 6 hari
            if ($estimatedLabelsPer3Days > 5) {
                $intervalDays = 6;
            }
        }
        
        $labels = [];
        $ph = [];
        $tds = [];
        $suhu = [];
        $level_air = [];
        $cahaya = [];
        // Data tambahan untuk tooltip: timestamp dan hari
        $timestamps = [];
        $hariNumbers = [];
        
        $lastShownDay = null;
        $lastShownIndex = -1;

        foreach ($sortedData as $index => $data) {
            // Hitung hari ke berapa dari tanggal tanam
            $dataDate = Carbon::parse($data->created_at)->startOfDay();
            $hari = $tanggalTanam->diffInDays($dataDate);
            $hariNumber = $hari + 1; // +1 karena hari pertama adalah hari ke-1
            
            // Simpan timestamp dan hari untuk tooltip (format ISO untuk JavaScript)
            $timestamps[] = Carbon::parse($data->created_at)->toIso8601String();
            $hariNumbers[] = $hariNumber;
            
            // Tentukan apakah label ini harus ditampilkan
            $shouldShow = false;
            
            if ($intervalDays == 1) {
                // Per hari: tampilkan setiap hari baru
                if ($hariNumber !== $lastShownDay) {
                    $shouldShow = true;
                    $lastShownDay = $hariNumber;
                }
            } elseif ($intervalDays == 3) {
                // Per 3 hari: tampilkan Hari 1, 4, 7, 10, dst (hari ke-1, 4, 7, 10, 13, dst)
                if ($hariNumber == 1 || (($hariNumber - 1) % 3 == 0 && $hariNumber > 1)) {
                    if (!$lastShownDay || ($hariNumber - $lastShownDay) >= 3) {
                        $shouldShow = true;
                        $lastShownDay = $hariNumber;
                    }
                }
            } elseif ($intervalDays == 6) {
                // Per 6 hari: tampilkan Hari 1, 7, 13, 19, dst (hari ke-1, 7, 13, 19, 25, dst)
                if ($hariNumber == 1 || (($hariNumber - 1) % 6 == 0 && $hariNumber > 1)) {
                    if (!$lastShownDay || ($hariNumber - $lastShownDay) >= 6) {
                        $shouldShow = true;
                        $lastShownDay = $hariNumber;
                    }
                }
            }
            
            // Selalu tampilkan label pertama
            if ($index === 0) {
                $shouldShow = true;
                $lastShownDay = $hariNumber;
                $lastShownIndex = $index;
            }
            
            // Tampilkan label terakhir jika jaraknya cukup
            if ($index === $sortedData->count() - 1 && $index !== $lastShownIndex) {
                if ($lastShownDay && ($hariNumber - $lastShownDay) >= ($intervalDays / 2)) {
                    $shouldShow = true;
                } elseif (!$lastShownDay) {
                    $shouldShow = true;
                }
            }
            
            // Simpan data
            $ph[] = round($data->ph, 1);
            $tds[] = round($data->tds, 0);
            $suhu[] = round($data->suhu, 1);
            $level_air[] = round($data->level_air, 0);
            $cahaya[] = round($data->cahaya, 0);
            
            // Simpan label (kosong jika tidak ditampilkan)
            if ($shouldShow) {
                $labels[] = 'Hari ' . $hariNumber;
                $lastShownIndex = $index;
            } else {
                $labels[] = '';
            }
        }

        return [
            'labels' => $labels,
            'ph' => $ph,
            'tds' => $tds,
            'suhu' => $suhu,
            'level_air' => $level_air,
            'cahaya' => $cahaya,
            'timestamps' => $timestamps, // Untuk tooltip: jam
            'hariNumbers' => $hariNumbers // Untuk tooltip: hari ke berapa
        ];
    }

}
