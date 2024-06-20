<?php

namespace App\Http\Controllers;

use App\Models\Family;
use App\Models\Household;
use App\Models\FamilyMember;
use App\Models\Resident;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class HouseholdController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $households = Household::simplePaginate(15);

        return view('households.listing', compact('households'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('households.create-household');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'household_surname' => 'required|string',
            'household_address' => 'required|string',
        ]);

        Household::create([
            'household_surname' => $request->input('household_surname'),
            'household_address' => $request->input('household_address'),
        ]);

        return redirect()->route('households.create-family')->with('success', 'Household created successfully.');
    }

    public function createFamily()
    {
        $households = Household::all();
        return view('households.create-family', compact('households'));
    }

    public function createAnotherFamily(Household $household)
    {
        return view('households.another-family', compact('household'));
    }

    public function storeFamily(Request $request)
    {
        $request->validate([
            'surname' => 'required|string',
            'total_members' => 'required|integer',
            'household_id' => 'nullable|exists:households,id',
        ]);

        $family = new Family([
            'surname' => $request->input('surname'),
            'total_members' => $request->input('total_members'),
        ]);

        if ($request->has('household_id')) {
            $household = Household::find($request->input('household_id'));
            if ($household) {
                $family->household()->associate($household);
            }
        }

        $family->save();

        return redirect()->route('households.view', $household->id)
            ->with('success', 'Family profile created successfully.');
    }

    public function createFamilyMember(Family $family)
{
    // Filter residents who are not yet assigned to a family position
    $residents = Resident::whereDoesntHave('familyMembers')->get();

    return view('households.create-family-member', compact('residents', 'family'));
}

public function storeFamilyMember(Request $request, Family $family)
{
    $request->validate([
        'resident_id' => 'required|exists:residents,id',
        'position' => 'required|string',
    ]);

    $resident = Resident::findOrFail($request->input('resident_id'));

    // Update resident's family_id
    $resident->family_id = $family->id;

    // Update resident's household_id
    $resident->household_id = $family->household_id;
    
    $resident->save();

    FamilyMember::create([
        'name' => $resident->getFullName(),
        'position' => $request->input('position'),
        'family_id' => $family->id,
        'resident_id' => $resident->id,
    ]);

    return redirect()->route('households.view-family-with-members', ['family' => $family->id])
        ->with('success', 'Family member added successfully.');
}



    public function viewFamilyWithMembers(Family $family)
    {
        $familyMembers = $family->familyMembers;

        return view('households.view-family-with-members', compact('family', 'familyMembers'));
    }

    /**
     * Display the specified resource.
     */

    public function view($id)
    {
        $household = Household::findOrFail($id)->load('families');
        $families = $household->families;

        return view('households.view', compact('household', 'families'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $household = Household::find($id);
        $family = $household->family;
        return view('households.edit', compact('household', 'family'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'household_surname' => 'required|string',
            'household_address' => 'required|string',
        ]);

        $household = Household::find($id);
        $household->household_surname = $request->input('household_surname');
        $household->household_address = $request->input('household_address');
        $household->save();

        return redirect()->route('households.view', $household->id);
    }

    public function export()
    {
        $data = Household::all();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Set the headers
        $sheet->setCellValue('A1', 'Household Surname');
        $sheet->setCellValue('B1', 'Household Address');

        // Set the data rows
        $row = 2;
        foreach ($data as $item) {
            $sheet->setCellValue('A' . $row, $item->household_surname);
            $sheet->setCellValue('B' . $row, $item->household_address);
            $row++;
        }

        // Create the writer
        $writer = new Xlsx($spreadsheet);
        $filename = 'hoseholds.xlsx';
        $writer->save($filename);

        // Download the file
        return response()->download($filename)->deleteFileAfterSend();
    }

    /**
     * Update the specified resource in storage.
     */

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
    
    public function showResident($id)
{
    $resident = Resident::with(['household', 'family'])->findOrFail($id);
    return view('residents.profile', compact('resident'));
}
    
}
