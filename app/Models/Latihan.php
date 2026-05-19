<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Models\Progress;
use App\Models\Target;
use App\Models\Klasifikasi;
use App\Models\User;
use App\Models\Materi;
use App\Models\Periode;

class Latihan extends Model
{
    use HasFactory;
    protected $table = 'latihans';
    protected $primaryKey = 'id_sesi';
    public $incrementing = true;
    protected $fillable = [
        'nama_sesi', 'tanggal_sesi', 'waktu_mulai', 
        'waktu_selesai', 'lokasi', 'jenis_sesi', 'kehadiran_pelatih', 
        'id_periode', 'id_user'
    ];

    protected $dates = [
        'tanggal_sesi',
        'created_at',
        'updated_at'
    ];

    protected $casts = [
        'tanggal_sesi' => 'date',    
        'waktu_mulai' => 'datetime', 
        'waktu_selesai' => 'datetime',
        'kehadiran_pelatih' => 'boolean',
    ];

    public function presensi()
    {
        return $this->hasMany(Presensi::class, 'id_sesi', 'id_sesi');
    }

    public function targets()
    {
        return $this->hasMany(Target::class, 'id_sesi');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function periode()
    {
        return $this->belongsTo(Periode::class, 'id_periode', 'id_periode');
    }

    public function klasifikasis()
    {
        return $this->belongsToMany(Klasifikasi::class,'latihan_klasifikasis','id_sesi','id_klasifikasi'
        )->withTimestamps();
    }

    public function hasKlasifikasi($klasifikasiId)
    {
        return $this->klasifikasis()->where('id_klasifikasi', $klasifikasiId)->exists();
    }

    public function materis()
    {
        return $this->hasManyThrough(
            Materi::class,
            Target::class,
            'id_sesi',
            'id_materi',
            'id_sesi',
            'id_materi'
        );
    }

    public function progresses()
    {
        return $this->hasManyThrough(
            Progress::class,
            Target::class,
            'id_sesi',
            'id_target',
            'id_sesi',
            'id_target'
        );
    }
}
