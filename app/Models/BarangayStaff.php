<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BarangayStaff extends Model
{
    use HasFactory;

    protected $fillable = [
        'full_name',
        'position',
        'job_description',
        'date_hired'
    ];

    //BarangayStaff methods
    public static function getAllBarangayStaff()
    {
        return self::all();
    }
}
