<?php

namespace App\Services;

use App\Models\BackupLog;
use Illuminate\Support\Facades\Storage;

class BackupService
{
    public function runBackupJob($userId)
    {
        // Simulasi proses backup (Nantinya diganti perintah Spatie)
        // Kita buat file dummy di storage/app/backups
        $fileName = 'backup-' . now()->format('Ymd-His') . '.zip';
        $fileSize = rand(10, 100); // Simulasi ukuran 10-100 MB

        
        // Simpan log ke database menggunakan method di Model
        return BackupLog::saveLog($userId, $fileName, $fileSize, 'Success');
    }

} 