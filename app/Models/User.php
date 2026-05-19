<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use App\Models\Pendaftaran;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'id_user';
    public $timestamps = true;

    protected $fillable = [
        'id_anggota',
        'username',
        'password',
        'status_akun',
        'id_role',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'password' => 'hashed',
    ];

    public function userRole()
    {
        return $this->belongsTo(UserRole::class, 'id_role');
    }

    public function anggota()
    {
        return $this->belongsTo(Anggota::class, 'id_anggota');
    }

    public function trainee()
    {
        return $this->hasOne(Trainee::class, 'id_user');
    }

    public function createdLatihans()
    {
        return $this->hasMany(Latihan::class, 'id_user');
    }

    public function targets()
    {
        return $this->hasMany(Target::class, 'id_user');
    }

    public function progresses()
    {
        return $this->hasMany(Progress::class, 'id_user');
    }

    public function penilaians()
    {
        return $this->hasMany(Penilaian::class, 'id_user');
    }

    public function isAdmin()
    {
        return $this->userRole && $this->userRole->peran === 'admin';
    }

    public function isPelatih()
    {
        return $this->userRole && $this->userRole->peran === 'pelatih';
    }

    public function isTrainee()
    {
        return $this->userRole && $this->userRole->peran === 'trainee';
    }

    public function isDivisiKeanggotaan()
    {
        return $this->userRole &&
            $this->userRole->peran === 'divisi_keanggotaan';
    }

    public function isDivisiPelatihan()
    {
        return $this->userRole && $this->userRole->peran === 'divisi_pelatihan';
    }

    public function pendaftaran()
    {
        return $this->hasOne(Pendaftaran::class, 'id_user', 'id_user');
    }

    public function getNameAttribute()
    {
        if ($this->anggota) {
            return $this->anggota->nama_lengkap;
        }

        if ($this->pendaftaran) {
            return $this->pendaftaran->nama_lengkap;
        }
        return $this->username;
    }

    public function getRoleAttribute()
    {
        return $this->userRole ? $this->userRole->peran : 'guest';
    }
}
