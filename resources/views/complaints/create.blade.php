<x-app-layout>
    {{-- Header or Page Title --}}

    <head>
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    </head>
    <x-slot name="header">
        <h1 class="font-bold text-4xl text-gray-800 leading-tight pb-6">
            {{ __('Create New Complaint') }}
        </h1>
    </x-slot>
    @auth
    <form method="POST" action="{{ route('complaints.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="m-5 text-right">
            <x-primary-button type="submit">Create Complaint</x-primary-button>
        </div>
        <div class="grid grid-cols-1 bg-white p-5 border rounded-md">
            <div class="m-5">
                <label for="title">Title:</label>
                <x-input type="text" id="title" name="title" value="{{ old('title') }}" required></x-input>
            </div>

            <div class="form-group m-5">
                <label for="type_of_complaint">Type of Complaint:</label>
                <select name="type_of_complaint" id="type_of_complaint" class="form-control w-full p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-emerald-500 focus:border-emerald-500" required>
                    <option value="" disabled selected>Select Type of Complaint</option>
                    @foreach ($type_of_complaints as $complaint)
                    <option value="{{ $complaint }}">{{ $complaint }}</option>
                    @endforeach
                </select>
                @if ($errors->has('type_of_complaint'))
                <div class="invalid-feedback text-red-500">
                    {{ $errors->first('type_of_complaint') }}
                </div>
                @endif
            </div>

            <div class="grid grid-cols-2">
                <div>
                    <div class="form-group m-5">
                        <label for="complainant">Complainant Name:</label>
                        <input list="residents" name="complainant" id="complainant" class="form-control w-full p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-emerald-500 focus:border-emerald-500" required>
                        <datalist id="residents">
                            <option value="" disabled>Select a Resident</option>
                            @foreach ($residents as $resident)
                            <option value="{{ $resident->getFullName() }}"></option>
                            @endforeach
                        </datalist>
                        @if ($errors->has('complainant'))
                        <div class="invalid-feedback text-red-500">
                            {{ $errors->first('complainant') }}
                        </div>
                        @endif
                    </div>

                    <div class="form-group m-5">
                        <label for="complainant_address">Complainant Address:</label>
                        <x-input type="text" class="form-control {{ $errors->has('complainant_address') ? 'is-invalid' : '' }}" id="complainant_address" name="complainant_address" required></x-input>
                        @if ($errors->has('complainant_address'))
                        <div class="invalid-feedback text-red-500">
                            {{ $errors->first('complainant_address') }}
                        </div>
                        @endif
                    </div>
                </div>

                <div>
                    <div class="form-group m-5">
                        <label for="assailant">Assailant Name:</label>
                        <input list="residents" name="assailant" id="assailant" class="form-control w-full p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-emerald-500 focus:border-emerald-500" required>
                        <datalist id="residents">
                            <option value="" disabled>Select a Resident</option>
                            @foreach ($residents as $resident)
                            <option value="{{ $resident->getFullName() }}"></option>
                            @endforeach
                        </datalist>
                        @if ($errors->has('assailant'))
                        <div class="invalid-feedback text-red-500">
                            {{ $errors->first('assailant') }}
                        </div>
                        @endif
                    </div>

                    <div class="form-group m-5">
                        <label for="assailant_address">Assailant Address:</label>
                        <x-input type="text" class="form-control {{ $errors->has('assailant_address') ? 'is-invalid' : '' }}" id="assailant_address" name="assailant_address" required></x-input>
                        @if ($errors->has('assailant_address'))
                        <div class="invalid-feedback text-red-500">
                            {{ $errors->first('assailant_address') }}
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="grid grid-cols-1">

            <div class="form-group m-5">
                <label for="incident_location">Location of Incident/Complaint:</label>
                <x-input type="text" class="form-control {{ $errors->has('incident_location') ? 'is-invalid' : '' }}" id="incident_location" name="incident_location" required></x-input>
                @if ($errors->has('incident_location'))
                <div class="invalid-feedback text-red-500">
                    {{ $errors->first('incident_location') }}
                </div>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-2">
            <div class="form-group m-5">
                <label for="report_description">Report Description:</label>
                <textarea class=" w-full p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-emerald-500 focus:border-emerald-500 form-control {{ $errors->has('report_description') ? 'is-invalid' : '' }}" id="report_description" name="report_description" required></textarea>
                @if ($errors->has('report_description'))
                <div class="invalid-feedback text-red-500">
                    {{ $errors->first('report_description') }}
                </div>
                @endif
            </div>

            <div class="form-group m-5">
                <label for="action_taken">Action Taken:</label>
                <textarea class=" w-full p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-emerald-500 focus:border-emerald-500 form-control {{ $errors->has('action_taken') ? 'is-invalid' : '' }}" id="action_taken" name="action_taken" required></textarea>
                @if ($errors->has('action_taken'))
                <div class="invalid-feedback text-red-500">
                    {{ $errors->first('action_taken') }}
                </div>
                @endif
            </div>

            <div class="form-group m-5">
                <label for="complaint_photo" class="text-lg font-bold">Upload complaint photo:</label>
                <input type="file" name="complaint_photo" id="complaint_photo" required class="inline-flex items-center my-1 p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-emerald-500 focus:border-emerald-500">
                @if ($errors->has('complaint_photo'))
                <div class="invalid-feedback text-red-500">
                    {{ $errors->first('complaint_photo') }}
                </div>
                @endif
            </div>
        </div>
    </form>
    @endauth
</x-app-layout>