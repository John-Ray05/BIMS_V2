<?php

namespace App\Http\Controllers;

use App\Models\Family;
use App\Models\Resident;
use App\Models\Household;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DemographicsController extends Controller
{
    public function index()
    {
        $votersWithTwo = Resident::where('is_voter', 2)->count();
        // A
        $voters = Resident::where('is_voter', 1)->count();
        // B
        $population = Resident::count();
        // D
        $households = Household::count();
        // E
        $families = Family::count();
        // F
        $populationCounts = $this->getPopulationByAgeBracket();
        // G
        $laborForce = $this->getPopulationBySector('is_labor_force');
        $unemployed = $this->getPopulationBySector('is_unemployed');
        $outOfSchoolYouth = $this->getPopulationBySector('is_out_of_school_youth');
        $outOfSchoolChildren = $this->getPopulationBySector('is_out_of_school_children');
        $personsWithDisability = $this->getPopulationBySector('is_person_with_disability');
        $overseasFilipinoWorker = $this->getPopulationBySector('is_overseas_filipino_worker');
        $soloParent = $this->getPopulationBySector('is_solo_parent');
        $indigenousPeople = $this->getPopulationBySector('is_indigenous_people');

        return view('demographics.view', compact(
            'votersWithTwo',
            'voters',
            'population',
            'households',
            'families',
            'populationCounts',
            'laborForce',
            'unemployed',
            'outOfSchoolYouth',
            'outOfSchoolChildren',
            'personsWithDisability',
            'overseasFilipinoWorker',
            'soloParent',
            'indigenousPeople'
        ));
    }

    private function getPopulationBySector($sector)
    {
        $males = Resident::where($sector, true)->where('sex', 'Male')->count();
        $females = Resident::where($sector, true)->where('sex', 'Female')->count();
        $total = $males + $females;

        return compact('males', 'females', 'total');
    }

    public function getPopulationByAgeBracket()
    {
        $population = [];

        // Children 0 - 5 years old
        $children_0_5 = Resident::whereRaw('TIMESTAMPDIFF(YEAR, birthdate, CURDATE()) BETWEEN 0 AND 5')
            ->select('sex', DB::raw('count(*) as total'))
            ->groupBy('sex')
            ->get();
        $population['children_0_5'] = $this->preparePopulationData($children_0_5);

        // Children 6 - 12 years old
        $children_6_12 = Resident::whereRaw('TIMESTAMPDIFF(YEAR, birthdate, CURDATE()) BETWEEN 6 AND 12')
            ->select('sex', DB::raw('count(*) as total'))
            ->groupBy('sex')
            ->get();
        $population['children_6_12'] = $this->preparePopulationData($children_6_12);

        // Children 13 - 17 years old
        $children_13_17 = Resident::whereRaw('TIMESTAMPDIFF(YEAR, birthdate, CURDATE()) BETWEEN 13 AND 17')
            ->select('sex', DB::raw('count(*) as total'))
            ->groupBy('sex')
            ->get();
        $population['children_13_17'] = $this->preparePopulationData($children_13_17);

        // Adult 18 - 35 years old
        $adult_18_35 = Resident::whereRaw('TIMESTAMPDIFF(YEAR, birthdate, CURDATE()) BETWEEN 18 AND 35')
            ->select('sex', DB::raw('count(*) as total'))
            ->groupBy('sex')
            ->get();
        $population['adult_18_35'] = $this->preparePopulationData($adult_18_35);

        // Adult 36 - 50 years old
        $adult_36_50 = Resident::whereRaw('TIMESTAMPDIFF(YEAR, birthdate, CURDATE()) BETWEEN 36 AND 50')
            ->select('sex', DB::raw('count(*) as total'))
            ->groupBy('sex')
            ->get();
        $population['adult_36_50'] = $this->preparePopulationData($adult_36_50);

        // Adult 51 - 65 years old
        $adult_51_65 = Resident::whereRaw('TIMESTAMPDIFF(YEAR, birthdate, CURDATE()) BETWEEN 51 AND 65')
            ->select('sex', DB::raw('count(*) as total'))
            ->groupBy('sex')
            ->get();
        $population['adult_51_65'] = $this->preparePopulationData($adult_51_65);

        // Adult 66 years old and above
        $adult_66_above = Resident::whereRaw('TIMESTAMPDIFF(YEAR, birthdate, CURDATE()) >= 66')
            ->select('sex', DB::raw('count(*) as total'))
            ->groupBy('sex')
            ->get();
        $population['adult_66_above'] = $this->preparePopulationData($adult_66_above);

        return $population;
    }

    private function preparePopulationData($results)
    {
        $populationData = [
            'maleCount' => 0,
            'femaleCount' => 0,
            'totalCount' => 0,
        ];

        foreach ($results as $result) {
            if ($result->sex === 'Male') {
                $populationData['maleCount'] = $result->total;
            } elseif ($result->sex === 'Female') {
                $populationData['femaleCount'] = $result->total;
            }

            $populationData['totalCount'] += $result->total;
        }

        return $populationData;
    }
}
