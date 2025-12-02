<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Candidate extends Model
{
    use HasFactory;

    protected $fillable = [
        'resident_id',
        'position_id',
        'city_id',
        'barangay_id',
        'election_id',
    ];

    // ADD THIS LINE - disable timestamps
    public $timestamps = false;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $casts = [
        'id' => 'string',
        'resident_id' => 'string',
        'position_id' => 'string',
        'city_id' => 'string',
        'barangay_id' => 'string',
        'election_id' => 'string',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($candidate) {
            if (empty($candidate->id)) {
                $candidate->id = (string) Str::uuid();
            }
        });
    }

    public function resident()
    {
        return $this->belongsTo(Resident::class, 'resident_id', 'id');
    }

    public function position()
    {
        return $this->belongsTo(Position::class, 'position_id', 'id');
    }

    public function city()
    {
        return $this->belongsTo(City::class, 'city_id', 'id');
    }

    public function barangay()
    {
        return $this->belongsTo(Barangay::class, 'barangay_id', 'id');
    }

    public function election()
    {
        return $this->belongsTo(Election::class, 'election_id', 'id');
    }

    public function votes()
    {
        return $this->hasMany(Vote::class, 'candidate_id', 'id');
    }

    // Add this accessor to expose the resident's name as candidate's name
    public function getNameAttribute()
    {
        return $this->resident ? $this->resident->name : null;
    }
}