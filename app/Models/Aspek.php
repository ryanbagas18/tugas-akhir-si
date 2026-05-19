<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\KategoriPenilaian;
use App\Models\Penilaian;
use App\Models\Progress;
use App\Models\User;

class Aspek extends Model
{
    use HasFactory;

    protected $table = 'aspeks';
    protected $primaryKey = 'id_aspek';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'id_kategori_penilaian',
        'nama_aspek',
        'bobot',
        'nilai_maksimal',
        'deskripsi',
        'id_user',
    ];

    protected $casts = [
        'bobot' => 'decimal:2',
    ];

    public function kategori()
    {
        return $this->belongsTo(
            KategoriPenilaian::class,
            'id_kategori_penilaian',
            'id_kategori_penilaian',
        )->withDefault([
            'nama_kategori' => 'Tanpa Kategori',
        ]);
    }

    public function penilaians()
    {
        return $this->hasMany(Penilaian::class, 'id_aspek');
    }

    public function progresses()
    {
        return $this->hasMany(Progress::class, 'id_aspek');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function kuis()
    {
        return $this->hasMany(Kuis::class, 'id_aspek', 'id_aspek');
    }
}
