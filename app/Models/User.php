<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // admin / user
        'profile_photo_url', // foto profil
        'bio',              // bio/deskripsi
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Relasi ke requests milik user
    public function requests()
    {
        return $this->hasMany(\App\Models\Request::class, 'user_id');
    }
}
