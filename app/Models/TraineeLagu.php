<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TraineeLagu extends Model
{
    use HasFactory;
    protected $table = 'trainee_lagus';

    protected $fillable = ['id_trainee', 'id_kategori_penilaian', 'judul_lagu'];

    public function trainee()
    {
        return $this->belongsTo(Trainee::class, 'id_trainee', 'id_trainee');
    }

    public function kategoriPenilaian()
    {
        return $this->belongsTo(
            KategoriPenilaian::class,
            'id_kategori_penilaian',
            'id_kategori_penilaian',
        );
    }
}
