<?php

namespace App\Http\Controllers;

use App\Services\BackupService;
use App\Models\BackupLog;
use Illuminate\Http\Request;

class BackupController extends Controller
{
    protected $backupService;

    public function __construct(BackupService $backupService)
    {
        $this->backupService = $backupService;
    }

    // 1. INDEX: Statistik Dashboard
    public function index()
    {
        // Mengambil data terbaru dengan relasi user-nya
        $latestStatus = BackupLog::with('user')->latest()->first();
        
        // Karena file_size di DB ada teks "MB", kita ambil semua data lalu jumlahkan lewat PHP
        $totalStorage = BackupLog::all()->sum(function($log) {
            return (float) $log->file_size; // Mengambil angkanya saja
        });

        return response()->json([
            'last_backup' => $latestStatus ? $latestStatus->created_at->format('Y-m-d H:i:s') : 'Belum ada data',
            'status' => $latestStatus ? $latestStatus->status : '-',
            'total_capacity_recorded' => $totalStorage . ' MB',
            'last_performed_by' => $latestStatus ? $latestStatus->user->name : 'N/A'
        ]);
    }

    // 2. TRIGGER BACKUP: Hanya Admin
    public function triggerBackup()
    {
        if (auth()->user()->role !== 'admin') {
            return response()->json(['message' => 'Akses Ditolak! Hanya Admin yang boleh backup'], 403);
        }

        $result = $this->backupService->runBackupJob(auth()->id());
        
        if ($result) {
            return response()->json([
                'message' => 'Backup Berhasil Dicatat ke Database',
                'data' => $result
            ]);
        }
        return response()->json(['message' => 'Backup Gagal'], 500);
    }

    // 3. HISTORY: Menampilkan riwayat (Relasi Terbukti)
    public function history()
    {
        return response()->json(BackupLog::with('user')->orderBy('created_at', 'desc')->get());
    }

    // 4. DELETE: Hapus log saja
    public function destroy($id)
    {
        if (auth()->user()->role !== 'admin') {
            return response()->json(['message' => 'Tidak punya izin menghapus!'], 403);
        }

        $log = BackupLog::findOrFail($id);
        $log->delete();

        return response()->json(['message' => 'Data history backup berhasil dihapus']);
    }
}