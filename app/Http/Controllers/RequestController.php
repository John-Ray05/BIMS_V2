<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\Clearance;
use App\Models\Certificate;
use App\Models\Permit;
use App\Models\Cedula;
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

    // Controller
    public function editRequest($id)
    {
        try {
            $request = DocumentRequest::findOrFail($id);
            $document = $request->getDocument();

            if (is_null($document)) {
                throw new Exception('Unable to find record');
            }

            // Check if the resident exists
            $resident = Resident::find($request->resident_id);
            if (is_null($resident)) {
                throw new Exception('Resident not found');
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
        try {
            $documentRequest = DocumentRequest::findOrFail($id);
            $documentRequest_data = $request->all();

            // Check if the resident exists
            $resident = Resident::find($documentRequest->resident_id);
            if (is_null($resident)) {
                throw new Exception('Resident not found');
            }

            if ($request->request_status == 'approved') {
                $documentRequest_data['is_approved'] = 1;
            } else {
                $documentRequest_data['is_approved'] = 0;
            }

            // Update the document type if it is provided
            if (isset($documentRequest_data['document_type'])) {
                $documentRequest->document_type = $documentRequest_data['document_type'];
            }

            // Update the document request
            $documentRequest->fill($documentRequest_data);

            // Check if there are changes in the request
            if ($documentRequest->isDirty()) {
                $documentRequest->save();

                // Update or create the specific document type record
                switch ($documentRequest->document_type) {
                    case 'clearance':
                        $clearance = Clearance::updateOrCreate(
                            ['request_id' => $id],
                            [
                                'purpose' => $documentRequest_data['purpose'] ?? $clearance->purpose,
                                'requestor_name' => $documentRequest_data['requested_by'] ?? $clearance->requestor_name,
                                'is_approved' => $documentRequest_data['is_approved'],
                                'approved_at' => $documentRequest_data['date_approved'],
                                'approved_by' => $documentRequest_data['approved_by']
                            ]
                        );
                        break;

                    case 'certificate':
                        $certificate = Certificate::updateOrCreate(
                            ['request_id' => $id],
                            [
                                'purpose' => $documentRequest_data['purpose'] ?? $certificate->purpose,
                                'requestor_name' => $documentRequest_data['requested_by'] ?? $certificate->requestor_name,
                                'is_approved' => $documentRequest_data['is_approved'],
                                'approved_at' => $documentRequest_data['date_approved'],
                                'approved_by' => $documentRequest_data['approved_by']
                            ]
                        );
                        break;

                    case 'permit':
                        $permit = Permit::updateOrCreate(
                            ['request_id' => $id],
                            [
                                'purpose' => $documentRequest_data['purpose'] ?? $permit->purpose,
                                'requestor_name' => $documentRequest_data['requested_by'] ?? $permit->requestor_name,
                                'is_approved' => $documentRequest_data['is_approved'],
                                'approved_at' => $documentRequest_data['date_approved'],
                                'approved_by' => $documentRequest_data['approved_by']
                            ]
                        );
                        break;

                    case 'cedula':
                        $cedula = Cedula::updateOrCreate(
                            ['request_id' => $id],
                            [
                                'purpose' => $documentRequest_data['purpose'] ?? $cedula->purpose,
                                'requestor_name' => $documentRequest_data['requested_by'] ?? $cedula->requestor_name,
                                'is_approved' => $documentRequest_data['is_approved'],
                                'approved_at' => $documentRequest_data['date_approved'],
                                'approved_by' => $documentRequest_data['approved_by']
                            ]
                        );
                        break;
                }

                session()->flash('success', 'Successfully updated request');
                return redirect()->back();
            } else {
                session()->flash('warning', 'No changes were made to the request');
                return redirect()->route('requests.edit', $id);
            }
        } catch (Exception $e) {
            session()->flash('error', $e->getMessage());
            return redirect()->route('requests.list');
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
            } elseif ($request->document_type == "cedula") {
                $cedula = Cedula::create([
                    'request_id' => $documentRequestId,
                    'cedula_type' => Cedula::TYPE_BARANGAY,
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

                $cedula->save();
            }

            return redirect()->route('requests.list')->with('success', 'Successfully added a new request');
        } catch (\Exception $e) {
            return redirect()->route('requests.list')->with('error', 'Failed to add a new request');
        }
    }
}
