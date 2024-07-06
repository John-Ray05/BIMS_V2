<x-app-layout>
    {{-- Header or Page Title --}}
    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-800 leading-tight pb-6">
            {{ __('Generate a project') }}
        </h2>
        <div class="text-right custom-sm:pt-20 custom-sm:pb-2 custom-sm1:pt-6">
            <a onclick="history.back()"><x-blue-button>Back</x-blue-button></a>
        </div>
    </x-slot>

    @include('components.alerts')

    <form class="h-screen" method="POST" action="{{ route('projects.update', $project->id) }}">
        <div class="mb-5 text-right">
            <x-blue-button type="button" id="generate">Generate PDF</x-blue-button>
        </div>
        @csrf
        @method('PUT')
        <div class="grid grid-cols-3 gap-4 h-full bg-white p-5 border rounded-md">
            <div class="cols-span-1">
                <div class="my-3">
                    <label for="title" class="text-sm text-slate-700">Title:</label>
                    <x-input type="text" id="title" name="title" value="{{ old('title', $project->title) }}"
                        required>
                    </x-input>
                </div>

                <div class="my-3 grid">
                    <label for="description" class="text-sm text-slate-700">Description:</label>
                    <x-input type="text" class="form-control" id="description" name="description"
                        value="{{ old('description', $project->description) }}" container="w-80" required>
                    </x-input>
                </div>

                <div class="my-3 flex flex-col">
                    <label for="project_start_date" class="text-sm text-slate-700">Project Start Date:</label>
                    <x-input type="date" class="form-control" id="project_start_date" name="project_start_date"
                        value="{{ old('project_start', $project->project_start_date) }}" container="w-80" required>
                    </x-input>
                </div>

                <div class="my-3">
                    <label for="project_end_date" class="text-sm text-slate-700">Project End Date:</label>
                    <x-input type="date" class="form-control" id="project_end_date" name="project_end_date"
                        value="{{ old('project_end_date', $project->project_end_date) }}" container="w-80" required>
                    </x-input>
                </div>

                <div class="my-3">
                    <label for="time_start" class="text-sm text-slate-700">Start Time of the Project:</label>
                    <x-input type="time" class="form-control" id="time_start" name="time_start"
                        value="{{ old('time_start', $project->time_start) }}" container="w-80" required></x-input>
                </div>

                <div class="my-3">
                    <label for="time_end" class="text-sm text-slate-700">End Time of the Project:</label>
                    <x-input type="time" class="form-control" id="time_end" name="time_end"
                        value="{{ old('time_end', $project->time_end) }}" container="w-80" required></x-input>
                </div>

                <div class="form-group">
                    <label>Project Photo:</label>
                    <img src="{{ asset('projects/' . $project->image) }}"
                        class="p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-red-500 focus:border-red-500"
                        alt="Project Photo" width="400px" height="400px">
                </div>
                <div class="form-group mt-3">
                    <label for="image" class="text-lg font-bold">Upload New Project Photo:</label>
                    <input type="file" name="image" id="image"
                        class="inline-flex items-center my-1 p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-red-500 focus:border-red-500">
                    @if ($errors->has('image'))
                        <div class="invalid-feedback text-red-500">
                            {{ $errors->first('image') }}
                        </div>
                    @endif
                </div>

                <x-blue-button type="submit"
                    class="items-center my-5 justify-self-end justify-center text-center px-4 py-2 w-full h-10 bg-red-400 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:bg-red-700 active:bg-red-900 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150">Update
                    PDF</x-blue-button>
            </div>

            <div class="m-6 col-span-2 h-full">
                <iframe id="preview" src="{{ route('generate', ['type' => 'project', 'id' => $project->id]) }}"
                    width="100%" height="100%"></iframe>
            </div>
        </div>
    </form>


    @section('scripts')
        document.getElementById('generate').addEventListener('click', function() {
        window.location.href = "{{ route('download', ['type' => 'project', 'id' => $project->id]) }}";
        });
    @endsection
</x-app-layout>
