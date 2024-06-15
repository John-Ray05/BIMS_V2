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

        return view('dashboard', compact(
            'barangay_staff',
            'complaints',
            'documents_requests',
            'residents',
            'households',
            'families',
            'voters',
            'votersWithTwo',
            'projects'
        ));
    }

    public function newUser() {
        return view('newUser');
    }
}
