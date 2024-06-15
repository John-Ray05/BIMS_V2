<x-app-layout>
    {{-- Header or Page Title --}}
    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-800 leading-tight pb-6">
            {{ __('Resident\'s Profile') }}
        </h2>
    </x-slot>
    {{-- Content --}}
    <div>
        {{-- Resident Profile --}}
        <div class="grid grid-flow-row gap-3">
            <div class="h-fit flex items-center space-x-4">
                <img  src="{{ asset('profile/' . $resident->avatar) ?? "https://placehold.co/150" }}"  type="file" name="avatar" id="avatar" value="{{ old('avatar') }}" alt="Profile Picture" class="rounded-full" style="height: 150px; width: 150px;">
                <div>
                    <div class="font-bold text-lg">
                        {{ $resident->first_name }}
                        <span class="italic">"{{ $resident->nickname }}"</span>
                        {{ $resident->middle_name }}
                        {{ $resident->last_name }}
                        {{ $resident->extension_name }}
                    </div>
                    <div>
                        {{ $resident->religion }}
                    </div>
                </div>
            </div>
            <div class="grid grid-cols-3">
                <x-disabled-input label="Gender" container="w-80">{{ $resident->sex }}</x-disabled-input>
                <x-disabled-input label="Birthdate" container="w-80">{{ $resident->birthdate }}</x-disabled-input>
                <x-disabled-input label="Birthplace" container="w-80">{{ $resident->birthplace }}</x-disabled-input>
            </div>
            <div class="grid grid-cols-3">
                <x-disabled-input label="Contact Number" container="w-80">{{ $resident->contact_num }}
                </x-disabled-input>
                <x-disabled-input label="Civil Status" container="w-80 capitalize">{{ $resident->civil_status }}
                </x-disabled-input>
                <x-disabled-input label="Religion" container="w-80">{{ $resident->religion }}</x-disabled-input>
            </div>
            <div>
                <x-disabled-input label="Address" container="w-full">{{ $resident->address }}</x-disabled-input>
            </div>
            <div class="grid grid-cols-3">
                <x-disabled-input label="Voter Status" container="w-80">
                    @if ($resident->is_voter == 1)
                        Voter
                    @elseif ($resident->is_voter == 0)
                        Not Voter
                    @else
                        None-locale-voter
                    @endif
                </x-disabled-input>                
                {{-- searches household according to household_id --}}
                <x-disabled-input label="Household" container="w-80">
                    @if ($resident->household_id)
                        @php
                            $household = App\Models\Household::find($resident->household_id);
                        @endphp
                        @if ($household)
                            {{ $household->household_surname }}
                        @endif
                    @endif
                </x-disabled-input>
            </div>
        </div>
        {{-- Sector Section
            displays checked & disabled box if true; disbled only if false
            --}}
        <div>
            <h1 class="py-3 font-bold">Sector</h1>
            <div class="grid grid-cols-2">
                <div>
                    <div>
                        @if ($resident->is_labor_force)
                            <input type="checkbox" class="appearance-none checked:bg-red-500 rounded-sm" checked
                                disabled /> Labor Force
                        @else
                            <input type="checkbox" class="appearance-none checked:bg-red-500 rounded-sm" disabled />
                            Labor Force
                        @endif
                    </div>
                    <div>
                        @if ($resident->is_unemployed)
                            <input type="checkbox" class="appearance-none checked:bg-red-500 rounded-sm" checked
                                disabled /> Unemployed
                        @else
                            <input type="checkbox" class="appearance-none checked:bg-red-500 rounded-sm" disabled />
                            Unemployed
                        @endif
                    </div>
                    <div>
                        @if ($resident->is_out_of_school_youth)
                            <input type="checkbox" class="appearance-none checked:bg-red-500 rounded-sm" checked
                                disabled /> Out-of-School Youth (OSY)
                        @else
                            <input type="checkbox" class="appearance-none checked:bg-red-500 rounded-sm" disabled />
                            Out-of-School Youth (OSY)
                        @endif
                    </div>
                    <div>
                        @if ($resident->is_out_of_school_children)
                            <input type="checkbox" class="appearance-none checked:bg-red-500 rounded-sm" checked
                                disabled /> Out-of-School Children (OSC)
                        @else
                            <input type="checkbox" class="appearance-none checked:bg-red-500 rounded-sm" disabled />
                            Out-of-School Youth (OSY)
                        @endif
                    </div>
                </div>
                <div>
                    <div>
                        @if ($resident->is_person_with_disability)
                            <input type="checkbox" class="appearance-none checked:bg-red-500 rounded-sm" checked
                                disabled /> Person with Disability
                        @else
                            <input type="checkbox" class="appearance-none checked:bg-red-500 rounded-sm" disabled />
                            Person with Disability
                        @endif
                    </div>
                    <div>
                        @if ($resident->is_overseas_filipino_worker)
                            <input type="checkbox" class="appearance-none checked:bg-red-500 rounded-sm" checked
                                disabled /> Overseas Filipino Workers (OFW)
                        @else
                            <input type="checkbox" class="appearance-none checked:bg-red-500 rounded-sm" disabled />
                            Overseas Filipino Workers (OFW)
                        @endif
                    </div>
                    <div>
                        @if ($resident->is_solo_parent)
                            <input type="checkbox" class="appearance-none checked:bg-red-500 rounded-sm" checked
                                disabled /> Solo Parent
                        @else
                            <input type="checkbox" class="appearance-none checked:bg-red-500 rounded-sm" disabled />
                            Solo Parent
                        @endif
                    </div>
                    <div>
                        @if ($resident->is_indigenous_people)
                            <input type="checkbox" class="appearance-none checked:bg-red-500 rounded-sm" checked
                                disabled /> Indigenous People (IP)
                        @else
                            <input type="checkbox" class="appearance-none checked:bg-red-500 rounded-sm" disabled />
                            Indigenous People (IP)
                        @endif
                    </div>
                </div>
            </div>
        </div>
        {{-- Medical Profile Section --}}
        <div>
            <h1 class="py-3 font-bold">Medical Profile</h1>
            <div class="grid grid-cols-2">
                <div>
                    {{-- @if ($conditions)
                        @foreach ($conditions as $condition)
                        <div>
                            <input type="checkbox" class="appearance-none checked:bg-red-500 rounded-sm" checked disabled />
                            {{ $condition->condition_name }}
                        </div>
                        @endforeach
                    @endif --}}
                    {{-- @if ($medicalProfile) {
                        @foreach ($medicalProfile->medicalConditions as $medicalCondition) {
                            <input type="checkbox" class="appearance-none checked:bg-red-500 rounded-sm" checked disabled />
                            {{ $medicalCondition->condition_name }}
                        }
                        @endforeach
                    }
                    @endif --}}
                </div>
            </div>
        </div>
    </div>

</x-app-layout>
