<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Permit;
use App\Models\Resident;
use Illuminate\Http\RedirectResponse;

class PermitController extends Controller
{
    public function list()
    {
        $permits = Permit::where('is_active', true)
            ->orderBy('requested_at', 'desc')
            ->simplePaginate(config('database.pagination_size'));

        return view('permit.list', compact('permits'));
    }

    public function view($id)
    {
        try {
            $permit = Permit::findOrFail($id);
            $resident = Resident::findOrFail($permit->resident_id);
            return view('permit.view', compact('id', 'permit', 'resident'));
        } catch (Exception $e) {
            session()->flash('error', 'Unable to find record');
            return redirect()->route('permit.list');
        }
    }

    public function update(Request $request, $id): RedirectResponse
    {
        try {
            $permit = Permit::findOrFail($id);
            $resident = Resident::findOrFail($permit->resident_id);
            $permit_data = $request->all();
            $permit->fill($permit_data);
            $permit->requestor_name = $resident->getFullName();
            if ($permit->isDirty()) {
                $permit->save();
            }

            $resident->first_name = $request->input('first_name');
            $resident->middle_name = $request->input('middle_name');
            $resident->last_name = $request->input('last_name');
            $resident->civil_status = $request->input('civil_status');
            if ($resident->isDirty()) {
                $resident->save();
            }

            session()->flash('success', 'Successfully updated record');
            return redirect()->route('permit.view', $permit->id);
        } catch (Exception $e) {
            session()->flash('error', 'Unable to update the record');
            return redirect()->route('permit.list');
        }
    }
}
