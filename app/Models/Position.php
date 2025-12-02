<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Position extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'level'];

    /**
     * UUID Primary Key
     */
    protected $keyType = 'string';
    public $incrementing = false;

    protected $casts = [
        'id' => 'string',
    ];

    /**
     * Auto-generate UUID for id
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($position) {
            if (empty($position->id)) {
                $position->id = (string) Str::uuid();
            }
        });
    }

    /**
     * Relationships
     */
    public function candidates()
    {
        return $this->hasMany(Candidate::class, 'position_id', 'id');
    }

    public function votes()
    {
        return $this->hasMany(Vote::class, 'position_id', 'id');
    }
}
