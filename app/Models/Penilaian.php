<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Penilaian extends Model
{

    use HasFactory;
    protected $table = 'penilaians';
    protected $primaryKey = 'id_penilaian';

    protected $fillable = [
        'id_trainee',
        'id_jadwal',
        'id_aspek',
        'nilai',
        'catatan',
        'id_user'
    ];

    public function trainee(): BelongsTo
    {
        return $this->belongsTo(Trainee::class, 'id_trainee', 'id_trainee');
    }

    public function jadwal(): BelongsTo
    {
        return $this->belongsTo(JadwalAudisi::class, 'id_jadwal', 'id_jadwal');
    }

    public function aspek(): BelongsTo
    {
        return $this->belongsTo(Aspek::class, 'id_aspek', 'id_aspek');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
}