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


use App\Models\Project;
use Carbon\CarbonInterval;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;


class ResidentController extends Controller
{
    public function index(Request $request)
    {
        $residents = Resident::whereNull('archived_at')
            ->select('residents.*', DB::raw("
                CASE 
                    WHEN educational_attainment = 'no_schooling' THEN 'No Schooling'
                    WHEN educational_attainment = 'secondary' THEN 'Secondary Education'
                    WHEN educational_attainment = 'high_school' THEN 'High School Diploma/GED'
                    WHEN educational_attainment = 'vocational' THEN 'Vocational Training'
                    WHEN educational_attainment = 'associate' THEN 'Associate\'s Degree'
                    WHEN educational_attainment = 'bachelor' THEN 'Bachelor\'s degree'
                    WHEN educational_attainment = 'master' THEN 'Master\'s Degree'
                    WHEN educational_attainment = 'doctorate' THEN 'Doctorate/PhD'
                    ELSE educational_attainment
                END AS educational_attainment_display
            "))
            ->where(function ($query) use ($request) {
                if ($request->has('s')) {
                    $s = $request->input('s');
                    $query->where('first_name', 'LIKE', '%' . $s . '%')
                        ->orWhere('middle_name', 'LIKE', '%' . $s . '%')
                        ->orWhere('last_name', 'LIKE', '%' . $s . '%');
                }
            })
            ->orderBy('educational_attainment', 'asc')
            ->get();

        $sectors = Sector::all();

        return view('residents.listing', compact('residents', 'sectors'));
    }


    public function show($id)
    {
        $resident = Resident::findOrFail($id);
        $medical = $resident->medicalProfile;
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
        $Residentoccupations = $resident->occupation;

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
    $resident_data = $request->except('avatar'); // exclude avatar from resident data
    $previousPhoto = $resident->avatar;
    $resident->sector_id = $request->sector_id;

    // Validate the request, including occupation_id
    $validatedData = $request->validate([
        'occupation_id' => 'nullable|exists:occupations,id',
        // Add other validation rules for other fields as needed
        'sector_id' => 'required|integer',
    ]);

    if ($request->hasFile('avatar') && $request->file('avatar')->isValid()) {
        $avatar = $request->file('avatar');
        $imageName = time() . '.' . $avatar->getClientOriginalExtension();
        $avatar->move(public_path('profile'), $imageName);
        $resident->avatar = $imageName;

        // Remove the previous photo if it exists
        if ($previousPhoto) {
            $filePath = public_path('profile/' . $previousPhoto);
            if (File::exists($filePath)) {
                File::delete($filePath);
            }
        }

        $resident->save();
        return redirect()->route('residents.list');
    }

    // Update the resident with new data
    $resident->fill($resident_data);

    // Include the occupation_id in the resident data
    $resident->occupation_id = $request->occupation_id;

    if ($resident->save()) {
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

        if ($request->hasFile('avatar') && $request->file('avatar')->isValid()) {
            $avatar = $request->file('avatar');
            $imageName = time() . '.' . $avatar->getClientOriginalExtension();
            $avatar->move(public_path('profile'), $imageName);
            $resident->avatar = $imageName;

            $resident->save();
            return redirect()->route('residents.list');
        }

        return redirect()->route('residents.list');
    }

    //Archiving
    public function archive($id)
    {
        try {
            $resident = Resident::findOrFail($id);
            $resident->archived_at = now();
            $resident->save();

            return redirect()->route('residents.list')->with('success', 'Resident archived successfully.');
        } catch (\Exception $e) {
            return redirect()->route('residents.list')->with('error', 'Failed to archive the resident.');
        }
    }

    public function restore($id)
    {
        $resident = Resident::findOrFail($id);
        $resident->archived_at = null;
        $resident->save();

        return redirect()->route('residents.list')->with('success', 'Resident restored successfully.');
    }

    public function showArchived()
    {
        // Fetch archived residents using the 'archived_at' field
        $archivedResidents = Resident::whereNotNull('archived_at')->get();
    
        return view('residents.archived', compact('archivedResidents'));
    }


    //DELETE
    public function destroy($id): RedirectResponse
    {
        $resident = Resident::findOrFail($id);

        // Delete the avatar file if it exists
        if ($resident->avatar) {
            $filePath = public_path('profile/' . $resident->avatar);
            if (File::exists($filePath)) {
                File::delete($filePath);
            }
        }

        if ($resident->delete()) {
            session()->flash('success', 'Resident deleted successfully.');
        } else {
            session()->flash('error', 'Failed to delete resident.');
        }

        return redirect()->route('residents.list');
    }

    public function exportResidents()
    {
        $residents = Resident::all();

        $spreadsheet = new Spreadsheet();

        $spreadsheet->getActiveSheet()->setCellValue('A1', 'Number');
        $spreadsheet->getActiveSheet()->setCellValue('B1', 'Sector Number');
        $spreadsheet->getActiveSheet()->setCellValue('C1', 'Full Name');
        $spreadsheet->getActiveSheet()->setCellValue('D1', 'Gender');
        $spreadsheet->getActiveSheet()->setCellValue('E1', 'Age');
        $spreadsheet->getActiveSheet()->setCellValue('F1', 'Civil Status');
        $spreadsheet->getActiveSheet()->setCellValue('G1', 'Contact Number');
        $spreadsheet->getActiveSheet()->setCellValue('H1', 'Educational attainment');
        $spreadsheet->getActiveSheet()->setCellValue('I1', 'Health Status');
        $spreadsheet->getActiveSheet()->setCellValue('J1', 'Remarks');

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
            $spreadsheet->getActiveSheet()->setCellValue('H' . $row, $resident->educational_attainment);
            $spreadsheet->getActiveSheet()->setCellValue('I' . $row, $resident->health_status);
            $spreadsheet->getActiveSheet()->setCellValue('J' . $row, '');
            $row++;
        }

        $spreadsheet->getActiveSheet()->getColumnDimension('A')->setWidth(10);
        $spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(15);
        $spreadsheet->getActiveSheet()->getColumnDimension('C')->setWidth(40);
        $spreadsheet->getActiveSheet()->getColumnDimension('D')->setWidth(10);
        $spreadsheet->getActiveSheet()->getColumnDimension('E')->setWidth(10);
        $spreadsheet->getActiveSheet()->getColumnDimension('F')->setWidth(15);
        $spreadsheet->getActiveSheet()->getColumnDimension('G')->setWidth(20);
        $spreadsheet->getActiveSheet()->getColumnDimension('H')->setWidth(30);
        $spreadsheet->getActiveSheet()->getColumnDimension('I')->setWidth(50);
        $spreadsheet->getActiveSheet()->getColumnDimension('J')->setWidth(30);

        $filename = 'residents.xlsx';
        $writer = new Xlsx($spreadsheet);
        $writer->save($filename);

        return response()->download($filename)->deleteFileAfterSend();
    }

    public function exportResidentsBySector(Request $request)
    {
        $sectorId = $request->input('sector_number');

        $residents = ($sectorId) ? Resident::where('sector_id', $sectorId)->get() : Resident::all();

        $spreadsheet = new Spreadsheet();

        $spreadsheet->getActiveSheet()->setCellValue('A1', 'Number');
        $spreadsheet->getActiveSheet()->setCellValue('B1', 'Sector Number');
        $spreadsheet->getActiveSheet()->setCellValue('C1', 'Full Name');
        $spreadsheet->getActiveSheet()->setCellValue('D1', 'Gender');
        $spreadsheet->getActiveSheet()->setCellValue('E1', 'Age');
        $spreadsheet->getActiveSheet()->setCellValue('F1', 'Civil Status');
        $spreadsheet->getActiveSheet()->setCellValue('G1', 'Contact Number');
        $spreadsheet->getActiveSheet()->setCellValue('H1', 'Educational attainment');
        $spreadsheet->getActiveSheet()->setCellValue('I1', 'Health Status');
        $spreadsheet->getActiveSheet()->setCellValue('J1', 'Remarks');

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
            $spreadsheet->getActiveSheet()->setCellValue('H' . $row, $resident->educational_attainment);
            $spreadsheet->getActiveSheet()->setCellValue('I' . $row, $resident->health_status);
            $spreadsheet->getActiveSheet()->setCellValue('J' . $row, '');
            $row++;
        }

        $filename = 'residents-per-sector.xlsx';
        $writer = new Xlsx($spreadsheet);
        $writer->save($filename);

        return response()->download($filename)->deleteFileAfterSend();
    }
}
