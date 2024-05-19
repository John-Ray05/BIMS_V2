<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Resident;

class MapsController extends Controller
{
    public function index(Request $request) {

        $residents = Resident::where(function ($query) use ($request) {
            if ($request->has('s')) {
                $s = $request->input('s');
                $query->where('first_name', 'LIKE', '%' . $s . '%')
                    ->orWhere('middle_name', 'LIKE', '%' . $s . '%')
                    ->orWhere('last_name', 'LIKE', '%' . $s . '%');
            }
        })->get();

        return view('maps.index', compact('residents'));
    }

    public function searching($lat, $lng) {

        $address = str_replace("#", "", $lat);

        return view('maps.searchmap', compact('address', 'lng'));
    }
}
