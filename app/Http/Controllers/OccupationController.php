<?php

namespace App\Http\Controllers;

use App\Models\Resident;
use App\Models\Occupation;
use Illuminate\Http\Request;

class OccupationController extends Controller
{
    public function listOccupations()
    {
        $occupations = Occupation::all();
        return view('occupations.list', compact('occupations'));
    }

    public function create()
    {
        return view('occupations.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|unique:occupations|max:255',
        ], [
            'name.required' => 'The occupation name field is required.',
            'name.unique' => 'The occupation name has already been taken.',
            'name.max' => 'The occupation name may not be greater than :max characters.',
        ]);

        Occupation::create([
            'name' => $validatedData['name']
        ]);

        return redirect()->route('occupations.list')
            ->with('success', 'Occupation created successfully.');
    }

    public function view($id)
    {
        try {
            $occupation = Occupation::with('residents')->findOrFail($id);
            return view('occupations.view', compact('occupation'));
        } catch (\Exception $e) {
            return redirect()->route('occupations.list')
                ->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function edit(Occupation $occupation)
    {
        return view('occupations.edit', compact('occupation'));
    }

    public function update(Request $request, Occupation $occupation)
    {
        $validatedData = $request->validate([
            'name' => 'required|max:255',
        ]);

        $occupation->name = $validatedData['name'];
        $occupation->save();

        return redirect()->route('occupations.list')
            ->with('success', 'Occupation updated successfully.');
    }

    public function addResident(Occupation $occupation)
    {
        $residents = Resident::orderBy('first_name', 'asc')->get();
        return view('occupations.add-resident', compact('occupation', 'residents'));
    }

    public function storeResident(Request $request, $id)
    {
        try {
            $occupation = Occupation::findOrFail($id);
            $resident = Resident::findOrFail($request->resident_id);
            $occupation->residents()->attach($resident->id);
            return redirect()->route('occupations.view', $occupation->id)->with('success', 'Resident added successfully');
        } catch (\Exception $e) {
            return redirect()->route('occupations.list')->with('error', 'Error: ' . $e->getMessage());
        }
    }
}
