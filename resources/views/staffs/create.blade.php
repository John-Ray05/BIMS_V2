<x-app-layout>
    {{-- Header or Page Title --}}
    <x-slot name="header">
        <h1 class="font-bold text-4xl text-gray-800 leading-tight pb-6">
            {{ __('Create new Staff') }}
        </h1>
    </x-slot>
    @auth
    <form method="POST" action="{{ route('staffs.store') }}">
        @csrf
        <div class="grid grid-cols-2 bg-white p-5 border rounded-md">
            <div class="m-5">
                <label for="full_name">Full Name:</label>
                <x-input type="text" id="full_name" name="full_name" value="{{ old('full_name') }}" required></x-input>
            </div>

            <div class="form-group m-5">
                <label for="position">Position:</label>
                <x-input type="text" class="form-control {{ $errors->has('position') ? 'is-invalid' : '' }}" id="position" name="position" value="{{ old('position') }}" required></x-input>
                @if ($errors->has('position'))
                <div class="invalid-feedback text-red-500">
                    {{ $errors->first('position') }}
                </div>
                @endif
            </div>

            <div class="form-group m-5">
                <label for="job_description">Job Description:</label>
                <x-input type="text" class="form-control {{ $errors->has('job_description') ? 'is-invalid' : '' }}" id="job_description" name="job_description" required></x-input>
                @if ($errors->has('job_description'))
                <div class="invalid-feedback text-red-500">
                    {{ $errors->first('job_description') }}
                </div>
                @endif
            </div>

            <div class="form-group m-5">
                <label for="date_hired">Date Hired:</label>
                <x-input type="date" class="form-control {{ $errors->has('date_hired') ? 'is-invalid' : '' }}" id="date_hired" name="date_hired" required></x-input>
                @if ($errors->has('date_hired'))
                <div class="invalid-feedback text-red-500">
                    {{ $errors->first('date_hired') }}
                </div>
                @endif
            </div>
        </div>

        <div class="m-5 text-right">
            <x-primary-button type="submit">Create Barangay Staff</x-primary-button>
        </div>

    </form>
    @endauth
</x-app-layout>