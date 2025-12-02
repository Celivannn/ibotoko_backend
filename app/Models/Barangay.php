<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Barangay extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'city_id'];

    protected $keyType = 'string';
    public $incrementing = false;

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($barangay) {
            if (empty($barangay->id)) {
                $barangay->id = (string) Str::uuid();
            }
        });
    }

    // Force UUID route binding
    public function getRouteKeyName()
    {
        return 'id';
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function residents()
    {
        return $this->hasMany(Resident::class);
    }
}
