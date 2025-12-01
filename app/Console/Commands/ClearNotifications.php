<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use App\Models\User;

class ClearNotifications extends Command
{
    /**
     * Nama dan signature dari console command.
     *
     * @var string
     */
    protected $signature = 'notifications:clear';

    /**
     * Deskripsi dari console command.
     *
     * @var string
     */
    protected $description = 'Hapus semua data notifikasi dari cache';

    /**
     * Method utama yang akan dieksekusi saat command dijalankan.
     */
    public function handle()
    {
        $this->info('Menghapus semua notifikasi dari cache...');

        $deletedCount = 0;

        // Ambil semua user
        $users = User::all();

        foreach ($users as $user) {
            $userId = $user->id;

            // Hapus system alerts
            $systemAlertsKey = "system_alerts_{$userId}";
            if (Cache::has($systemAlertsKey)) {
                Cache::forget($systemAlertsKey);
                $deletedCount++;
            }

            // Hapus actuator alerts
            $actuatorAlertsKey = "actuator_alerts_{$userId}";
            if (Cache::has($actuatorAlertsKey)) {
                Cache::forget($actuatorAlertsKey);
                $deletedCount++;
            }

            // Hapus trigger notification status untuk semua kombinasi tool_number dan parameter
            $parameters = ['ph', 'tds', 'suhu', 'level_air', 'cahaya'];
            for ($toolNumber = 1; $toolNumber <= 8; $toolNumber++) {
                foreach ($parameters as $paramKey) {
                    $triggerNotifKey = "trigger_notif_{$userId}_{$toolNumber}_{$paramKey}";
                    if (Cache::has($triggerNotifKey)) {
                        Cache::forget($triggerNotifKey);
                        $deletedCount++;
                    }
                    
                    // Hapus trigger type cache
                    $triggerTypeKey = "trigger_type_{$userId}_{$toolNumber}_{$paramKey}";
                    if (Cache::has($triggerTypeKey)) {
                        Cache::forget($triggerTypeKey);
                        $deletedCount++;
                    }
                }
            }

            // Hapus alert tracking
            for ($toolNumber = 1; $toolNumber <= 8; $toolNumber++) {
                $alertTrackingKey = "alert_tracking_{$userId}_{$toolNumber}";
                if (Cache::has($alertTrackingKey)) {
                    Cache::forget($alertTrackingKey);
                    $deletedCount++;
                }
            }

            // Hapus realtime alerts check
            $realtimeCheckKey = "realtime_alerts_check_{$userId}";
            if (Cache::has($realtimeCheckKey)) {
                Cache::forget($realtimeCheckKey);
                $deletedCount++;
            }
        }

        $this->info("Berhasil menghapus {$deletedCount} cache notifikasi.");
        return 0;
    }
}

