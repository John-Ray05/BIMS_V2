<?php

namespace App\Models;

use App\Models\Permit;
use App\Models\Document;
use App\Models\Resident;
use App\Models\Clearance;
use App\Models\Certificate;
use App\Models\Cedula;
use App\Reports\DocumentBuilderFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Request extends Model
{
    use HasFactory;

    protected $guarded = [];
    protected $fillable = [
        'request_status',
        'requested_by',
        'purpose',
        'date_requested',
        'is_approved',
        'date_approved',
        'approved_by',
        'document_type',
        'document_id',
    ];

    public function getId()
    {
        return $this->id;
    }

    public function isApproved()
    {
        return ($this->is_approved == true || $this->request_status == 'approved');
    }

    public function resident()
    {
        return $this->belongsTo(Resident::class, 'resident_id');
    }

    public function document()
    {
        return $this->belongsTo(Document::class);
    }

    public function clearances()
    {
        return $this->hasMany(Clearance::class);
    }

    public function permits()
    {
        return $this->hasMany(Permit::class);
    }

    public function certificates()
    {
        return $this->hasMany(Certificate::class);
    }

    public function cedulas()
    {
        return $this->hasMany(Cedula::class);
    }

    public function isTypeClearance()
    {
        return (DocumentBuilderFactory::TYPE_CLEARANCE == $this->document_type);
    }

    public function isTypeCertificate()
    {
        return (DocumentBuilderFactory::TYPE_CERTIFICATE == $this->document_type);
    }

    public function isTypePermit()
    {
        return (DocumentBuilderFactory::TYPE_PERMIT == $this->document_type);
    }

    public function isTypeCedula()
    {
        return (DocumentBuilderFactory::TYPE_CEDULA == $this->document_type);
    }

    public function getDocument()
    {
        $document = null;
        if ($this->isTypeClearance()) {
            $document = Clearance::where('request_id', $this->getId())->first();
        }
        if ($this->isTypeCertificate()) {
            $document = Certificate::where('request_id', $this->getId())->first();
        }
        if ($this->isTypePermit()) {
            $document = Permit::where('request_id', $this->getId())->first();
        }
        if ($this->isTypeCedula()) {
            $document = Cedula::where('request_id', $this->getId())->first();
        }
        return $document;
    }

    //Request methods
    public static function getAllRequests()
    {
        return self::all();
    }
}
