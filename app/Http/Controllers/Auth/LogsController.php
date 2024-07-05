<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Log;
use Illuminate\Http\Request;

class LogsController extends Controller
{
    public function logsList()
    {
        $logs = Log::with('user')->latest()->paginate(10);
        return view('logs.list', compact('logs'));

        
    }
    
}
