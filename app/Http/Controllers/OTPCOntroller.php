<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class OTPCOntroller extends Controller
{
    //
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('view.2fa');
    }
}
