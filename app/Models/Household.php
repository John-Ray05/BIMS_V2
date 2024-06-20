<?php

namespace App\Models;

use App\Models\Family;
use App\Models\Resident;
use App\Models\FamilyMember;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Household extends Model
{
    use HasFactory;

    protected $fillable = [
        'household_surname',
        'household_address',
    ];

    protected $hidden = [];

    public function families()
    {
        return $this->hasMany(Family::class);
    }

    //Household methods
    public static function getAllHouseholds()
    {
        return self::all();
    }
    public function residents()
    {
        return $this->hasMany(Resident::class);
    }
}
