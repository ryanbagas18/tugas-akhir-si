<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Pendaftaran;
use App\Models\User;
use App\Models\Periode;
use App\Models\Klasifikasi;
use App\Models\JadwalAudisi;
use App\Models\Penilaian;
use App\Models\Presensi;
use App\Models\Latihan;
use App\Models\Kuis;
use App\Models\KuisAssignment;
use App\Models\HasilKuis;
use App\Models\TraineeLagu;

class Trainee extends Model
{
    use HasFactory;

    protected $table = 'trainees';
    protected $primaryKey = 'id_trainee';

    protected $fillable = [
        'id_user',
        'id_periode',
        'id_klasifikasi',
        'id_jadwal',
        'jenis_suara',
        'range_suara',
        'nilai_akhir',
        'status',
        'rapor_diterbitkan',
        'persentase_kehadiran',
        'nilai_kuis',
    ];

    protected $casts = [
        'nilai_akhir' => 'decimal:2',
        'nilai_kuis' => 'decimal:2',
        'rapor_diterbitkan' => 'boolean',
        'persentase_kehadiran' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function pendaftaran()
    {
        return $this->hasOneThrough(
            Pendaftaran::class,
            User::class,
            'id_user',
            'id_user',
            'id_user',
            'id_user',
        );
    }

    public function kuis()
    {
        return $this->belongsToMany(
            Kuis::class,
            'hasil_kuis',
            'id_trainee',
            'id_kuis',
        )
            ->withPivot([
                'id_assignment',
                'jawaban_pengguna',
                'apakah_benar',
                'created_at',
                'updated_at',
            ])
            ->withTimestamps();
    }

    public function kuisAssignments()
    {
        return $this->hasMany(
            KuisAssignment::class,
            'id_trainee',
            'id_trainee',
        );
    }

    public function hasilKuis()
    {
        return $this->hasMany(HasilKuis::class, 'id_trainee', 'id_trainee');
    }

    public function lagus()
    {
        return $this->hasMany(TraineeLagu::class, 'id_trainee', 'id_trainee');
    }

    public function periode()
    {
        return $this->belongsTo(Periode::class, 'id_periode', 'id_periode');
    }

    public function klasifikasi()
    {
        return $this->belongsTo(
            Klasifikasi::class,
            'id_klasifikasi',
            'id_klasifikasi',
        );
    }

    public function jadwalAudisi()
    {
        return $this->belongsTo(JadwalAudisi::class, 'id_jadwal', 'id_jadwal');
    }

    public function penilaians()
    {
        return $this->hasMany(Penilaian::class, 'id_trainee', 'id_trainee');
    }

    public function presensis()
    {
        return $this->hasMany(Presensi::class, 'id_trainee', 'id_trainee');
    }

    public function getNameAttribute()
    {
        return $this->user->name ?? null;
    }

    public function getPersentaseKehadiranAttribute()
    {
        $totalSesi = Latihan::where('id_periode', $this->id_periode)->count();
        $hadirSesi = $this->presensis()
            ->whereIn('status_kehadiran', ['hadir', 'izin', 'sakit'])
            ->count();
        return $totalSesi > 0 ? round(($hadirSesi / $totalSesi) * 100, 2) : 0;
    }

    public function getIkutCampAttribute()
    {
        return $this->presensis()
            ->whereHas(
                'latihan',
                fn($q) => $q
                    ->where('id_periode', $this->id_periode)
                    ->where('jenis_sesi', 'camp'),
            )
            ->where('status_kehadiran', 'hadir')
            ->exists();
    }

    public function getIkutKonserAttribute()
    {
        return $this->presensis()
            ->whereHas(
                'latihan',
                fn($q) => $q
                    ->where('id_periode', $this->id_periode)
                    ->where('jenis_sesi', 'konser'),
            )
            ->where('status_kehadiran', 'hadir')
            ->exists();
    }

    public function getLulusOtomatisAttribute()
    {
        return $this->status === 'aktif' &&
            ($this->persentase_kehadiran ?? 0) >= 75 &&
            $this->ikut_camp &&
            $this->ikut_konser;
    }
}
