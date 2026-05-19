<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalAudisi extends Model
{
    protected $table = 'jadwal_audisis';
    protected $primaryKey = 'id_jadwal';
    protected $fillable = [
        'id_periode',
        'tanggal_audisi',
        'waktu_mulai', 
        'waktu_selesai',
        'slot_maksimal',
        'slot_terisi',
        'lokasi',
        'id_user',    
    ];

    public function periode() {
        return $this->belongsTo(Periode::class, 'id_periode');
    }
    

    public function trainees() {
        return $this->hasMany(Trainee::class, 'id_jadwal');
    }

    public function user() {
        return $this->belongsTo(User::class, 'id_user');
    }

    
}
