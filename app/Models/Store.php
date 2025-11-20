<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Store extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'address',
        'user_id',
        'contact',
        'image',
    ];

    // Relasi ke user
    public function user() {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi ke product
    public function products() {
        return $this->hasMany(Product::class, 'store_id');
    }
}
