<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Presensi extends Model
{
    protected $table = 'presensis';
    use HasFactory;
    protected $primaryKey = 'id_kehadiran';
    protected $fillable = [
        'id_trainee','id_sesi', 'status_kehadiran', 'alasan_ketidakhadiran', 'id_user'
    ];

    public function trainee()
    {
        return $this->belongsTo(Trainee::class, 'id_trainee');
    }

    public function latihan()
    {
        return $this->belongsTo(Latihan::class, 'id_sesi');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }
}