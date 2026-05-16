<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BackupLog extends Model
{
   use HasFactory;

   protected $table = 'backup_logs';
   protected $fillable = [
        'user_id',
        'file_name',
        'file_size',
        'status',
   ];

   public function user()
    {
        return $this->belongsTo(User::class);
    }

   public static function saveLog($userID, $fileName, $fileSize, $status)
   {
    return self::create([
        'user_id' => $userID,
        'file_name' => $fileName,
        'file_size' => $fileSize,
        'status' => $status
    ]);
   }
}
