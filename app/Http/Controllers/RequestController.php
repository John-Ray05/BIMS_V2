<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\Clearance;
use App\Models\Certificate;
use App\Models\Permit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Request as DocumentRequest;
use App\Models\Resident;

class RequestController extends Controller
{
    public function list()
    {
        $requests = DocumentRequest::all();

        return view('requests.list', compact('requests'));
    }

    public function editRequest($id)
    {
        try {    
            $request = DocumentRequest::findOrFail($id);
            $document = $request->getDocument();

            if (is_null($document)) {
                throw new Exception('Unable to find record');
            }

            return view('requests.edit', [
                'request' => $request,
                'document_id' => $document->getId(),
            ]);
        } catch (Exception $e) {
            session()->flash('error', $e->getMessage());
            return redirect()->route('requests.list');
        }
    }

    public function updateRequest(Request $request, $id)
    {
        $documentRequest = DocumentRequest::findOrFail($id);
        $documentRequest_data = $request->all();

        if ($request->request_status == 'approved') {
            $documentRequest_data['is_approved'] = 1;
        } else {
            $documentRequest_data['is_approved'] = 0;
        }

        // Update the document request
        $documentRequest->fill($documentRequest_data);

        // Check if there are changes in the request
        if ($documentRequest->isDirty()) {
            $documentRequest->save();

            if ($documentRequest->isTypeClearance()) {
                $clearance = Clearance::where('request_id', $id)->first();
                if ($clearance) {
                    $clearance->purpose = $documentRequest_data['purpose'] ?? $clearance->purpose;
                    $clearance->requestor_name = $documentRequest_data['requested_by'] ?? $clearance->requestor_name;
                    $clearance->is_approved = $documentRequest_data['is_approved'];
                    $clearance->approved_at = $documentRequest_data['date_approved'];
                    $clearance->approved_by = $documentRequest_data['approved_by'];
                    $clearance->save();
                }
            } elseif ($documentRequest->isTypeCertificate()) {
                $certificate = Certificate::where('request_id', $id)->first();
                if ($certificate) {
                    $certificate->purpose = $documentRequest_data['purpose'] ?? $certificate->purpose;
                    $certificate->requestor_name = $documentRequest_data['requested_by'] ?? $certificate->requestor_name;
                    $certificate->is_approved = $documentRequest_data['is_approved'];
                    $certificate->approved_at = $documentRequest_data['date_approved'];
                    $certificate->approved_by = $documentRequest_data['approved_by'];
                    $certificate->save();
                }
            } elseif ($documentRequest->isTypePermit()) {
                $permit = Permit::where('request_id', $id)->first();
                if ($permit) {
                    $permit->purpose = $documentRequest_data['purpose'] ?? $permit->purpose;
                    $permit->requestor_name = $documentRequest_data['requested_by'] ?? $permit->requestor_name;
                    $permit->is_approved = $documentRequest_data['is_approved'];
                    $permit->approved_at = $documentRequest_data['date_approved'];
                    $permit->approved_by = $documentRequest_data['approved_by'];
                    $permit->save();
                }
            }

            session()->flash('success', 'Successfully updated request');
            return redirect()->back();
        } else {
            session()->flash('warning', 'No changes were made to the request');
            return redirect()->route('requests.edit', $id);
        }
    }



    public function createRequest()
    {
        $residents = Resident::all();

        return view('requests.create', [
            'residents' => $residents
        ]);
    }

    public function store(Request $request)
    {
        try {
            $documentRequest = new DocumentRequest();
            // $documentRequest->fill($request->all());
            $documentRequest->requested_by = $request->input('requested_by');
            $documentRequest->purpose = $request->input('purpose');
            $documentRequest->request_status = $request->input('request_status');
            $documentRequest->document_type = $request->input('document_type');
            $documentRequest->date_requested = now();

            if ($request->request_status == 'approved') {
                $documentRequest->is_approved = 1;
            } else {
                $documentRequest->is_approved = 0;
            }

            $documentRequest->save();

            $documentRequestId = $documentRequest->id;
            $documentRequestData = DocumentRequest::find($documentRequestId);


            if ($documentRequestData->document_type === "clearance") {
                $clearance = Clearance::create([
                    'request_id' => $documentRequestData->id,
                    'clearance_type' => Clearance::TYPE_BARANGAY,
                    'purpose' => $request->input('purpose'),
                    'requestor_name' => $request->input('requested_by'),
                    'requested_at' => $documentRequestData->date_requested,
                    'is_approved' => $documentRequestData->is_approved,
                    'approved_at' => $documentRequestData->approved_at,
                    'approved_by' => $documentRequestData->approved_by,
                    'years_of_residency' => $documentRequestData->years_of_residency,
                    // 'requested_by' => $documentRequestId,
                    'resident_id' => $request->input('requested_by_id'),
                ]);

                $clearance->save();
            } elseif ($request->document_type == "certificate") {
                $certificate = Certificate::create([
                    'request_id' => $documentRequestId,
                    'certificate_type' => Certificate::TYPE_BARANGAY,
                    'purpose' => $request->input('purpose'),
                    'requestor_name' => $request->input('requested_by'),
                    'requested_at' => $documentRequestData->date_requested,
                    'is_approved' => $documentRequestData->is_approved,
                    'approved_at' => $documentRequestData->approved_at,
                    'approved_by' => $documentRequestData->approved_by,
                    'years_of_residency' => $documentRequestData->years_of_residency,
                    'requested_by' => $documentRequestId,
                    'resident_id' => $request->input('requested_by_id'),
                ]);

                $certificate->save();
            } elseif ($request->document_type == "permit") {
                $permit = Permit::create([
                    'request_id' => $documentRequestId,
                    'permit_type' => Permit::TYPE_BARANGAY,
                    'purpose' => $request->input('purpose'),
                    'requestor_name' => $request->input('requested_by'),
                    'requested_at' => $documentRequestData->date_requested,
                    'is_approved' => $documentRequestData->is_approved,
                    'approved_at' => $documentRequestData->approved_at,
                    'approved_by' => $documentRequestData->approved_by,
                    'years_of_residency' => $documentRequestData->years_of_residency,
                    'requested_by' => $documentRequestId,
                    'resident_id' => $request->input('requested_by_id'),
                ]);

                $permit->save();
            }

            return redirect()->route('requests.list')->with('success', 'Successfully added a new request');
        } catch (\Exception $e) {
            return redirect()->route('requests.list')->with('error', 'Failed to add a new request');
        }
    }
}
