<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Materi extends Model
{
    use HasFactory;

    protected $table = 'materis';
    protected $primaryKey = 'id_materi';
    protected $fillable = [
        'judul_lagu', 'total_bars', 'total_halaman', 'file_notasi', 'id_user'
    ];

    public function targets()
    {
        return $this->hasMany(Target::class, 'id_materi');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }


}