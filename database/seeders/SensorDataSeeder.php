<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SensorData;
use App\Models\User;
use Carbon\Carbon;

class SensorDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Cari SEMUA User dengan role 'petani'
        $paraPetani = User::where('role', 'petani')->get();

        if ($paraPetani->isEmpty()) {
            $this->command->error('Belum ada user Petani! Jalankan DatabaseSeeder dulu.');
            return;
        }

        $data = [];
        $now = Carbon::now();

        // 2. Loop untuk setiap Petani
        foreach ($paraPetani as $petani) {
            $this->command->info('Membuat data sensor untuk: ' . $petani->name);
            
            // Buat 100 Data Sensor Dummy untuk petani ini
            for ($i = 0; $i < 100; $i++) {
                $timestamp = $now->copy()->subMinutes($i * 15);

                $data[] = [
                    'user_id' => $petani->id, // <--- ID Petani spesifik
                    'ph' => rand(55, 75) / 10,
                    'tds' => rand(800, 1200),
                    'suhu_air' => rand(240, 290) / 10,
                    'suhu_udara' => rand(280, 320) / 10,
                    'kelembapan' => rand(60, 80),
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ];
            }
        }

        // Simpan semua sekaligus (Batch Insert) agar cepat
        // Kita pecah per 500 data biar database gak kaget kalau petaninya banyak
        foreach (array_chunk($data, 500) as $chunk) {
            SensorData::insert($chunk);
        }
        
        $this->command->info('Selesai! Semua petani sekarang punya data grafik.');
    }
}