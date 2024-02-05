<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Models\BarangayStaff;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\CreateStaffRequest;
use App\Http\Requests\UpdateStaffRequest;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class BarangayStaffController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $staffs = BarangayStaff::simplePaginate(15);

        return view('staffs.listing', compact('staffs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('staffs.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateStaffRequest $request)
    {
        try {
            $validatedData = $request->validated();
            BarangayStaff::create($validatedData);

            return redirect()->route('staffs.list')
                ->with('success', 'Barangay Staff created successfully');
        } catch (\Throwable $e) {
            report($e);
            return back()->with('error', 'An error occurred while creating the Barangay Staff. Please try again.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function view(BarangayStaff $staff)
    {
        return view('staffs.view', compact('staff'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(BarangayStaff $staff)
    {
        return view('staffs.edit', compact('staff'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateStaffRequest $request, BarangayStaff $staff)
    {
        try {
            $validatedData = $request->validated();
            $staff->fill($validatedData)->save();

            return redirect()->route('staffs.view', $staff->id)
                ->with('success', 'Barangay Staff updated successfully');
        } catch (\Throwable $e) {
            report($e);
            return back()->with('error', 'An error occurred while updating the Barangay Staff. Please try again.');
        }
    }

    public function export()
    {
        $staff = BarangayStaff::all();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Set headers
        $sheet->setCellValue('A1', 'Full name');
        $sheet->setCellValue('B1', 'Position');
        $sheet->setCellValue('C1', 'Job Description');
        $sheet->setCellValue('D1', 'Date Hired');

        // Add data
        $row = 2;
        foreach ($staff as $item) {
            $sheet->setCellValue('A' . $row, $item->full_name);
            $sheet->setCellValue('B' . $row, $item->position);
            $sheet->setCellValue('C' . $row, $item->job_description);
            $dateHired = $item->date_hired ? Carbon::parse($item->date_hired) : null;
            $sheet->setCellValue('D' . $row, $dateHired ? $dateHired->format('Y-m-d') : '');
            $row++;
        }

        // Create the file
        $writer = new Xlsx($spreadsheet);
        $filename = 'barangay_staff.xlsx';
        $writer->save($filename);

        // Download the file
        return response()->download($filename)->deleteFileAfterSend();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
