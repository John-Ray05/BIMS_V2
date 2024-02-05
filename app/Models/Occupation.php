<?php

namespace App\Models;

use App\Models\Resident;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Occupation extends Model
{
    use HasFactory;

    protected $fillable = [
        'name'
    ];

    public function residents()
    {
        return $this->belongsToMany(Resident::class, 'residents_occupations');
    }
}
