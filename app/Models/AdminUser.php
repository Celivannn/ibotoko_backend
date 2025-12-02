<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Str;  // Import the Str class for UUID generation

class AdminUser extends Authenticatable
{
    use HasApiTokens, HasFactory;

    // UUID primary key
    protected $keyType = 'string';       // primary key type is string (UUID)
    public $incrementing = false;        // not auto-incrementing

    public $timestamps = false;          // no created_at / updated_at (if this is the case)

    protected $fillable = [
        'id',                           // explicitly include 'id' if manually setting it
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Automatically generate UUID for the primary key
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($adminUser) {
            if (empty($adminUser->id)) {
                $adminUser->id = (string) Str::uuid();  // Generate and assign UUID
            }
        });
    }
}
