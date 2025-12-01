<?php

namespace App\Helpers;

class PlantParameterHelper
{
    /**
     * Range parameter aman untuk berbagai tanaman hidroponik
     * Sumber: Berdasarkan penelitian dan praktik umum hidroponik
     */
    public static function getParameterRanges($plantType = null)
    {
        // Rentang ideal berdasarkan referensi web dan penelitian hidroponik
        // Sumber: Golden Farm 99, Mari Menanam, Hanna Instruments, Miilkia Grow
        $ranges = [
            'Selada' => [
                'ph' => ['min' => 5.5, 'max' => 6.5, 'optimal' => 6.0], // Standar untuk selada
                'tds' => ['min' => 300, 'max' => 850, 'optimal' => 575], // EC 0.6-1.7 mS/cm
                'suhu' => ['min' => 18, 'max' => 24, 'optimal' => 21],
                'level_air' => ['min' => 60, 'max' => 80, 'optimal' => 70],
                'cahaya' => ['min' => 2000, 'max' => 4000, 'optimal' => 3000], // lumens
            ],
            'Pakcoy' => [
                'ph' => ['min' => 6.5, 'max' => 7.0, 'optimal' => 6.75], // Pakchoy lebih tinggi (sumber: Golden Farm 99)
                'tds' => ['min' => 400, 'max' => 1050, 'optimal' => 725], // EC 0.8-2.1 mS/cm
                'suhu' => ['min' => 18, 'max' => 24, 'optimal' => 21],
                'level_air' => ['min' => 65, 'max' => 85, 'optimal' => 75], // Butuh lebih banyak air
                'cahaya' => ['min' => 2500, 'max' => 4500, 'optimal' => 3500], // Butuh lebih banyak cahaya
            ],
            'Kangkung' => [
                'ph' => ['min' => 5.5, 'max' => 6.5, 'optimal' => 6.0], // Standar
                'tds' => ['min' => 350, 'max' => 900, 'optimal' => 625], // EC 0.7-1.8 mS/cm
                'suhu' => ['min' => 20, 'max' => 28, 'optimal' => 24], // Suhu lebih tinggi
                'level_air' => ['min' => 70, 'max' => 90, 'optimal' => 80], // Butuh banyak air
                'cahaya' => ['min' => 3000, 'max' => 5000, 'optimal' => 4000], // Butuh banyak cahaya
            ],
            'Bayam' => [
                'ph' => ['min' => 6.0, 'max' => 7.0, 'optimal' => 6.5], // Bayam lebih tinggi (sumber: Miilkia Grow)
                'tds' => ['min' => 450, 'max' => 1150, 'optimal' => 800], // EC 0.9-1.8 mS/cm (lebih tinggi)
                'suhu' => ['min' => 18, 'max' => 24, 'optimal' => 21],
                'level_air' => ['min' => 60, 'max' => 80, 'optimal' => 70],
                'cahaya' => ['min' => 2500, 'max' => 4500, 'optimal' => 3500], // Butuh lebih banyak cahaya
            ],
            'Mint' => [
                'ph' => ['min' => 5.5, 'max' => 6.5, 'optimal' => 6.0], // Standar
                'tds' => ['min' => 500, 'max' => 1000, 'optimal' => 750], // EC 1.0-2.0 mS/cm (sedang)
                'suhu' => ['min' => 18, 'max' => 22, 'optimal' => 20], // Suhu lebih rendah
                'level_air' => ['min' => 60, 'max' => 80, 'optimal' => 70],
                'cahaya' => ['min' => 2000, 'max' => 4000, 'optimal' => 3000], // lumens
            ],
            'Sawi' => [
                'ph' => ['min' => 5.5, 'max' => 6.0, 'optimal' => 5.75], // Sawi lebih rendah (sumber: Golden Farm 99)
                'tds' => ['min' => 400, 'max' => 1050, 'optimal' => 725], // Sama seperti Pakcoy
                'suhu' => ['min' => 18, 'max' => 24, 'optimal' => 21],
                'level_air' => ['min' => 65, 'max' => 85, 'optimal' => 75],
                'cahaya' => ['min' => 2500, 'max' => 4500, 'optimal' => 3500],
            ],
        ];

        // Default range jika tanaman tidak ditemukan (berdasarkan referensi umum)
        $default = [
            'ph' => ['min' => 5.5, 'max' => 6.5, 'optimal' => 6.0],
            'tds' => ['min' => 400, 'max' => 1000, 'optimal' => 700],
            'suhu' => ['min' => 18, 'max' => 24, 'optimal' => 21],
            'level_air' => ['min' => 60, 'max' => 80, 'optimal' => 70],
            'cahaya' => ['min' => 2000, 'max' => 4000, 'optimal' => 3000], // lumens
        ];

        if ($plantType && isset($ranges[$plantType])) {
            return $ranges[$plantType];
        }

        return $default;
    }

    /**
     * Hitung persentase posisi nilai dalam range
     */
    public static function calculatePosition($value, $min, $max, $optimal)
    {
        if ($value < $min) {
            return ['position' => 0, 'status' => 'danger', 'label' => 'Terlalu Rendah'];
        } elseif ($value > $max) {
            return ['position' => 100, 'status' => 'danger', 'label' => 'Terlalu Tinggi'];
        } else {
            $position = (($value - $min) / ($max - $min)) * 100;
            $status = abs($value - $optimal) <= (($max - $min) * 0.1) ? 'success' : 'warning';
            $label = $status === 'success' ? 'Optimal' : 'Normal';
            return ['position' => $position, 'status' => $status, 'label' => $label];
        }
    }
}

