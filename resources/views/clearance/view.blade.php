<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-4xl text-gray-800 leading-tight pb-6">
            {{ __('Generate a Clearance') }}
        </h2>
        <div class="text-right custom-sm:pt-20 custom-sm:pb-2 custom-sm1:pt-6">
            <a onclick="history.back()"><x-blue-button>Back</x-blue-button></a>
        </div>
    </x-slot>

    @include('components.alerts')

    <form class="h-screen" method="POST" action="{{ route('clearance.update', $clearance->id) }}">
        <div class="mb-5 text-right">
            <x-blue-button type="button" id="generate">Generate PDF</x-blue-button>
        </div>

        @csrf
        @method('PUT')
        <div class="grid grid-cols-3 gap-4 bg-white p-5 pb-14 border rounded-md">
            <div class="cols-span-1">
                <div class="my-3">
                    <label for="first_name">First Name:</label>
                    <x-input type="text" id="first_name" name="first_name"
                        value="{{ old('first_name', $resident->first_name) }}" required></x-input>
                </div>
                <div class="my-3">
                    <label for="middle_name">Middle Name:</label>
                    <x-input type="text" id="middle_name" name="middle_name"
                        value="{{ old('middle_name', $resident->middle_name) }}" required></x-input>
                </div>
                <div class="my-3">
                    <label for="last_name">Last Name:</label>
                    <x-input type="text" id="last_name" name="last_name"
                        value="{{ old('last_name', $resident->last_name) }}" required></x-input>
                </div>

                {{-- <div class="my-3">
                    <label for="type_of_clearance">Type of Clearance:</label>
                    <x-input type="text" id="type_of_clearance" name="type_of_clearance"
                        value="{{ old('type_of_clearance', $clearance->getClearanceType()) }}" required></x-input>
                </div> --}}

                <div class="my-3">
                    <label for="birthdate">Date of Birth:</label>
                    <x-input type="date" id="birthdate" name="birthdate"
                        value="{{ old('birthdate', $resident->birthdate) }}" required></x-input>
                </div>

                <div class="my-3">
                    <label for="civil_status" class="text-sm text-slate-700">Civil Status</label>
                    <select name="civil_status" id="civil_status" class="inline-flex items-center  p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-blue-500 focus:border-blue-500 w-full">
                        @if ($resident->civil_status == 'single')
                        <option value="single" selected>Single</option>
                        <option value="married">Married</option>
                        <option value="widowed">Widowed</option>
                        <option value="separated">Separated</option>
                        <option value="divorced">Divorced</option>
                        @elseif($resident->civil_status == 'married')
                        <option value="single">Single</option>
                        <option value="married" selected>Married</option>
                        <option value="widowed">Widowed</option>
                        <option value="separated">Separated</option>
                        <option value="divorced">Divorced</option>
                        @elseif($resident->civil_status == 'widowed')
                        <option value="single">Single</option>
                        <option value="married">Married</option>
                        <option value="widowed" selected>Widowed</option>
                        <option value="separated">Separated</option>
                        <option value="divorced">Divorced</option>
                        @elseif($resident->civil_status == 'separated')
                        <option value="single">Single</option>
                        <option value="married">Married</option>
                        <option value="widowed">Widowed</option>
                        <option value="separated" selected>Separated</option>
                        <option value="divorced">Divorced</option>
                        @elseif($resident->civil_status == 'divorced')
                        <option value="single">Single</option>
                        <option value="married">Married</option>
                        <option value="widowed">Widowed</option>
                        <option value="separated">Separated</option>
                        <option value="divorced" selected>Divorced</option>
                        @endif
                    </select>
                </div>

                <div class="my-3">
                    <label for="sex" class="text-sm text-slate-700">Gender</label>
                    <select name="sex" id="sex" class="inline-flex items-center  p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-blue-500 focus:border-blue-500 w-full">
                        @if ($resident->sex == 'Male')
                        <option value="Male" selected>Male</option>
                        <option value="Female">Female</option>
                        @else
                        <option value="Male">Male</option>
                        <option value="Female" selected>Female</option>
                        @endif
                    </select>
                </div>

                <div class="my-3">
                    <label for="date_requested">Date Requested:</label>
                    <x-input type="text" id="date_requested" name="date_requested"
                        value="{{ old('date_requested', $clearance->getDateRequested()) }}" disabled required></x-input>
                </div>

                {{-- <div class="my-3">
                    <label for="years_of_residency">Years of residency:</label>
                    <x-input type="text" id="years_of_residency" name="years_of_residency"
                        value="{{ old('years_of_residency', $clearance->years_of_residency) }}" required></x-input>
                </div> --}}

                <div class="my-3 flex flex-col">
                    <label for="purpose">Purpose of Request:</label>
                    <textarea id="purpose" name="purpose"
                        class="w-full h-36 p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-blue-500 focus:border-blue-500">{{ old('purpose', $clearance->getPurpose()) }}</textarea>
                </div>

                <x-blue-button type="submit"
                    class="items-center my-5 justify-self-end justify-center text-center px-4 py-2 w-full h-10 bg-blue-400 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">Update
                    PDF</x-blue-button>
            </div>

            <div class="m-6 col-span-2 h-full">
                <iframe id="preview" src="{{ route('generate', ['type' => 'clearance', 'id' => $id]) }}"
                    width="100%" height="100%"></iframe>
            </div>

        </div>
    </form>


    <script>
        document.getElementById('generate').addEventListener('click', function() {
        window.location.href = "{{ route('download', ['type' => 'clearance', 'id' => $id]) }}";
        });
    </script>

</x-app-layout>
