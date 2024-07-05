<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Resident;
use App\Models\Cedula;
use Illuminate\Http\RedirectResponse;

class CedulaController extends Controller
{
    public function list()
    {
        $cedulas = Cedula::where('is_active', true)
            ->orderBy('requested_at', 'desc')
            ->simplePaginate(config('database.pagination_size'));

        return view('cedula.list', compact('cedulas'));
    }

    public function viewCedula($id)
    {
        try {    
            $cedula = Cedula::findOrFail($id);
            $resident = Resident::findOrFail($cedula->resident_id);
            return view('cedula.view', compact('id', 'cedula', 'resident'));
        } catch (Exception $e) {
            session()->flash('error', 'Unable to find record');
            return redirect()->route('cedula.list');
        }
    }

    public function update(Request $request, $id): RedirectResponse
    {
        try {
            $cedula = Cedula::findOrFail($id);
            $resident = Resident::findOrFail($cedula->resident_id);
            $cedula_data = $request->all();
            $cedula->fill($cedula_data);
            $cedula->requestor_name = $resident->getFullName();
            if ($cedula->isDirty()) {
                $cedula->save();
            }

            $resident->first_name = $request->input('first_name');
            $resident->middle_name = $request->input('middle_name');
            $resident->last_name = $request->input('last_name');
            $resident->civil_status = $request->input('civil_status');
            if ($resident->isDirty()) {
                $resident->save();
            }

            session()->flash('success', 'Successfully updated record');
            return redirect()->route('cedula.view', $cedula->id);
        } catch (Exception $e) {
            session()->flash('error', 'Unable to update the record');
            return redirect()->route('cedula.list');
        }
    }
}
