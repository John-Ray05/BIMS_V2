<?php

namespace App\Models;

use App\Models\Resident;
use App\Models\MedicalCondition;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MedicalProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'doctor',
        'hospital',
        'status',
        'year_diagnosed'
    ];

    public function medicalConditions()
    {
        return $this->belongsToMany(MedicalCondition::class);
    }

    public function residents()
    {
        return $this->belongsTo(Resident::class);
    }
}
