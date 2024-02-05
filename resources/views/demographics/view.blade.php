<x-app-layout>
    <div class="text-right">
        <a href="{{ route('export.demographics') }}" class="inline-flex items-center justify-center my-2 text-center px-4 py-2 w-fit h-10 bg-emerald-400 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-emerald-700 focus:bg-emerald-700 active:bg-emerald-900 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 transition ease-in-out duration-150">Export Demographics</a>
    </div>

    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 m-9">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <h1 class="text-xl font-bold">Demographics</h1>
                <p>Total Population: {{ $population }}</p>
                <p>Total Voters: {{ $voters }}</p>
                <p>Total Households: {{ $households }}</p>
                <p>Total Families: {{ $families }}</p>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 m-9">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <h2 class="text-xl font-bold">Population Counts by Age Bracket</h2>
                <table class="w-full py-3 table-fixed">
                    <thead>
                        <tr class="odd:bg-white even:bg-slate-50 hover:bg-emerald-100">
                            <th class="text-left">Title</th>
                            <th class="text-left">Male</th>
                            <th class="text-left">Female</th>
                            <th class="text-left">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="odd:bg-white even:bg-slate-50 hover:bg-emerald-100">
                            <td>Children 0 - 5 years old</td>
                            <td>{{ $populationCounts['children_0_5']['maleCount'] }}</td>
                            <td>{{ $populationCounts['children_0_5']['femaleCount'] }}</td>
                            <td>{{ $populationCounts['children_0_5']['totalCount'] }}</td>
                        </tr>
                        <tr class="odd:bg-white even:bg-slate-50 hover:bg-emerald-100">
                            <td>Children 6 - 12 years old</td>
                            <td>{{ $populationCounts['children_6_12']['maleCount'] }}</td>
                            <td>{{ $populationCounts['children_6_12']['femaleCount'] }}</td>
                            <td>{{ $populationCounts['children_6_12']['totalCount'] }}</td>
                        </tr>
                        <tr class="odd:bg-white even:bg-slate-50 hover:bg-emerald-100">
                            <td>Children 13 - 17 years old</td>
                            <td>{{ $populationCounts['children_13_17']['maleCount'] }}</td>
                            <td>{{ $populationCounts['children_13_17']['femaleCount'] }}</td>
                            <td>{{ $populationCounts['children_13_17']['totalCount'] }}</td>
                        </tr>
                        <tr class="odd:bg-white even:bg-slate-50 hover:bg-emerald-100">
                            <td>Adult 18 - 35 years old</td>
                            <td>{{ $populationCounts['adult_18_35']['maleCount'] }}</td>
                            <td>{{ $populationCounts['adult_18_35']['femaleCount'] }}</td>
                            <td>{{ $populationCounts['adult_18_35']['totalCount'] }}</td>
                        </tr>
                        <tr class="odd:bg-white even:bg-slate-50 hover:bg-emerald-100">
                            <td>Adult 36 - 50 years old</td>
                            <td>{{ $populationCounts['adult_36_50']['maleCount'] }}</td>
                            <td>{{ $populationCounts['adult_36_50']['femaleCount'] }}</td>
                            <td>{{ $populationCounts['adult_36_50']['totalCount'] }}</td>
                        </tr>
                        <tr class="odd:bg-white even:bg-slate-50 hover:bg-emerald-100">
                            <td>Adult 51 - 65 years old</td>
                            <td>{{ $populationCounts['adult_51_65']['maleCount'] }}</td>
                            <td>{{ $populationCounts['adult_51_65']['femaleCount'] }}</td>
                            <td>{{ $populationCounts['adult_51_65']['totalCount'] }}</td>
                        </tr>
                        <tr class="odd:bg-white even:bg-slate-50 hover:bg-emerald-100">
                            <td>Adult 66 years old and above</td>
                            <td>{{ $populationCounts['adult_66_above']['maleCount'] }}</td>
                            <td>{{ $populationCounts['adult_66_above']['femaleCount'] }}</td>
                            <td>{{ $populationCounts['adult_66_above']['totalCount'] }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>


    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 m-9">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <h2 class="text-xl font-bold">Population Counts by Sector</h2>
                <table class="w-full py-3 table-fixed">
                    <thead>
                        <tr class="odd:bg-white even:bg-slate-50 hover:bg-emerald-100">
                            <th class="text-left">Title</th>
                            <th class="text-left">Male</th>
                            <th class="text-left">Female</th>
                            <th class="text-left">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="odd:bg-white even:bg-slate-50 hover:bg-emerald-100">
                            <td>Labor Force</td>
                            <td>{{ $laborForce['males'] }}</td>
                            <td>{{ $laborForce['females'] }}</td>
                            <td>{{ $laborForce['total'] }}</td>
                        </tr>
                        <tr class="odd:bg-white even:bg-slate-50 hover:bg-emerald-100">
                            <td>Unemployed</td>
                            <td>{{ $unemployed['males'] }}</td>
                            <td>{{ $unemployed['females'] }}</td>
                            <td>{{ $unemployed['total'] }}</td>
                        </tr>
                        <tr class="odd:bg-white even:bg-slate-50 hover:bg-emerald-100">
                            <td>Out of School Youth</td>
                            <td>{{ $outOfSchoolYouth['males'] }}</td>
                            <td>{{ $outOfSchoolYouth['females'] }}</td>
                            <td>{{ $outOfSchoolYouth['total'] }}</td>
                        </tr>
                        <tr class="odd:bg-white even:bg-slate-50 hover:bg-emerald-100">
                            <td>Out of School Children</td>
                            <td>{{ $outOfSchoolChildren['males'] }}</td>
                            <td>{{ $outOfSchoolChildren['females'] }}</td>
                            <td>{{ $outOfSchoolChildren['total'] }}</td>
                        </tr>
                        <tr class="odd:bg-white even:bg-slate-50 hover:bg-emerald-100">
                            <td>Persons with Disability</td>
                            <td>{{ $personsWithDisability['males'] }}</td>
                            <td>{{ $personsWithDisability['females'] }}</td>
                            <td>{{ $personsWithDisability['total'] }}</td>
                        </tr>
                        <tr class="odd:bg-white even:bg-slate-50 hover:bg-emerald-100">
                            <td>Overseas Filipino Worker</td>
                            <td>{{ $overseasFilipinoWorker['males'] }}</td>
                            <td>{{ $overseasFilipinoWorker['females'] }}</td>
                            <td>{{ $overseasFilipinoWorker['total'] }}</td>
                        </tr>
                        <tr class="odd:bg-white even:bg-slate-50 hover:bg-emerald-100">
                            <td>Solo Parent</td>
                            <td>{{ $soloParent['males'] }}</td>
                            <td>{{ $soloParent['females'] }}</td>
                            <td>{{ $soloParent['total'] }}</td>
                        </tr>
                        <tr class="odd:bg-white even:bg-slate-50 hover:bg-emerald-100">
                            <td>Indigenous People</td>
                            <td>{{ $indigenousPeople['males'] }}</td>
                            <td>{{ $indigenousPeople['females'] }}</td>
                            <td>{{ $indigenousPeople['total'] }}</td>
                        </tr>
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</x-app-layout>