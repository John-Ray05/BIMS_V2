<x-app-layout>
    {{-- Header or Page Title --}}
    <x-slot name="header">
        <h2 class="font-bold text-xl sm:text-2xl text-gray-800 leading-tight pb-6">
            {{ __('Resident\'s Profile') }}
        </h2>
        <div class="text-right custom-sm:pt-20 custom-sm:pb-2 custom-sm1:pt-6">
            <a onclick="history.back()"><x-blue-button>Back</x-blue-button></a>
        </div>
    </x-slot>
    {{-- Content --}}
    <div class="px-4 sm:px-6 lg:px-8">
        {{-- Resident Profile --}}
        <div class="grid grid-flow-row gap-3">
            <div class="h-fit flex flex-col sm:flex-row items-center sm:space-x-4 space-y-4 sm:space-y-0">
                <img src="{{ asset('profile/' . $resident->avatar) ?? 'https://placehold.co/150' }}" type="file" name="avatar" id="avatar" value="{{ old('avatar') }}" alt="Profile Picture" class="rounded-full" style="height: 150px; width: 150px;">
                <div class="text-center sm:text-left">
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
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <x-disabled-input label="Gender" container="w-full">{{ $resident->sex }}</x-disabled-input>
                <x-disabled-input label="Birthdate" container="w-full">{{ $resident->birthdate }}</x-disabled-input>
                <x-disabled-input label="Birthplace" container="w-full">{{ $resident->birthplace }}</x-disabled-input>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <x-disabled-input label="Contact Number" container="w-full">{{ $resident->contact_num }}</x-disabled-input>
                <x-disabled-input label="Civil Status" container="w-full capitalize">{{ $resident->civil_status }}</x-disabled-input>
                <x-disabled-input label="Religion" container="w-full">{{ $resident->religion }}</x-disabled-input>
            </div>
            <div>
                <x-disabled-input label="Address" container="w-full">{{ $resident->address }}</x-disabled-input>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <x-disabled-input label="Voter Status" container="w-full">
                    @if ($resident->is_voter == 1)
                        Voter
                    @elseif ($resident->is_voter == 0)
                        Not Voter
                    @else
                        None-locale-voter
                    @endif
                </x-disabled-input>
                <x-disabled-input label="Household" container="w-full">
                    @if ($resident->household)
                        <p>{{ $resident->household->household_surname ?? 'No Surname Found' }}</p>
                    @else
                        <p>No Household Assigned yet</p>
                    @endif
                </x-disabled-input>
                <x-disabled-input label="Family Name" container="w-full">
                    @if ($resident->family)
                        <p>{{ $resident->family->surname }}</p>
                    @else
                        <p>No Family Assigned yet</p>
                    @endif
                </x-disabled-input>
                
            </div>
        </div>
        {{-- Sector Section --}}
        <div>
            <h1 class="py-3 font-bold">Sector</h1>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <div>
                        @if ($resident->is_labor_force)
                            <input type="checkbox" class="appearance-none checked:bg-red-500 rounded-sm" checked disabled /> Labor Force
                        @else
                            <input type="checkbox" class="appearance-none checked:bg-red-500 rounded-sm" disabled /> Labor Force
                        @endif
                    </div>
                    <div>
                        @if ($resident->is_unemployed)
                            <input type="checkbox" class="appearance-none checked:bg-red-500 rounded-sm" checked disabled /> Unemployed
                        @else
                            <input type="checkbox" class="appearance-none checked:bg-red-500 rounded-sm" disabled /> Unemployed
                        @endif
                    </div>
                    <div>
                        @if ($resident->is_out_of_school_youth)
                            <input type="checkbox" class="appearance-none checked:bg-red-500 rounded-sm" checked disabled /> Out-of-School Youth (OSY)
                        @else
                            <input type="checkbox" class="appearance-none checked:bg-red-500 rounded-sm" disabled /> Out-of-School Youth (OSY)
                        @endif
                    </div>
                    <div>
                        @if ($resident->is_out_of_school_children)
                            <input type="checkbox" class="appearance-none checked:bg-red-500 rounded-sm" checked disabled /> Out-of-School Children (OSC)
                        @else
                            <input type="checkbox" class="appearance-none checked:bg-red-500 rounded-sm" disabled /> Out-of-School Children (OSC)
                        @endif
                    </div>
                </div>
                <div>
                    <div>
                        @if ($resident->is_person_with_disability)
                            <input type="checkbox" class="appearance-none checked:bg-red-500 rounded-sm" checked disabled /> Person with Disability
                        @else
                            <input type="checkbox" class="appearance-none checked:bg-red-500 rounded-sm" disabled /> Person with Disability
                        @endif
                    </div>
                    <div>
                        @if ($resident->is_overseas_filipino_worker)
                            <input type="checkbox" class="appearance-none checked:bg-red-500 rounded-sm" checked disabled /> Overseas Filipino Workers (OFW)
                        @else
                            <input type="checkbox" class="appearance-none checked:bg-red-500 rounded-sm" disabled /> Overseas Filipino Workers (OFW)
                        @endif
                    </div>
                    <div>
                        @if ($resident->is_solo_parent)
                            <input type="checkbox" class="appearance-none checked:bg-red-500 rounded-sm" checked disabled /> Solo Parent
                        @else
                            <input type="checkbox" class="appearance-none checked:bg-red-500 rounded-sm" disabled /> Solo Parent
                        @endif
                    </div>
                    <div>
                        @if ($resident->is_indigenous_people)
                            <input type="checkbox" class="appearance-none checked:bg-red-500 rounded-sm" checked disabled /> Indigenous People (IP)
                        @else
                            <input type="checkbox" class="appearance-none checked:bg-red-500 rounded-sm" disabled /> Indigenous People (IP)
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
