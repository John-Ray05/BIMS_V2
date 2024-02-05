<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Resident;
use App\Models\Certificate;
use Illuminate\Http\RedirectResponse;

class CertificateController extends Controller
{
    public function list()
    {
        $certificates = Certificate::where('is_active', true)
            ->orderBy('requested_at', 'desc')
            ->simplePaginate(config('database.pagination_size'));

        return view('certificates.list', compact('certificates'));
    }

    public function viewCertificate($id)
    {
        try {    
            $certificate = Certificate::findOrFail($id);
            $resident = Resident::findOrFail($certificate->resident_id);
            return view('certificates.view', compact('id', 'certificate', 'resident'));
        } catch (Exception $e) {
            session()->flash('error', 'Unable to find record');
            return redirect()->route('certificates.list');
        }
    }

    public function update(Request $request, $id): RedirectResponse
    {
        try {          
            $certificate = Certificate::findOrFail($id);
            $resident = Resident::findOrFail($certificate->resident_id);
            $certificate->fill($request->all());
            $certificate->requestor_name = $resident->getFullName();
            if ($certificate->isDirty()) {
                $certificate->save();
            }

            $resident->first_name = $request->input('first_name');
            $resident->middle_name = $request->input('middle_name');
            $resident->last_name = $request->input('last_name');
            if ($resident->isDirty()) {
                $resident->save();
            }

            session()->flash('success', 'Successfully updated record');
            return redirect()->route('certificates.view', $certificate->id);
        } catch (Exception $e) {
            session()->flash('error', 'Unable to update the record');
            return redirect()->route('certificates.list');
        }
    }
}
