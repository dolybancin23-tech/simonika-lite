<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Kinerja extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 
        'tanggal', 
        'rencana_kegiatan', 
        'realisasi_kegiatan', 
        'skor_lurah',
        'status_evaluasi',
        'catatan_lurah'
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }
}
