<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penyewa extends Model
{
    use HasFactory;

    protected $table = 'penyewa'; // sesuaikan nama tabel kamu

    protected $fillable = [
        'nama',
        'username',
        'no_hp',
        'password',
    ];

    protected $hidden = [
        'password',
    ];
}