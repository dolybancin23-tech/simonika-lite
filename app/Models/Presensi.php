<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Presensi extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'user_id', 
        'tanggal', 
        'jam_masuk', 
        'jam_keluar', 
        'lokasi', 
        'status', 
        'foto_bukti',
        'slug',
        ];

    protected static function booted() {
        static::saving(function($presensi){
            if (empty($presensi->slug)) {
                $teks = ($presensi->lokasi ?? 'presensi') . '-' . $presensi->tanggal . '-' . Str::random(4);
                $presensi->slug = Str::slug($teks);
            }
        });
    }    

     public function user()
    {
        return $this->belongsTo(User::class);
    }   
}

