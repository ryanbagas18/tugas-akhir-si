<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class Progress extends Model
{
    use HasFactory;
    protected $table = 'progress';
    protected $primaryKey = 'id_progress';

    protected $fillable = [
        'id_target',
        'id_user',
        'birama_start_realisasi',
        'birama_end_realisasi',
        'tingkat_penguasaan',
        'progress_persentase',
        'catatan_pelatih',
    ];

    public function target()
    {
        return $this->belongsTo(Target::class, 'id_target');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function materi()
    {
        return $this->hasOneThrough(
            Materi::class,
            Target::class,
            'id_target',
            'id_materi',
            'id_target',
            'id_materi'
        );
    }

    public function latihan()
    {
        return $this->hasOneThrough(
            Latihan::class,
            Target::class,
            'id_target',
            'id_sesi',
            'id_target',
            'id_sesi'
        );
    }
}
