<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'level',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Member relasi lama (biarkan saja)
    public function member()
    {
        return $this->hasOne(Member::class, 'users_id');
    }

    // === Tambahkan relasi ke Store ===
    public function store()
    {
        return $this->hasOne(Store::class, 'user_id');
    }

    
}
