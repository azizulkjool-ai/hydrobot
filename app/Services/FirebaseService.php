<?php

namespace App\Services;

use Google\Cloud\Firestore\FirestoreClient;

class FirebaseService
{
    protected $db;

    public function __construct()
    {
        // Kita arahkan ke file JSON yang sudah kamu taruh di storage/app
        $keyPath = storage_path('app/firebase_credentials.json'); // Pastikan nama filenya ini

        if (!file_exists($keyPath)) {
            throw new \Exception("File kredensial Firebase tidak ditemukan di: " . $keyPath);
        }

        $this->db = new FirestoreClient([
            'keyFilePath' => $keyPath,
            // Ganti ini dengan project_id dari file JSON kamu!
            'projectId'   => 'hydrobot-4f4cd', 
            'transport' => 'rest', // <-- pakai REST, hindari gRPC
        ]);
    }

    /**
     * Mengambil referensi ke koleksi 'monitoring_alat'
     */
    public function getAlatCollection()
    {
        return $this->db->collection('monitoring_alat');
    }

    /**
     * Update data sensor untuk alat tertentu
     */
    public function updateDataAlat($nomorAlat, $data)
    {
        // Kita simpan data di dokumen bernama 'alat_1', 'alat_2', dst.
        $docRef = $this->db->collection('monitoring_alat')->document('alat_' . $nomorAlat);
        $docRef->set($data, ['merge' => true]);
    }
}