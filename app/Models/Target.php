<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Latihan;
use App\Models\Materi;
use App\Models\Progress;
use App\Models\User;

class Target extends Model
{
    use HasFactory;

    protected $table = 'targets';
    protected $primaryKey = 'id_target';
    protected $fillable = [
        'id_sesi',
        'id_materi',
        'kategori_target',
        'birama_start_target',
        'birama_end_target',
        'deskripsi_target',
        'urutan',
        'id_user',
    ];

    protected $casts = [
        'birama_start_target' => 'integer',
        'birama_end_target' => 'integer',
        'urutan' => 'integer',
    ];

    public $timestamps = false;

    public function latihan()
    {
        return $this->belongsTo(Latihan::class, 'id_sesi');
    }

    public function progresses()
    {
        return $this->hasMany(Progress::class, 'id_target');
    }

    public function materi()
    {
        return $this->belongsTo(Materi::class, 'id_materi');
    }

    public function latestProgress()
    {
        return $this->hasOne(Progress::class, 'id_target')->latest();
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }
}
