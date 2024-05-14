<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Sector;
use App\Models\Resident;
use App\Models\Occupation;
use Illuminate\Http\Request;
use App\Models\MedicalProfile;
use App\Models\MedicalCondition;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\RedirectResponse;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ResidentController extends Controller
{
    public function index(Request $request)
    {
        $residents = Resident::where(function ($query) use ($request) {
            if ($request->has('s')) {
                $s = $request->input('s');
                $query->where('first_name', 'LIKE', '%' . $s . '%')
                    ->orWhere('middle_name', 'LIKE', '%' . $s . '%')
                    ->orWhere('last_name', 'LIKE', '%' . $s . '%');
            }
        })->get();

        $sectors = Sector::all();

        return view('residents.listing', compact('residents', 'sectors'));
    }


    public function show($id)
    {
        $resident = Resident::findOrFail($id);
        $medical = $resident->medicalProfile;
        // $conditions = $medical ? $medical->medicalConditions : null;
        $conditions = null;

        return view('residents.profile', [
            'resident' => $resident,
            'medical' => $medical,
            'conditions' => $conditions,
        ]);
    }


    public function edit($id)
    {
        $resident = Resident::findOrFail($id);
        $medical = $resident->medicalProfile;
        $Residentoccupations = $resident->occupations;

        $occupations = Occupation::all();

        return view('residents.edit', [
            'resident' => $resident,
            'medical' => $medical,
            'occupation' => $Residentoccupations,
            'occupations' => $occupations
        ]);
    }

    public function update(Request $request, $id): RedirectResponse
    {
        $resident = Resident::findOrFail($id);
        $resident_data = $request->all();

        if ($resident->update($resident_data)) {
            session()->flash('success', 'Successfully updated record');
        } else {
            session()->flash('error', 'Unable to update record');
        }

        return redirect()->route('residents.edit', $resident->id);
    }

    public function create()
    {

        $sectors = Sector::all();
        $occupations = Occupation::all();
        return view('residents.create', compact('sectors', 'occupations'));
    }

    public function store(Request $request)
    {
        // Validate data
        $request->validate([
            'occupation_id' => 'required|exists:occupations,id',
        ]);
        $resident = new Resident;
        $resident->fill($request->all());

        // Save the selected occupation ID along with the resident data
        $resident->occupation_id = $request->occupation_id;

        if ($resident->save()) {
            session()->flash('success', 'Successfully updated record');
        } else {
            session()->flash('error', 'Unable to save record');
        }

        return redirect()->route('residents.list');
    }

    public function exportResidents()
    {
        // Get the data from the Resident model
        $residents = Resident::all();

        // Create a new Spreadsheet object
        $spreadsheet = new Spreadsheet();

        // Set the column headers
        $spreadsheet->getActiveSheet()->setCellValue('A1', 'Number');
        $spreadsheet->getActiveSheet()->setCellValue('B1', 'Sector Number');
        $spreadsheet->getActiveSheet()->setCellValue('C1', 'Full Name');
        $spreadsheet->getActiveSheet()->setCellValue('D1', 'Gender');
        $spreadsheet->getActiveSheet()->setCellValue('E1', 'Age');
        $spreadsheet->getActiveSheet()->setCellValue('F1', 'Civil Status');
        $spreadsheet->getActiveSheet()->setCellValue('G1', 'Contact Number');
        $spreadsheet->getActiveSheet()->setCellValue('H1', 'Remarks');

        // Loop through the residents and add them to the spreadsheet
        $row = 2;
        foreach ($residents as $resident) {
            $fullName = $resident->getFullName();
            $gender = $resident->sex;
            $age = Carbon::parse($resident->birthdate)->age;
            $civilStatus = $resident->civil_status;
            $spreadsheet->getActiveSheet()->setCellValue('A' . $row, $resident->id);
            $spreadsheet->getActiveSheet()->setCellValue('B' . $row, $resident->sector->number);
            $spreadsheet->getActiveSheet()->setCellValue('C' . $row, $fullName);
            $spreadsheet->getActiveSheet()->setCellValue('D' . $row, $gender);
            $spreadsheet->getActiveSheet()->setCellValue('E' . $row, $age);
            $spreadsheet->getActiveSheet()->setCellValue('F' . $row, $civilStatus);
            $spreadsheet->getActiveSheet()->setCellValue('G' . $row, $resident->contact_num);
            $spreadsheet->getActiveSheet()->setCellValue('H' . $row, '');
            $row++;
        }

        // Set the column widths
        $spreadsheet->getActiveSheet()->getColumnDimension('A')->setWidth(10);
        $spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(15);
        $spreadsheet->getActiveSheet()->getColumnDimension('C')->setWidth(40);
        $spreadsheet->getActiveSheet()->getColumnDimension('D')->setWidth(10);
        $spreadsheet->getActiveSheet()->getColumnDimension('E')->setWidth(10);
        $spreadsheet->getActiveSheet()->getColumnDimension('F')->setWidth(15);
        $spreadsheet->getActiveSheet()->getColumnDimension('G')->setWidth(20);
        $spreadsheet->getActiveSheet()->getColumnDimension('H')->setWidth(30);

        // Set the filename and save the file
        $filename = 'residents.xlsx';
        $writer = new Xlsx($spreadsheet);
        $writer->save($filename);

        // Open the file in a new tab
        return response()->download($filename)->deleteFileAfterSend();
    }

    public function exportResidentsBySector(Request $request)
    {
        // Get the selected sector ID from the request
        $sectorId = $request->input('sector_number');

        // Get the data from the Resident model based on the selected sector
        $residents = ($sectorId) ? Resident::where('sector_id', $sectorId)->get() : Resident::all();

        // Create a new Spreadsheet object
        $spreadsheet = new Spreadsheet();

        // Set the column headers
        $spreadsheet->getActiveSheet()->setCellValue('A1', 'Number');
        $spreadsheet->getActiveSheet()->setCellValue('B1', 'Sector Number');
        $spreadsheet->getActiveSheet()->setCellValue('C1', 'Full Name');
        $spreadsheet->getActiveSheet()->setCellValue('D1', 'Gender');
        $spreadsheet->getActiveSheet()->setCellValue('E1', 'Age');
        $spreadsheet->getActiveSheet()->setCellValue('F1', 'Civil Status');
        $spreadsheet->getActiveSheet()->setCellValue('G1', 'Contact Number');
        $spreadsheet->getActiveSheet()->setCellValue('H1', 'Remarks');

        // Loop through the residents and add them to the spreadsheet
        $row = 2;
        foreach ($residents as $resident) {
            $fullName = $resident->getFullName();
            $gender = $resident->sex;
            $age = Carbon::parse($resident->birthdate)->age;
            $civilStatus = $resident->civil_status;
            $spreadsheet->getActiveSheet()->setCellValue('A' . $row, $resident->id);
            $spreadsheet->getActiveSheet()->setCellValue('B' . $row, $resident->sector->number);
            $spreadsheet->getActiveSheet()->setCellValue('C' . $row, $fullName);
            $spreadsheet->getActiveSheet()->setCellValue('D' . $row, $gender);
            $spreadsheet->getActiveSheet()->setCellValue('E' . $row, $age);
            $spreadsheet->getActiveSheet()->setCellValue('F' . $row, $civilStatus);
            $spreadsheet->getActiveSheet()->setCellValue('G' . $row, $resident->contact_num);
            $spreadsheet->getActiveSheet()->setCellValue('H' . $row, '');
            $row++;
        }

        // Set the filename and save the file
        $filename = 'residents-per-sector.xlsx';
        $writer = new Xlsx($spreadsheet);
        $writer->save($filename);

        // Open the file in a new tab and delete it after sending
        return response()->download($filename)->deleteFileAfterSend();
    }
}
