<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\PlantBatch;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * HELPER 1: Hitung Statistik Kartu Atas (Angka Besar)
     */
    private function calculateStats()
    {
        $countPetani = User::where('role', 'petani')->count();
        $revenueRaw = $countPetani * 1500000;
        $revenue = 'Rp ' . number_format($revenueRaw / 1000000, 1) . ' Jt';
        
        return [
            'revenue' => $revenue,
            'count_petani' => $countPetani,
            'total_users' => User::count(),
            'new_users' => User::whereDate('created_at', today())->count(),
            'active_devices' => PlantBatch::where('status', 'aktif')->count(),
            'active_farmers' => PlantBatch::where('status', 'aktif')->distinct('user_id')->count()
        ];
    }

    /**
     * HELPER 2: Hitung Data Grafik (Real Database)
     * Mengembalikan array data untuk Sales & Aktivitas 6 bulan terakhir.
     */
    private function getRealChartData()
    {
        $labels = [];
        $salesData = [];
        $activeUsersData = [];
        $harvestsData = [];

        // Loop 6 bulan ke belakang
        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $year = $date->year;
            $month = $date->month;
            
            // Tambahkan Label (Contoh: "Nov")
            $labels[] = $date->translatedFormat('M');

            // 1. DATA SALES (User yang daftar jadi petani di bulan ini)
            $salesCount = User::where('role', 'petani')
                              ->whereYear('created_at', $year)
                              ->whereMonth('created_at', $month)
                              ->count();
            $salesData[] = $salesCount * 1500000;

            // 2. DATA AKTIVITAS - PETANI AKTIF
            // Menghitung jumlah batch tanaman yang DIMULAI bulan ini
            $farmersCount = PlantBatch::whereYear('created_at', $year)
                                      ->whereMonth('created_at', $month)
                                      ->distinct('user_id') // Hitung orangnya, bukan jumlah alatnya
                                      ->count();
            $activeUsersData[] = $farmersCount;

            // 3. DATA AKTIVITAS - TOTAL PANEN
            // Menghitung jumlah batch yang SELESAI bulan ini
            $harvestCount = PlantBatch::where('status', 'selesai')
                                      ->whereYear('updated_at', $year) // updated_at = waktu panen
                                      ->whereMonth('updated_at', $month)
                                      ->count();
            $harvestsData[] = $harvestCount;
        }

        return [
            'labels' => $labels,
            'sales' => $salesData,
            'activity_users' => $activeUsersData,
            'activity_harvests' => $harvestsData
        ];
    }

    /**
     * Halaman Utama
     */
    public function index()
    {
        $stats = $this->calculateStats();
        $usersList = User::latest()->paginate(10);
        
        // Ambil data grafik awal
        $chartData = $this->getRealChartData();

        // Format ulang untuk dikirim ke View (Blade)
        $salesChart = [
            'labels' => $chartData['labels'],
            'data' => $chartData['sales']
        ];

        $activityChart = [
            'labels' => $chartData['labels'],
            'active_users' => $chartData['activity_users'],
            'harvests' => $chartData['activity_harvests']
        ];

        return view('admin.dashboard', compact('stats', 'usersList', 'salesChart', 'activityChart'));
    }

    /**
     * API AJAX: Update Realtime (Angka + Grafik)
     */
    public function getStats()
    {
        $stats = $this->calculateStats();
        $charts = $this->getRealChartData();

        // Gabungkan stats angka dan data grafik dalam satu JSON response
        return response()->json([
            'stats' => $stats,
            'charts' => $charts
        ]);
    }

    /**
     * Export CSV (Tetap Sama)
     */
    public function exportSales()
    {
        // ... (Kode export sama seperti sebelumnya) ...
        $filename = "Laporan_Penjualan_" . date('Y-m-d_H-i') . ".csv";
        $salesData = User::where('role', 'petani')->latest()->get();
        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];
        $callback = function() use ($salesData) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['HYDROBOT SALES REPORT']);
            fputcsv($file, ['Generated At', date('d F Y H:i:s')]);
            fputcsv($file, []);
            fputcsv($file, ['ID Transaksi', 'Nama Pembeli', 'Email', 'Tanggal Pembelian', 'Item', 'Harga Satuan', 'Status']);
            $grandTotal = 0;
            foreach ($salesData as $user) {
                $harga = 1500000;
                $grandTotal += $harga;
                $trxId = 'INV-' . date('Y') . '-' . str_pad($user->id, 5, '0', STR_PAD_LEFT);
                fputcsv($file, [$trxId, $user->name, $user->email, $user->created_at->format('d M Y H:i'), 'Starter Kit HydroBot v1', 'Rp ' . number_format($harga, 0, ',', '.'), 'PAID']);
            }
            fputcsv($file, []);
            fputcsv($file, ['', '', '', '', '', 'TOTAL PENDAPATAN', 'Rp ' . number_format($grandTotal, 0, ',', '.')]);
            fclose($file);
        };
        return response()->stream($callback, 200, $headers);
    }
    /**
     * API AJAX: Notifikasi Lonceng Admin
     * Menggabungkan Sales Baru + Pesan Inbox Belum Dibaca
     */
    public function getNotifications()
    {
        // 1. Ambil Penjualan Baru (User Petani daftar dalam 24 jam terakhir)
        $newSales = User::where('role', 'petani')
                        ->where('created_at', '>=', now()->subHours(24))
                        ->latest()
                        ->get()
                        ->map(function($user) {
                            return [
                                'type' => 'sale',
                                'text' => 'Penjualan Baru: ' . $user->name,
                                'time' => $user->created_at->diffForHumans(),
                                'timestamp' => $user->created_at
                            ];
                        });

        // 2. Ambil Pesan Inbox Belum Dibaca (Dari Petani)
        // Pastikan model HelpMessage sudah di-import di atas: use App\Models\HelpMessage;
        $newMessages = \App\Models\HelpMessage::where('is_read', false)
                            ->where('is_admin_reply', false) // Hanya pesan dari petani
                            ->with('user')
                            ->latest()
                            ->get()
                            ->map(function($msg) {
                                return [
                                    'type' => 'message',
                                    'text' => 'Pesan dari: ' . ($msg->user->name ?? 'Unknown'),
                                    'time' => $msg->created_at->diffForHumans(),
                                    'timestamp' => $msg->created_at
                                ];
                            });

        // 3. Gabung & Urutkan dari yang paling baru
        $notifications = $newSales->merge($newMessages)->sortByDesc('timestamp');

        return view('admin.partials.notifications', compact('notifications'));
    }
}