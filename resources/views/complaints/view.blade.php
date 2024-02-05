<x-app-layout>
    {{-- Header or Page Title --}}
    <x-slot name="header">
        <h1 class="font-bold text-4xl text-gray-800 leading-tight pb-6">
            {{ __('Complaint Information') }}
        </h1>
    </x-slot>

    <div class="m-5 text-right">
        <x-primary-button id="edit-complaint">Edit Complaint</x-primary-button>
    </div>
    @auth
    <form method="POST" action="{{ route('complaints.update', $complaint->id) }}" class="bg-white p-5 border rounded-md">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 ">
            <div class="m-5">
                <label for="title">Title:</label>
                <x-input type="text" id="title" name="title" value="{{ old('title', $complaint->title) }}" disabled></x-input>
            </div>

            <div class="form-group m-5">
                <label for="type_of_complaint">Type of Complaint:</label>
                <x-input type="text" value="{{ old('type_of_complaint', $complaint->type_of_complaint) }}" class="form-control {{ $errors->has('type_of_complaint') ? 'is-invalid' : '' }}" id="type_of_complaint" name="type_of_complaint" disabled></x-input>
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
                        <x-input type="text" id="complainant" name="complainant" value="{{ old('complainant', $complaint->complainant) }}" disabled></x-input>
                    </div>

                    <div class="form-group m-5">
                        <label for="complainant_address">Complainant Address:</label>
                        <x-input type="text" value="{{ old('complainant_address', $complaint->complainant_address) }}" class="form-control {{ $errors->has('complainant_address') ? 'is-invalid' : '' }}" id="complainant_address" name="complainant_address" disabled></x-input>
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
                        <x-input type="text" id="assailant_id" name="assailant" value="{{ old('assailant', $complaint->assailant) }}" disabled></x-input>
                    </div>

                    <div class="form-group m-5">
                        <label for="assailant_address">Assailant Address:</label>
                        <x-input type="text" value="{{ old('assailant_address', $complaint->assailant_address) }}" class="form-control {{ $errors->has('assailant_address') ? 'is-invalid' : '' }}" id="assailant_address" name="assailant_address" disabled></x-input>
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
                <x-input type="text" value="{{ old('incident_location', $complaint->incident_location) }}" class="form-control {{ $errors->has('incident_location') ? 'is-invalid' : '' }}" id="incident_location" name="incident_location" disabled></x-input>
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
                <textarea class="w-full p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-emerald-500 focus:border-emerald-500 form-control {{ $errors->has('report_description') ? 'is-invalid' : '' }}" id="report_description" name="report_description" disabled>{{ old('report_description', $complaint->report_description) }}</textarea>
                @if ($errors->has('report_description'))
                <div class="invalid-feedback text-red-500">
                    {{ $errors->first('report_description') }}
                </div>
                @endif
            </div>

            <div class="form-group m-5">
                <label for="action_taken">Action Taken:</label>
                <textarea class="w-full p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-emerald-500 focus:border-emerald-500 form-control {{ $errors->has('action_taken') ? 'is-invalid' : '' }}" id="action_taken" name="action_taken" disabled>{{ old('action_taken', $complaint->action_taken) }}</textarea>
                @if ($errors->has('action_taken'))
                <div class="invalid-feedback text-red-500">
                    {{ $errors->first('action_taken') }}
                </div>
                @endif
            </div>

            <div class="form-group m-5">
                <label>Complaint Photo:</label>
                <img src="{{ asset('complaints/' . $complaint->complaint_photo) }}" class="p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-emerald-500 focus:border-emerald-500" alt="Complaint Photo" width="400px" height="400px">
            </div>
        </div>
    </form>
    @endauth

    <script>
        document.getElementById('edit-complaint').addEventListener('click', function() {
            window.location.href = "{{ route('complaints.edit', $complaint->id) }}";
        });
    </script>

</x-app-layout>