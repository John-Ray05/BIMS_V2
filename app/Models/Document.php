<?php

namespace App\Models;

use App\Models\Request;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Document extends Model
{
    use HasFactory;

    protected $fillable = [
        'document_name',
        'preview'
    ];

    public function requests()
    {
        return $this->hasMany(Request::class);
    }
}
