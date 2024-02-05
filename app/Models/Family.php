<?php

namespace App\Models;

use App\Models\Household;
use App\Models\FamilyMember;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Family extends Model
{
    use HasFactory;

    protected $fillable = [
        'surname',
    ];

    public function household()
    {
        return $this->belongsTo(Household::class);
    }

    public function familyMembers()
    {
        return $this->hasMany(FamilyMember::class);
    }
}
