<x-app-layout>
    {{-- Header or Page Title --}}
    <x-slot name="header">
        <h2 class="font-bold text-4xl text-gray-800 leading-tight pb-12">
            {{ __('Barangay Projects & Reports') }}
        </h2>
        @if(auth()->user()->hasRole('admin'))
            <div class="text-right">
                <x-blue-button onclick="window.location='{{ route('projects.create') }}'">Create a Project
                </x-blue-button>
            </div>
        @endif
    </x-slot>

    @include('components.alerts')

    {{-- Table & Spacings --}}
    <div>
        <div class="max-w-10xl mx-auto">
            <div class="bg-white border overflow-hidden shadow-sm sm:rounded-lg">
                <div>
                    <h1 class="font-bold p-6">List of Barangay Projects and Reports</h1>
                </div>
                @auth
                    <table class="w-full py-3 table-auto">
                        <thead class="bg-slate-100">
                            <tr>
                                <th class="py-2 px-6 text-left">Title</th>
                                <th class="py-2 text-left">Description</th>
                                <th class="py-2 text-left">Time Started</th>
                                <th class="py-2 text-left">Time Ended</th>
                                <th class="py-2 text-left">Date Started</th>
                                <th class="py-2 text-left">Date Ended</th>
                                @if(auth()->user()->hasRole('admin'))
                                <th class="py-2 text-right">Actions</th>
                                <th></th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($projects as $project)
                                <tr class="odd:bg-white even:bg-slate-50 hover:bg-blue-100 request-row"
                                    data-request-id="{{ $project->id }}">
                                    <td class="px-6">{{ $project->title }}</td>
                                    <td>{{ $project->description }}</td>
                                    <td class="py-2">{{ $project->getStartTime() }}</td>
                                    <td class="py-2">{{ $project->getEndTime() }}</td>
                                    <td class="py-2">{{ $project->getStartDate() }}</td>
                                    <td class="py-2">{{ $project->getEndDate() }}</td>
                                    @if(auth()->user()->hasRole('admin'))
                                    <td class="py-2">
                                        <a href="{{ route('projects.edit', ['id' => $project->id]) }}"">
                                            <x-secondary-button>
                                            Edit
                                            </x-secondary-button>
                                        </a>
                                    </td>
                                    <td class="py-2">
                                        <a href="{{ route('projects.view', ['id' => $project->id]) }}"">
                                            <x-secondary-button>
                                            Open
                                            </x-secondary-button>
                                        </a>
                                    </td>
                                    @endif
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endauth
                <div class="mx-6 my-3">
                    {{ $projects->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
