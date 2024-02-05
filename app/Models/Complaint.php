<?php

namespace App\Models;

use App\Models\Resident;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Complaint extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'complainant',
        'complainant_address',
        'assailant',
        'assailant_address',
        'type_of_complaint',
        'incident_location',
        'report_description',
        'action_taken',
        'complaint_photo'
    ];
}
