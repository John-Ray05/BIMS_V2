<?php

namespace App\Http\Controllers;

use App\Models\Clearance;
use App\Models\Resident;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class ClearanceController extends Controller
{
    public function list()
    {
        $clearances = Clearance::where('is_active', true)
            ->orderBy('requested_at', 'desc')
            ->simplePaginate(config('database.pagination_size'));

        return view('clearance.list', compact('clearances'));
    }

    public function view($id)
    {
        try {
            $clearance = Clearance::findOrFail($id);
            $resident = Resident::findOrFail($clearance->resident_id);

            return view('clearance.view', compact('id', 'clearance', 'resident'));
        } catch (Exception $e) {
            session()->flash('error', 'Unable to find record');
            return redirect()->route('clearance.list');
        }
    }

    public function update(Request $request, $id): RedirectResponse
    {
        try {        
            $clearance = Clearance::findOrFail($id);
            $resident = Resident::findOrFail($clearance->resident_id);
            $clearance->fill($request->all());
            $clearance->requestor_name = $resident->getFullName();
            if ($clearance->isDirty()) {
                $clearance->save();
            }

            $resident->first_name = $request->input('first_name');
            $resident->middle_name = $request->input('middle_name');
            $resident->last_name = $request->input('last_name');
            $resident->birthdate = $request->input('birthdate');
            $resident->civil_status = $request->input('civil_status');
            $resident->sex = $request->input('sex');
            if ($resident->isDirty()) {
                $resident->save();    
            }

            session()->flash('success', 'Successfully updated record');
            return redirect()->route('clearance.view', $clearance->id);
        } catch (Exception $e) {
            session()->flash('error', 'Unable to update the record');
            return redirect()->route('clearance.list');
        }
    }
}
