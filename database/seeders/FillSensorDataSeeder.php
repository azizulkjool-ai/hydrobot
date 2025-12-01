<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SensorData;
use App\Models\User;
use Carbon\Carbon;

class FillSensorDataSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil user petani pertama (atau sesuaikan dengan user login kamu)
        $user = User::where('role', 'petani')->first();

        if (!$user) {
            $this->command->info('Tidak ada user petani.');
            return;
        }

        $data = [];
        $now = Carbon::now();

        // Buat 50 data mundur ke belakang (per jam)
        for ($i = 0; $i < 50; $i++) {
            $data[] = [
                'user_id' => $user->id,
                'ph' => rand(55, 75) / 10,
                'tds' => rand(800, 1200),
                'suhu' => rand(240, 320) / 10,
                'level_air' => rand(70, 100),
                'cahaya' => rand(50, 90),
                'created_at' => $now->copy()->subHours($i),
                'updated_at' => $now->copy()->subHours($i),
            ];
        }

        SensorData::insert($data);
        $this->command->info('Berhasil mengisi data sensor untuk User ID: ' . $user->id);
    }
}