<?php

namespace App\Http\Controllers;

use App\Models\Resident;
use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ComplaintController extends Controller
{
    public function index()
    {
        $complaints = Complaint::paginate(15);

        return view('complaints.listing', compact('complaints'));
    }

    public function create()
    {
        $residents = Resident::all()->sortBy('last_name');
        $complaints = Complaint::all();
        $type_of_complaints = $complaints->pluck('type_of_complaint')->unique();
        return view('complaints.create', compact('residents', 'type_of_complaints'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'complainant' => 'required',
            'complainant_address' => 'required',
            'assailant' => 'required',
            'assailant_address' => 'required',
            'type_of_complaint' => 'required',
            'incident_location' => 'required',
            'report_description' => 'required',
            'action_taken' => 'required',
            'complaint_photo' => 'required|image'
        ]);

        $complaint = new Complaint();
        $complaint->title = $request->input('title');
        $complaint->complainant = $request->input('complainant');
        $complaint->complainant_address = $request->input('complainant_address');
        $complaint->assailant = $request->input('assailant');
        $complaint->assailant_address = $request->input('assailant_address');
        $complaint->type_of_complaint = $request->input('type_of_complaint');
        $complaint->incident_location = $request->input('incident_location');
        $complaint->report_description = $request->input('report_description');
        $complaint->action_taken = $request->input('action_taken');

        if ($request->hasFile('complaint_photo') && $request->file('complaint_photo') instanceof UploadedFile) {
            $complaintPhoto = time() . '.' . $request->complaint_photo->getClientOriginalExtension();
            request()->complaint_photo->move(public_path('complaints'), $complaintPhoto);
            $complaint->complaint_photo = $complaintPhoto;
        }

        $complaint->save();

        return redirect()->route('complaints.list')
            ->with('success', 'Complaint created successfully.');
    }

    public function view(Complaint $complaint)
    {
        return view('complaints.view', compact('complaint'));
    }

    public function edit(Complaint $complaint)
    {
        $residents = Resident::all()->sortBy('last_name');
        $complaints = Complaint::all();
        $type_of_complaints = $complaints->pluck('type_of_complaint')->unique();
        return view('complaints.edit', compact('complaint', 'residents', 'type_of_complaints'));
    }

    public function update(Request $request, Complaint $complaint)
    {
        $request->validate([
            'title' => 'required',
            'complainant' => 'required',
            'complainant_address' => 'required',
            'assailant' => 'required',
            'assailant_address' => 'required',
            'type_of_complaint' => 'required',
            'incident_location' => 'required',
            'report_description' => 'required',
            'action_taken' => 'required',
            'complaint_photo' => 'nullable'
        ]);

        $complaint->title = $request->input('title');
        $complaint->complainant = $request->input('complainant');
        $complaint->complainant_address = $request->input('complainant_address');
        $complaint->assailant = $request->input('assailant');
        $complaint->assailant_address = $request->input('assailant_address');
        $complaint->type_of_complaint = $request->input('type_of_complaint');
        $complaint->incident_location = $request->input('incident_location');
        $complaint->report_description = $request->input('report_description');
        $complaint->action_taken = $request->input('action_taken');


        if ($request->hasFile('complaint_photo')) {
            $previousPhoto = $complaint->complaint_photo;
            $complaintPhoto = time() . '.' . $request->complaint_photo->getClientOriginalExtension();
            $request->file('complaint_photo')->move(public_path('complaints'), $complaintPhoto);
            $complaint->complaint_photo = $complaintPhoto;

            // delete previous photo
            if ($previousPhoto) {
                $filePath = public_path('complaints/' . $previousPhoto);
                if (file_exists($filePath)) {
                    chmod($filePath, 0777); // add write permissions
                    unlink($filePath); // delete the file
                }
            }
        }

        $complaint->save();

        return redirect()->route('complaints.view', $complaint->id)
            ->with('success', 'Complaint updated successfully.');
    }

    public function export(Request $request)
    {
        // Get the Complaints with their related Complainant and Assailant models
        $complaints = Complaint::get();

        // Create a new spreadsheet
        $spreadsheet = new Spreadsheet();

        // Add a new worksheet
        $worksheet = $spreadsheet->getActiveSheet();

        // Add the headers to the first row
        $worksheet->setCellValue('A1', 'Title');
        $worksheet->setCellValue('B1', 'Complainant');
        $worksheet->setCellValue('C1', 'Complainant Address');
        $worksheet->setCellValue('D1', 'Assailant');
        $worksheet->setCellValue('E1', 'Assailant Address');
        $worksheet->setCellValue('F1', 'Type of Complaint');
        $worksheet->setCellValue('G1', 'Incident Location');
        $worksheet->setCellValue('H1', 'Report Description');
        $worksheet->setCellValue('I1', 'Action Taken');

        // Add the Complaint data to the spreadsheet
        foreach ($complaints as $index => $complaint) {
            $row = $index + 2; // Start from the second row

            // Add the Complaint data to the row
            $worksheet->setCellValue('A' . $row, $complaint->title);
            $worksheet->setCellValue('B' . $row, $complaint->complainant);
            $worksheet->setCellValue('C' . $row, $complaint->complainant_address);
            $worksheet->setCellValue('D' . $row, $complaint->assailant);
            $worksheet->setCellValue('E' . $row, $complaint->assailant_address);
            $worksheet->setCellValue('F' . $row, $complaint->type_of_complaint);
            $worksheet->setCellValue('G' . $row, $complaint->incident_location);
            $worksheet->setCellValue('H' . $row, $complaint->report_description);
            $worksheet->setCellValue('I' . $row, $complaint->action_taken);
        }

        // Set the column widths
        $worksheet->getColumnDimension('A')->setWidth(30);
        $worksheet->getColumnDimension('B')->setWidth(30);
        $worksheet->getColumnDimension('C')->setWidth(30);
        $worksheet->getColumnDimension('D')->setWidth(30);
        $worksheet->getColumnDimension('E')->setWidth(30);
        $worksheet->getColumnDimension('F')->setWidth(30);
        $worksheet->getColumnDimension('G')->setWidth(30);
        $worksheet->getColumnDimension('H')->setWidth(50);
        $worksheet->getColumnDimension('I')->setWidth(50);

        // Set the filename and save the file
        $filename = 'complaints.xlsx';
        $writer = new Xlsx($spreadsheet);
        $writer->save($filename);

        // Open the file in a new tab
        return response()->download($filename)->deleteFileAfterSend();
    }
}
