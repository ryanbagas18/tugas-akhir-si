<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KategoriPenilaian extends Model
{
    use HasFactory;
    protected $table = 'kategori_penilaians';
    protected $primaryKey = 'id_kategori_penilaian';


    protected $keyType = 'int'; 
    public $incrementing = true;

    protected $fillable = [
        'nama_kategori',
        'butuh_judul_lagu'
    ];

    public function aspeks()
    {
        return $this->hasMany(
            Aspek::class,
            'id_kategori_penilaian', 
            'id_kategori_penilaian' 
        );
    }

    public function penilaians()
    {
        return $this->hasMany(Penilaian::class, 'id_kategori_penilaian');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function trainees()
    {
        return $this->hasMany(Trainee::class, 'id_kategori_penilaian');
    }


}