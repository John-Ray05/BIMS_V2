<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Resident;
use Carbon\Carbon;

class Certificate extends Model
{
    use HasFactory;

    const TYPE_BARANGAY = 'Barangay Certificate';

    protected $fillable = [
        'certificate_type',
        'purpose',
        'requestor_name',
        'resident_id',
        'requested_at',
        'request_id',
        'requested_by',
        'file_location',
        'is_approved',
        'approved_at',
        'approved_by',
        'years_of_residency'
    ];

    public function resident()
    {
        return $this->belongsTo(Resident::class, 'resident_id');
    }

    public function requestor()
    {
        return $this->belongsTo(User::class, 'id', 'requested_by');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'id', 'approved_by');
    }

    public function getId()
    {
        return $this->id;
    }

    public function getRequestorName()
    {
        return $this->requestor_name;
    }

    public function getPurpose()
    {
        return $this->purpose;
    }

    public function getDateRequested($format = 'F j, Y')
    {
        $date_requested = Carbon::parse($this->requested_at);
        return $date_requested->format($format);
    }

    public function getDateApproved($format = 'F j, Y')
    {
        $date_approved = Carbon::parse($this->approved_at);
        return $date_approved->format($format);
    }

    public function getCertificateType()
    {
        return $this->certificate_type;
    }

    public function isActive()
    {
        return $this->is_active;
    }

    public function isApproved()
    {
        return $this->is_approved;
    }

    public static function createCertificateRecord(
        $type,
        $purpose,
        $requestor_name,
        $resident_id,
        $requested_by
    )
    {
        $obj = static::create([
            'type' => $type,
            'purpose' => $purpose,
            'requestor_name' => $requestor_name,
            'resident_id' => $resident_id,
            'requested_by' => $requested_by,
            'requested_at' => date('Y-m-d H:i:s')
        ]);
    }
}
