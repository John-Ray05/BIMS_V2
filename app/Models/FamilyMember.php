<?php

namespace App\Models;

use App\Models\Family;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FamilyMember extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'position',
        'family_id'
    ];

    public function family()
    {
        return $this->belongsTo(Family::class);
    }
}
