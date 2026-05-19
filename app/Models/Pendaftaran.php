<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Anggota;
use App\Models\Periode;

class Pendaftaran extends Model
{
    use HasFactory;
    protected $table = 'pendaftarans';
    protected $primaryKey = 'id_form';
    
    protected $fillable = [
        'nrp', 'nama_lengkap', 'email', 'nomor_telepon', 
        'fakultas', 'pengalaman_musik', 
        'status', 'id_user'
    ];

    protected $casts = [
        'status' => 'string',
    ];

    
    const FAKULTAS = [
        'Teknik', 
        'Psikologi', 
        'Teknobiologi', 
        'Bisnis dan Ekonomika', 
        'Hukum', 
        'Farmasi', 
        'Industri Kreatif', 
        'Kedokteran'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }   

    public function anggota()
    {
        return $this->hasOne(Anggota::class, 'id_user', 'id_user');
    }   

    public function periode()
    {
        return $this->hasOne(Periode::class, 'id_periode');
    }    
}