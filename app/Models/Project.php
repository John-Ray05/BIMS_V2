<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'time_start',
        'project_start_date',
        'image',
        'time_end',
        'project_end_date',
    ];

    //Project methods
    public static function getAllProjects()
    {
        return self::all();
    }

    public function getStartDate($format = 'F j, Y')
    {
        $project_start_date = Carbon::parse($this->project_start_date);
        return $project_start_date->format($format);
    }

    public function getEndDate($format = 'F j, Y')
    {
        $project_end_date = Carbon::parse($this->project_end_date);
        return $project_end_date->format($format);
    }

    public function getStartTime($format = 'h:i A')
{
    $time_start = Carbon::parse($this->time_start)->format('H:i A');
    $parsed_time = Carbon::createFromFormat('H:i A', $time_start);
    return $parsed_time->format($format);
}

public function getEndTime($format = 'h:i A')
{
    $time_end = Carbon::parse($this->time_end)->format('H:i A');
    $parsed_time = Carbon::createFromFormat('H:i A', $time_end);
    return $parsed_time->format($format);
}

}
