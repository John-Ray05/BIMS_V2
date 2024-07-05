<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BarangayStaff;
use App\Models\Complaint;
use App\Models\Family;
use App\Models\Household;
use App\Models\Project;
use App\Models\Resident;
use App\Models\Request as DocumentRequest;

class DashboardController extends Controller
{
    public function index()
    {
        $complaints = Complaint::count();
        $documents_requests = DocumentRequest::count();
        $residents = Resident::count();
        $families = Family::count();
        $barangay_staff = BarangayStaff::count();
        $households = Household::count();
        $projects = Project::count();
        
        // Calculate the number of voters with is_voter value 1
        $voters = Resident::where('is_voter', 1)->count();
        
        // Calculate the number of voters with is_voter value 2
        $votersWithTwo = Resident::where('is_voter', 2)->count();

        // Calculate the number of voters with is_voter value 0
        $votersZero = Resident::where('is_voter', 0)->count();

        $males = Resident::where('sex', 'Male')->count();
        $females = Resident::where('sex', 'Female')->count();
        // $resident->sector->number
        $sector7 = Resident::where('sector_id', 7)->count();
        $sector6 = Resident::where('sector_id', 6)->count();
        $sector5 = Resident::where('sector_id', 5)->count();
        $sector4 = Resident::where('sector_id', 4)->count();
        $sector3 = Resident::where('sector_id', 3)->count();
        $sector2 = Resident::where('sector_id', 2)->count();
        $sector1 = Resident::where('sector_id', 1)->count();

        return view('dashboard', compact(
            'barangay_staff',
            'complaints',
            'documents_requests',
            'residents',
            'households',
            'families',
            'voters',
            'votersWithTwo',
            'votersZero',
            'projects',
            'females',
            'males',
            'sector7',
            'sector7',
            'sector6',
            'sector5',
            'sector4',
            'sector3',
            'sector2',
            'sector1',

        ));
    }

    public function newUser() {
        return view('newUser');
    }
}
