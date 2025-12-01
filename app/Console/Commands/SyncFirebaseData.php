<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Kreait\Firebase\Contract\Database; // Library untuk berbicara dengan Firebase
use App\Models\SensorData; // Model untuk menyimpan data ke MySQL
use Illuminate\Support\Facades\Log; // Untuk mencatat log jika ada error

class SyncFirebaseData extends Command
{
    /**
     * Nama dan signature dari console command.
     * Ini adalah nama yang akan kamu ketik di terminal.
     * @var string
     */
    protected $signature = 'sync:firebase-data';

    /**
     * Deskripsi dari console command.
     * @var string
     */
    protected $description = 'Ambil data sensor dari Firebase Realtime DB dan simpan ke MySQL';

    /**
     * Variabel untuk menampung koneksi ke Firebase.
     */
    protected $database;

    /**
     * Constructor ini akan dijalankan saat command dibuat.
     * Laravel secara otomatis akan "menyuntikkan" (inject) koneksi database Firebase ke sini.
     */
    public function __construct(Database $database)
    {
        parent::__construct();
        $this->database = $database;
    }

    /**
     * Method utama yang akan dieksekusi saat command dijalankan.
     * Di sinilah semua logika "kurir" berada.
     */
    public function handle()
    {
        $this->info('Memulai sinkronisasi data dari Firebase...');

        // Tentukan "rak" mana di Firebase yang mau kita ambil datanya
        $reference = $this->database->getReference('/sensor_logs');

        // Ambil semua data dari "rak" tersebut
        $data = $reference->getValue();

        // Cek apakah ada data atau tidak
        if (!$data) {
            $this->info('Tidak ada data baru di Firebase. Sinkronisasi selesai.');
            return;
        }

        $newDataCount = 0;
        $keysToDelete = [];

        // Lakukan perulangan untuk setiap data yang ditemukan
        foreach ($data as $key => $log) {
            try {
                // Pastikan format data sesuai harapan
                if (isset($log['ph']) && isset($log['tds']) && isset($log['suhu_air'])) {
                    
                    // Simpan data ke tabel 'sensor_data' di MySQL
                    SensorData::create([
                        'ph' => $log['ph'],
                        'tds' => $log['tds'],
                        'suhu_air' => $log['suhu_air'],
                        'suhu_udara' => $log['suhu_udara'] ?? null, // Gunakan null jika tidak ada
                        'kelembapan' => $log['kelembapan'] ?? null,
                    ]);

                    // Catat key dari data yang berhasil disimpan untuk dihapus nanti
                    $keysToDelete[] = $key;
                    $newDataCount++;
                }
            } catch (\Exception $e) {
                // Jika terjadi error saat menyimpan, catat di log
                Log::error('Gagal menyimpan data dari Firebase: ' . $e->getMessage());
                $this->error('Terjadi error saat memproses data key: ' . $key);
            }
        }

        // Hapus semua data yang sudah berhasil disalin dari Firebase
        if (!empty($keysToDelete)) {
            foreach ($keysToDelete as $key) {
                $this->database->getReference('/sensor_logs/' . $key)->remove();
            }
        }

        $this->info("Sinkronisasi selesai. Berhasil menyimpan {$newDataCount} data baru.");
    }
}



