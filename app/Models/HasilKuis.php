<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Kuis;
use App\Models\Trainee;
use App\Models\User;
use App\Models\KuisAssignment;

class HasilKuis extends Model
{
    use HasFactory;

    protected $table = 'hasil_kuis';
    protected $primaryKey = 'id_hasil';

    protected $fillable = [
        'id_assignment',
        'id_kuis',
        'jawaban_pengguna',
        'apakah_benar',
    ];

    protected $casts = [
        'apakah_benar' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function assignment()
    {
        return $this->belongsTo(KuisAssignment::class, 'id_assignment', 'id_assignment');
    }

    public function kuis()
    {
        return $this->belongsTo(Kuis::class, 'id_kuis', 'id_kuis');
    }

    //  Access ke trainee melalui assignment
    public function trainee()
    {
        return $this->hasOneThrough(
            Trainee::class,
            KuisAssignment::class,
            'id_assignment', 
            'id_trainee',   
            'id_assignment', 
            'id_trainee'     
        );
    }

    //Access ke user melalui assignment
    public function user()
    {
        return $this->hasOneThrough(
            User::class,
            KuisAssignment::class,
            'id_assignment', 
            'id_user',      
            'id_assignment', 
            'id_user'        
        );
    }
}
