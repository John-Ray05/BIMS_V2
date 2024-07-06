<?php

namespace App\Models;

use App\Models\Clearance;
use App\Models\Family;
use App\Models\FamilyMember;
use App\Models\Household;
use App\Models\MedicalProfile;
use App\Models\Occupation;
use App\Models\Permit;
use App\Models\Cedula;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\LogsActivity;

class Resident extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'first_name',
        'middle_name',
        'last_name',
        'extension_name',
        'nickname',
        'birthdate',
        'address',
        'birthplace',
        'sex',
        'is_voter',
        'religion',
        'civil_status',
        'contact_num',
        'educational_attainment',
        'health_status',
        'avatar',
        'is_labor_force',
        'is_unemployed',
        'is_out_of_school_youth',
        'is_out_of_school_children',
        'is_person_with_disability',
        'is_overseas_filipino_worker',
        'is_solo_parent',
        'is_indigenous_people',
        'sector_id',
        'residency_type',
        'archived_at',
        'household_id',
        'occupation_id',
        'family_id',
        
    ];

    protected $dates = ['deleted_at', 'archived_at'];

    public function archive()
    {
        $this->archived_at = now();
        return $this->save();
    }

    public function getId()
    {
        return $this->id;
    }

    public function permits()
    {
        return $this->hasMany(Permit::class);
    }

    public function cedulas()
    {
        return $this->hasMany(Cedulas::class);
    }

    public function clearances()
    {
        return $this->hasMany(Clearance::class);
    }

    public function complaints()
    {
        return $this->hasMany(Complaint::class);
    }

    public function familyMember()
    {
        return $this->hasMany(FamilyMember::class);
    }
    
    public function familyMembers()
    {
        return $this->hasMany(FamilyMember::class);
    }

    public function household()
    {
        return $this->belongsTo(Household::class);
    }

    public function medicalProfile()
    {
        return $this->hasMany(MedicalProfile::class);
    }

    public function family()
    {
        return $this->belongsTo(Family::class);
    }

    public function occupation()
    {
        return $this->belongsTo(Occupation::class);
    }

    public function sector()
    {
        return $this->belongsTo(Sector::class);
    }

    //Resident Methods
    public static function getAllResidents()
    {
        return self::all();
    }

    public function getSectorNumber()
    {
        return $this->sector_number;
    }

    public function getContactNumber()
    {
        return $this->contact_num;
    }

    public function getHealthStatus()
    {
        return $this->health_status;
    }
    
    public function getEducationalAttainment()
    {
        return $this->educational_attainment;
    }

    public function getFullName($format = '{first} {middle_initial} {last}')
    {
        $fullName = str_replace('{first}', $this->first_name, $format);
        $fullName = str_replace('{middle}', $this->middle_name, $fullName);
        $fullName = str_replace('{middle_initial}', substr($this->middle_name, 0, 1) . '.', $fullName);
        $fullName = str_replace('{last}', $this->last_name, $fullName);
        $fullName = str_replace('{extension}', $this->extension_name, $fullName);

        return $fullName;
    }

    public function getAge(): int
    {
        return Carbon::parse($this->attributes['birthdate'])->age;
    }

    public function getGender()
    {
        return $this->sex;
    }

    public function getResidencyType()
    {
        return $this->residency_type;
    }

    public function isVoter(): bool
    {
        return (bool) $this->attributes['is_voter'];
    }

    public function isLaborForce(): bool
    {
        return (bool) $this->attributes['is_labor_force'];
    }

    public function isUnemployed(): bool
    {
        return (bool) $this->attributes['is_unemployed'];
    }

    public function isOutOfSchoolYouth(): bool
    {
        return (bool) $this->attributes['is_out_of_school_youth'];
    }

    public function isOutOfSchoolChildren(): bool
    {
        return (bool) $this->attributes['is_out_of_school_children'];
    }

    public function isPersonWithDisability(): bool
    {
        return (bool) $this->attributes['is_person_with_disability'];
    }

    public function isOverseasFilipinoWorker(): bool
    {
        return (bool) $this->attributes['is_overseas_filipino_worker'];
    }

    public function isSoloParent(): bool
    {
        return (bool) $this->attributes['is_solo_parent'];
    }

    public function isIndigenousPeople(): bool
    {
        return (bool) $this->attributes['is_indigenous_people'];
    }

    public function getBirthdate($format = 'F j, Y')
    {
        $birthdate = Carbon::parse($this->birthdate);
        return $birthdate->format($format);
    }
    
    public function getEducationalAttainmentDisplayAttribute()
    {
        switch ($this->attributes['educational_attainment']) {
            case 'no_schooling':
                return "No Schooling";
            case 'secondary':
                return "Secondary Education";
            case 'high_school':
                return "High School Diploma/GED";
            case 'vocational':
                return "Vocational Training";
            case 'associate':
                return "Associate's Degree";
            case 'bachelor':
                return "Bachelor's degree";
            case 'master':
                return "Master's Degree";
            case 'doctorate':
                return "Doctorate/PhD";
            default:
                return $this->attributes['educational_attainment'];
        }
    }
}
