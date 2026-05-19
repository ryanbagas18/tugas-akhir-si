<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Trainee;
use App\Models\Kuis;
use App\Models\User;
use App\Models\HasilKuis;

class KuisAssignment extends Model
{
    use HasFactory;

    protected $table = 'kuis_assignments';
    protected $primaryKey = 'id_assignment';
    public $timestamps = true;

    protected $fillable = [
        'id_trainee',
        'tingkat_kesulitan',
        'judul_paket',
        'total_skor',
        'status',
        'id_user',
        'assigned_at',
        'completed_at',
    ];

    protected $casts = [
        'total_skor' => 'decimal:2',
        'assigned_at' => 'datetime',
        'completed_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function trainee()
    {
        return $this->belongsTo(Trainee::class, 'id_trainee', 'id_trainee');
    }

    public function assignedBy()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function hasilKuis()
    {
        return $this->hasMany(HasilKuis::class, 'id_assignment', 'id_assignment');
    }

    public function kuis()
    {
        return $this->belongsToMany(
            Kuis::class,
            'hasil_kuis',
            'id_assignment',
            'id_kuis',
            'id_assignment',
            'id_kuis'
        )->withPivot([
            'id_hasil',
            'jawaban_pengguna',
            'apakah_benar',
            'created_at',
            'updated_at'
        ]);
    }

    public function getIsCompletedAttribute()
    {
        return $this->status === 'completed';
    }

    public function getJumlahSoalAttribute()
    {
        return $this->hasilKuis->count();
    }

    public function getJumlahBenarAttribute()
    {
        return $this->hasilKuis->where('apakah_benar', 1)->count();
    }

    public function getPersentaseBenarAttribute()
    {
        $jumlahSoal = $this->jumlah_soal;
        return $jumlahSoal > 0 
            ? round(($this->jumlah_benar / $jumlahSoal) * 100, 2) 
            : 0;
    }
}
