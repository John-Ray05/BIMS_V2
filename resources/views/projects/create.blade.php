<x-app-layout>
    {{-- Header or Page Title --}}
    <x-slot name="header">
        <h2 class="font-bold text-4xl text-gray-800 leading-tight pb-6">
            {{ __('Create a Barangay Project or Report') }}
        </h2>
        <div class="text-right custom-sm:pt-20 custom-sm:pb-2 custom-sm1:pt-6">
            <a onclick="history.back()"><x-blue-button>Back</x-blue-button></a>
        </div>
    </x-slot>
@auth
    <form action="{{ route('projects.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="grid grid-cols-2 gap-4 bg-white p-5 border rounded-md">
            <div>
                <label for="title" class="text-sm text-slate-700">Title:</label>
                <x-input type="text" id="title" name="title" value="{{ old('title') }}" required>
                </x-input>
            </div>
            <div>
                <label for="description" class="text-sm text-slate-700">Description:</label>
                <x-input type="text" class="form-control" id="description" name="description" value="{{ old('description') }}"
                    container="w-80" required></x-input>
            </div>
            <div>
                <label for="time_start" class="text-sm text-slate-700">Start Time of the Project:</label>
                <x-input type="time" class="form-control" id="time_start" name="time_start" value="{{ old('time_start') }}"
                    container="w-80" required></x-input>
            </div>
            <div>
                <label for="time_end" class="text-sm text-slate-700">End Time of the Project:</label>
                <x-input type="time" class="form-control" id="time_end" name="time_end" value="{{ old('time_end') }}"
                    container="w-80" required></x-input>
            </div>
            <div>
                <label for="project_start_date" class="text-sm text-slate-700">Project Start Date:</label>
                <x-input type="date" class="form-control" id="project_start_date" name="project_start_date" value="{{ old('project_start_date') }}"
                    container="w-80" required></x-input>
            </div>
            <div>
                <label for="project_end_date" class="text-sm text-slate-700">Project End Date:</label>
                <x-input type="date" class="form-control" id="project_end_date" name="project_end_date" value="{{ old('project_end_date') }}"
                    container="w-80" required></x-input>
            </div>
            <div class="grid">
                <label for="image" class="text-lg font-bold">Upload Project Photo:</label>
                <input type="file" name="image" id="image" required class="inline-flex items-center my-1 p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-blue-500 focus:border-blue-500">
                @if ($errors->has('image'))
                <div class="invalid-feedback text-blue-500">
                    {{ $errors->first('image') }}
                </div>
                @endif
            </div>
        </div>
        <div class="m-5 text-right">
            <x-blue-button type="submit" class="items-center my-5 justify-self-end justify-center text-center px-4 py-2 w-40 h-10 bg-blue-400 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">Save</x-blue-button>
        </div>
    </form>
    @endauth
</x-app-layout>
