<?php

namespace App\Models;

use App\Models\MedicalProfile;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MedicalCondition extends Model
{
    use HasFactory;

    protected $fillable = [
        'condition_name'
    ];

    public function medicalProfile()
    {
        return $this->hasMany(MedicalProfile::class);
    }
}
