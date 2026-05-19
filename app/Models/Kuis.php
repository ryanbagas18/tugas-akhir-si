<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Aspek;
use App\Models\HasilKuis;
use App\Models\KuisAssignment;
use App\Models\User;
use App\Models\KategoriPenilaian;
use App\Models\Trainee;

class Kuis extends Model
{
    use HasFactory;

    protected $table = 'kuis';
    protected $primaryKey = 'id_kuis';

    protected $fillable = [
        'judul_kuis', 'id_aspek', 'tingkat_kesulitan',
        'konten_kuis', 'tipe_lampiran', 'lampiran_path', 'opsi_jawaban',
        'jawaban_benar', 'penjelasan', 'id_user'
    ];

    protected $casts = [
        'opsi_jawaban' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function aspek()
    {
        return $this->belongsTo(Aspek::class, 'id_aspek', 'id_aspek');
    }

    // Many-to-many to Trainee via hasil_kuis pivot
    public function trainees()
    {
        return $this->belongsToMany(
                Trainee::class,
                'hasil_kuis',
                'id_kuis',         
                'id_trainee'       
            )
            ->withPivot(['id_assignment','jawaban_pengguna','apakah_benar','created_at','updated_at'])
            ->withTimestamps();
    }

    public function hasilKuis()
    {
        return $this->hasMany(HasilKuis::class, 'id_kuis', 'id_kuis');
    }

    public function kuisAssignments()
    {
        // Many-to-Many dengan KuisAssignment melalui HasilKuis
        return $this->belongsToMany(
            KuisAssignment::class,
            'hasil_kuis', 
            'id_kuis',        
            'id_assignment'    
        )
        ->withPivot(['id_hasil','jawaban_pengguna','apakah_benar','created_at','updated_at'])
        ->withTimestamps();
    }

    //kategori via aspek
    public function kategori()
    {
        return $this->hasOneThrough(
            KategoriPenilaian::class,
            Aspek::class,
            'id_aspek',              
            'id_kategori_penilaian', 
            'id_aspek',             
            'id_kategori_penilaian'  
        );
    }
}
