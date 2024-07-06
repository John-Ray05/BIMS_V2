<x-app-layout>
    {{-- Header or Page Title --}}
    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-800 leading-tight pb-6">
            {{ __('Edit Barangay Project or Report') }}
        </h2>
        <div class="text-right custom-sm:pt-20 custom-sm:pb-2 custom-sm1:pt-6">
            <a onclick="history.back()"><x-blue-button>Back</x-blue-button></a>
        </div>
    </x-slot>
    @auth
    <form method="POST" action="{{ route('projects.update', $project) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="mb-5 text-right">
            <x-blue-button type="submit">Update Project</x-blue-button>
        </div>
        <div class="grid grid-cols-2 gap-4 bg-white p-5 border rounded-md">
            <div>
                <label for="title" class="text-sm text-slate-700">Title:</label>
                <x-input type="text" id="title" name="title" value="{{ old('title',$project->title) }}" required>
                </x-input>
            </div>
            <div>
                <label for="description" class="text-sm text-slate-700">Description:</label>
                <x-input type="text" class="form-control" id="description" name="description" value="{{ old('description', $project->description) }}"
                    container="w-80" required></x-input>
            </div>
            <div>
                <label for="time_start" class="text-sm text-slate-700">Start Time of the Project:</label>
                <x-input type="time" class="form-control" id="time_start" name="time_start" value="{{ old('time_start', $project->time_start) }}"
                    container="w-80" required></x-input>
            </div>
            <div>
                <label for="time_end" class="text-sm text-slate-700">End Time of the Project:</label>
                <x-input type="time" class="form-control" id="time_end" name="time_end" value="{{  old('time_end', $project->time_end) }}"
                    container="w-80" required></x-input>
            </div>
            <div>
                <label for="project_start_date" class="text-sm text-slate-700">Project Start Date:</label>
                <x-input type="date" class="form-control" id="project_start_date" name="project_start_date" value="{{ old('project_start', $project->project_start_date) }}"
                    container="w-80" required></x-input>
            </div>
            <div>
                <label for="project_end_date" class="text-sm text-slate-700">Project End Date:</label>
                <x-input type="date" class="form-control" id="project_end_date" name="project_end_date" value="{{ old('project_end_date', $project->project_end_date) }}"
                    container="w-80" required></x-input>
            </div>
            
            <div class="grid grid-cols-1">
                <div class="form-group">
                    <label class="text-sm text-slate-700">Project Photo:</label>
                    <img src="{{ asset('projects/' . $project->image) }}" class="p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-red-500 focus:border-red-500" alt="Complaint Photo" width="400px" height="400px">
                </div>
                <div class="form-group mt-3">
                    <label for="image" class="text-lg font-bold">Upload New Project Photo:</label>
                    <input type="file" name="image" id="image" class="inline-flex items-center my-1 p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-red-500 focus:border-red-500">
                    @if ($errors->has('image'))
                    <div class="invalid-feedback text-red-500">
                        {{ $errors->first('image') }}
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </form>
    @endauth
</x-app-layout>
