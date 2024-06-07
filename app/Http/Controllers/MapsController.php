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

    public function searching(Request $request) {

        // $address = str_replace("#", "", $lat);
        // $jsonParams = $request->query('p');
        
        // $address = json_decode($request->getContent(), true);
        // $addressArray = array_values($address);

        
        // return view('maps.searchmap', compact('address'));
        
        // return view('maps.searchmap', ['address' => array_values($address, $address)]);

        // if (is_array($address)) {
        //     // dd($address);
        //     return view('maps.searchmap', ['address' => $address] );
        // } else {
        //     abort(400, 'Invalid JSON input');
        // }
        // return view('maps.searchmap', compact('address') );
        $jsonParams = $request->query('p');

        if ($jsonParams) {
            $addresses = json_decode(urldecode($jsonParams), true);

            if (is_array($addresses)) {
                $filteredAddresses = array_filter($addresses, function($key) {
                    return is_int($key);
                }, ARRAY_FILTER_USE_KEY);

                $addresses = array_values($filteredAddresses);

                return view('maps.searchmap', compact('addresses'));
            } else {
                abort(400, 'Invalid JSON input');
            }
        } else {
            abort(400, 'No data provided');
        }

    }

    public function viewAllLocations($locations) {

        $address = str_replace("#", "", $locations);

        return view('maps.searchmap', compact('address'));
    }

    // public static function viewAllByOccupation($occupation_id){
    //     $residents = $Resident::all();
    //     foreach ($residents as $resident) {
    //         if ($resident->occupation == $occupation_id) {
    //             $address += [$resident->address];
    //         }
    //         getCoordinates($address);
    //     }
    // }



}
