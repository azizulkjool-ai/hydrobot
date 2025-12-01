<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Services\FirebaseService;
use Carbon\Carbon;

class FirebaseSeeder extends Seeder
{
    public function run(): void
    {
        // Inisialisasi service
        $firebase = new FirebaseService();

        $this->command->info('Sedang mengirim data fiktif ke Firebase...');

        // Loop untuk 8 alat hidroponik
        for ($i = 1; $i <= 8; $i++) {
            
            // Bikin data yang agak beda-beda dikit tiap alat biar realistis
            $ph = 5.5 + (rand(0, 20) / 10); // pH 5.5 - 7.5
            $tds = rand(800, 1200);
            $suhu = 24 + (rand(0, 50) / 10); // Suhu 24.0 - 29.0
            
            $data = [
                'nomor_alat' => $i,
                'nama_tanaman' => ($i % 2 == 0) ? 'Pakcoy' : 'Selada', // Contoh selang-seling
                'ph' => $ph,
                'tds' => $tds,
                'suhu_air' => $suhu,
                'kelembapan' => rand(60, 80),
                'status_pompa' => 'ON',
                'terakhir_update' => Carbon::now()->toDateTimeString()
            ];

            // Kirim ke Firebase
            $firebase->updateDataAlat($i, $data);
            
            $this->command->info("Alat #$i berhasil diupdate.");
        }

        $this->command->info('Selesai! Cek dashboard atau Firebase Console.');
    }
}