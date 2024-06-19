<?php

namespace App\Models;

use App\Models\Family;
use Illuminate\Database\Eloquent\Model;

class FamilyMember extends Model
{
    protected $fillable = ['name', 'position', 'family_id', 'resident_id'];

    public function resident()
    {
        return $this->belongsTo(Resident::class);
    }

    public function family()
    {
        return $this->belongsTo(Family::class);
    }
}
