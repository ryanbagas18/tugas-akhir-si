<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Riwayat;
use App\Models\Progress;
use App\Models\Target;

class Anggota extends Model
{
    use HasFactory; 
    protected $table = 'anggotas';
    protected $primaryKey = 'id_anggota'; 
    
    protected $fillable = [
        'nrp', 'nama_lengkap', 'email', 'jenis_suara', 
        'nomor_telepon', 'fakultas', 'pengalaman_musik', 
        'tanggal_bergabung', 'status_keanggotaan'
    ];

    protected $casts = [
        'tanggal_bergabung' => 'date',
    ];


    public function riwayats()
    {
        return $this->hasMany(Riwayat::class, 'id_anggota');
    }

    public function user()
    {
        return $this->hasOne(User::class, 'id_anggota', 'id_anggota');
    }

    // Progress diakses melalui user
    public function progresses()
    {
        return $this->hasManyThrough(
            Progress::class, 
            User::class, 
            'id_anggota', 
            'id_user',  
            'id_anggota',       
            'id_user'   
        );
    }
}
