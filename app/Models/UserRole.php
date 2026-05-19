<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserRole extends Model
{
    use HasFactory;

    protected $table = 'user_roles';
    protected $primaryKey = 'id_role';
    public $timestamps = false;

    protected $fillable = [
        'peran',
        'keterangan'
    ];

    protected $casts = [
        'peran' => 'string'
    ];
    public function users()
    {
        return $this->hasMany(User::class, 'id_role');
    }

    public function isAdmin()
    {
        return $this->peran === 'admin';
    }

    public function isPelatih()
    {
        return $this->peran === 'pelatih';
    }

    public function isTrainee()
    {
        return $this->peran === 'trainee';
    }

    public function isDivisiKeanggotaan()
    {
        return $this->peran === 'divisi_keanggotaan';
    }

    public function isDivisiPelatihan()
    {
        return $this->peran === 'divisi_pelatihan';
    }
}