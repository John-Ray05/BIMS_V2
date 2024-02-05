<x-app-layout>
    {{-- Header or Page Title --}}
    <x-slot name="header">
        <h1 class="font-bold text-4xl text-gray-800 leading-tight pb-6">
            {{ __('Edit Complaint Information') }}
        </h1>
    </x-slot>
    @auth
    <form method="POST" action="{{ route('complaints.update', $complaint) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="m-5 text-right">
            <x-primary-button type="submit">Save</x-primary-button>
        </div>
        <div class="grid grid-cols-1 bg-white p-5 border rounded-md">
            <div class="m-5">
                <label for="title">Title:</label>
                <x-input type="text" id="title" name="title" value="{{ old('title', $complaint->title) }}" required></x-input>
            </div>
            <div class="form-group m-5">
                <label for="type_of_complaint">Type of Complaint:</label>
                <select name="type_of_complaint" id="type_of_complaint" class="form-control w-full p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-emerald-500 focus:border-emerald-500" required>
                    @foreach($type_of_complaints as $type)
                    <option value="{{ $type }}" {{ old('type_of_complaint', $complaint->type_of_complaint) == $type ? 'selected' : '' }}>{{ $type }}</option>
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
                        <input list="residents" value="{{ $complaint->complainant }}" name="complainant" id="complainant" class="form-control w-full p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-emerald-500 focus:border-emerald-500" required>
                        <datalist id="residents">
                            <option value="" disabled>Select a Resident</option>
                            @foreach ($residents as $resident)
                            <option value="{{ $resident->getFullName() }}"></option>
                            @endforeach
                        </datalist>
                    </div>

                    <div class="form-group m-5">
                        <label for="complainant_address">Complainant Address:</label>
                        <x-input type="text" value="{{ old('complainant_address', $complaint->complainant_address) }}" class="form-control {{ $errors->has('complainant_address') ? 'is-invalid' : '' }}" id="complainant_address" name="complainant_address" required></x-input>
                        @if ($errors->has('complainant_address'))
                        <div class="invalid-feedback text-red-500">
                            {{ $errors->first('complainant_address') }}
                        </div>
                        @endif
                    </div>
                </div>
                <div>
                    <div class="form-group m-5">
                        <label for="assailant_id">Assailant Name:</label>
                        <input list="residents" value="{{ $complaint->assailant }}" name="assailant" id="assailant" class="form-control w-full p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-emerald-500 focus:border-emerald-500" required>
                        <datalist id="residents">
                            <option value="" disabled>Select a Resident</option>
                            @foreach ($residents as $resident)
                            <option value="{{ $resident->getFullName() }}"></option>
                            @endforeach
                        </datalist>
                    </div>

                    <div class="form-group m-5">
                        <label for="assailant_address">Assailant Address:</label>
                        <x-input type="text" value="{{ old('assailant_address', $complaint->assailant_address) }}" class="form-control {{ $errors->has('assailant_address') ? 'is-invalid' : '' }}" id="assailant_address" name="assailant_address" required></x-input>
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
                <x-input type="text" value="{{ old('incident_location', $complaint->incident_location) }}" class="form-control {{ $errors->has('incident_location') ? 'is-invalid' : '' }}" id="incident_location" name="incident_location" required></x-input>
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
                <textarea class="w-full p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-emerald-500 focus:border-emerald-500 form-control {{ $errors->has('report_description') ? 'is-invalid' : '' }}" id="report_description" name="report_description" required>{{ old('report_description', $complaint->report_description) }}</textarea>
                @if ($errors->has('report_description'))
                <div class="invalid-feedback text-red-500">
                    {{ $errors->first('report_description') }}
                </div>
                @endif
            </div>

            <div class="form-group m-5">
                <label for="action_taken">Action Taken:</label>
                <textarea class="w-full p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-emerald-500 focus:border-emerald-500 form-control {{ $errors->has('action_taken') ? 'is-invalid' : '' }}" id="action_taken" name="action_taken" required>{{ old('action_taken', $complaint->action_taken) }}</textarea>
                @if ($errors->has('action_taken'))
                <div class="invalid-feedback text-red-500">
                    {{ $errors->first('action_taken') }}
                </div>
                @endif
            </div>
        </div>
        <div class="grid grid-cols-1">
            <div class="form-group m-5">
                <img src="{{ asset('complaints/' . $complaint->complaint_photo) }}" class="p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-emerald-500 focus:border-emerald-500" alt="Complaint Photo" width="400px" height="400px">
            </div>
            <div class="form-group m-5">
                <label for="complaint_photo" class="text-lg font-bold">Upload complaint photo:</label>
                <input type="file" name="complaint_photo" id="complaint_photo" class="inline-flex items-center my-1 p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-emerald-500 focus:border-emerald-500">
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