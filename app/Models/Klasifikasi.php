<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Trainee;
use App\Models\Latihan;

class Klasifikasi extends Model
{
    use HasFactory;
    protected $table = 'klasifikasis';
    protected $primaryKey = 'id_klasifikasi';
    protected $fillable = [
        'nama_klasifikasi', 
        'kode_klasifikasi', 
        'deskripsi', 
        'urutan_level', 
        'target_nilai_minimal',
        'id_user'
    ];

    protected $casts = [
        'target_nilai_minimal' => 'decimal:2',
    ];


    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function trainees()
    {
        return $this->hasMany(Trainee::class, 'id_klasifikasi');
    }

    public function latihans()
    {
        return $this->belongsToMany(
            Latihan::class,
            'latihan_klasifikasis',
            'id_klasifikasi',
            'id_sesi'
        )->withTimestamps();
    }

}

