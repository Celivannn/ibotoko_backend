<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vote extends Model
{
    use HasFactory;

    protected $fillable = [
        'resident_id',
        'candidate_id',
        'position_id',
        'election_id',
        'created_at', // optional: allow manual setting if needed
        'updated_at', // optional: if you added the column
    ];

    /**
     * Tell Eloquent that timestamps exist.
     * Set to true if your table has both created_at and updated_at.
     * Set to false if you only have created_at.
     */
    public $timestamps = true; // use true if you added updated_at

    public function resident()
    {
        return $this->belongsTo(Resident::class);
    }

    public function candidate()
    {
        return $this->belongsTo(Candidate::class);
    }

    public function position()
    {
        return $this->belongsTo(Position::class);
    }

    public function election()
    {
        return $this->belongsTo(Election::class);
    }
}
