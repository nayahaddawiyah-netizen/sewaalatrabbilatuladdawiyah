<?php

namespace App\Models;

// REVISI: Gunakan Authenticatable, bukan Model biasa
use Illuminate\Foundation\Auth\User as Authenticatable; 
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Hash;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'user';
    
    // Sesuaikan primary key jika memang 'iduser' di database kamu
    protected $primaryKey = 'iduser'; 

    protected $fillable = [
        'nama',
        'username',
        'password',
        'role'
    ];

    protected $hidden = [
        'password',
    ];

    // Password otomatis di-hash
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }
}