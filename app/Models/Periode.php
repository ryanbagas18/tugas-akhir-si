<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Periode extends Model
{
    use HasFactory;
    protected $primaryKey = 'id_periode';
    protected $fillable = [
        'nama_periode',
        'tahun_akademik',
        'tanggal_mulai',
        'tanggal_selesai',
        'status',
        'jenis_periode',
        'id_user',
    ];

    public function jadwalAudisis()
    {
        return $this->hasMany(JadwalAudisi::class, 'id_periode');
    }

    public function trainees()
    {
        return $this->hasMany(Trainee::class, 'id_periode');
    }

    public function traineesThroughJadwal()
    {
        return $this->hasManyThrough(
            Trainee::class,
            JadwalAudisi::class,
            'id_periode',
            'id_jadwal',
            'id_periode',
            'id_jadwal',
        );
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function latihans()
    {
        return $this->hasMany(Latihan::class, 'id_periode');
    }

    public function materis()
    {
        return $this->hasMany(Materi::class, 'id_periode');
    }

    public function aspeks()
    {
        return $this->hasMany(Aspek::class, 'id_periode');
    }

    public function penilaians()
    {
        return $this->hasMany(Penilaian::class, 'id_periode');
    }

    public function kuises()
    {
        return $this->hasMany(Kuis::class, 'id_periode');
    }

    public function hasilKuises()
    {
        return $this->hasMany(HasilKuis::class, 'id_periode');
    }

    public function anggotas()
    {
        return $this->hasMany(Anggota::class, 'id_periode');
    }

    public function pendaftarans()
    {
        return $this->hasMany(Pendaftaran::class, 'id_periode');
    }

    public function progresses()
    {
        return $this->hasMany(Progress::class, 'id_periode');
    }

    public function targets()
    {
        return $this->hasMany(Target::class, 'id_periode');
    }
}
