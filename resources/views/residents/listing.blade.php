<x-app-layout>
    {{-- Header or Page Title --}}
    <x-slot name="header">
        <h2 class="font-bold text-4xl text-gray-800 leading-tight pb-12">
            {{ __('Resident\'s Profile') }}
        </h2>
        @if(auth()->user()->hasRole('admin'))
            <div class="flex flex-col space-y-4 md:space-y-0 md:flex-row md:justify-end md:items-center">
                <div class="mx-2 flex justify-center md:justify-end items-center">
                    <button class="bg-white hover:bg-gray-200 text-sm font-bold py-2 px-4 rounded text-center" onclick="window.location='{{ route('export.residents') }}'">Export Residents</button>
                </div>
                <div class="mx-2 flex justify-center md:justify-end items-center">
                    <button class="bg-white hover:bg-gray-200 text-sm font-bold py-2 px-4 rounded text-center" onclick="window.location='{{ route('export.sector') }}'">Export Residents Per Sector</button>
                </div>
            </div>
        @endif
    </x-slot>

    {{-- Table & Spacings --}}
    <div>
        <div id="tbl-main" style="overflow-x: auto;">
            <div class="bg-white border overflow-hidden shadow-sm sm:rounded-lg">
                @if(auth()->user()->hasRole('admin', 'bhw'))
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 p-6">
                    <div class="flex items-center">
                        <h1 class="font-bold text-xl md:text-2xl">List of Residents</h1>
                    </div>
                    <div class="text-right custom-sm:pt-20 custom-sm:pb-2 custom-sm1:pt-6">
                        <x-blue-button onclick="window.location='{{route('residents.create')}}'">Add a Resident</x-blue-button>
                    </div>
                </div>         
                <div class="px-3 flex flex-col space-y-4 md:space-y-0 md:flex-row md:justify-end md:items-center">
                    <form action="{{ route('export.sector') }}" method="GET" class="w-full md:w-auto">
                        @csrf
                        <select id="sector_number" name="sector_number" class="w-full md:w-auto pr-10 py-1 border rounded-md">
                            <option value="">All Sectors</option>
                            @foreach ($sectors as $sector)
                            <option value="{{ $sector->id }}">{{ $sector->number }}</option>
                            @endforeach
                        </select>
                    </form>
                    <button class="ml-0 md:ml-5 bg-white hover:bg-gray-200 text-md py-1 px-4 border-black border rounded-md text-center w-full md:w-auto" onclick="window.location='{{ route('residents.archived') }}'">Show Archived Residents</button>
                </div>
                
                @endif       
                
                @auth
                <div id="tbl-main" style="overflow-x: auto;">
                    <table class="w-full py-3" id="myTable">
                        
                        <thead class="bg-slate-100 m-5">
                            <tr>
                                <th class="columns-auto py-4 px-4 text-left">Profile</th>
                                <th class="columns-auto py-4 px-4 text-left">Name</th>
                                <th class="columns-auto py-1 text-left">Gender</th>
                                <th class="columns-auto py-1 text-left">Age</th>
                                <th class="columns-auto py-1 text-left">Sector</th>
                                <th class="columns-auto py-1 text-left">Residency Type</th>
                                <th class="columns-auto py-1 text-left">Contact Information</th>
                                <th class="columns-auto py-1 text-left">Health Condition</th>
                                <th class="columns-auto py-1 text-left">Educational Attainment</th>
                                <!-- <th class="py-2 text-left">Address</th> -->
                                @if(auth()->user()->hasRole('admin', 'bhw'))
                    
                                    <th style="px-4 bg-blue-100 text-center">Actions</th>

                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($residents as $resident)
                            <tr class="odd:bg-white even:bg-slate-50 hover:bg-blue-50">
                                <td data-resident-id="{{ $resident->id }}"  class="columns-auto py-4 px-4 resident-row"><img src="{{ asset('profile/' . $resident->avatar) ?? 'https://placehold.co/150' }}" type="file" name="avatar" id="avatar" value="{{ old('avatar') }}" alt="Profile Picture" class="rounded-full" style="height: 50px; width: 50px;"></td>
                                <td class="columns-auto py-4 px-4">{{ $resident->getFullName() }}</td>
                                <td class="columns-auto p-1">{{ $resident->getGender() }}</td>
                                <td class="columns-auto p-1">{{ $resident->getAge() }}</td>
                                <td class="columns-auto p-1">{{ $resident->sector ? $resident->sector->number : 'N/A' }}</td>
                                <td class="columns-auto p-1">{{ $resident->getResidencyType() }}</td>
                                <td class="columns-auto p-1">{{ $resident->getContactNumber() }}</td>
                                <td class="columns-auto p-1">{{ $resident->getHealthStatus() }}</td>
                                <td class="columns-auto p-1">{{ $resident->educational_attainment_display }}</td>
                                <!-- <td class="p-2">{{ $resident->address }}</td> -->
                                @if(auth()->user()->hasRole('admin', 'bhw'))
                                <td class="columns-auto p-1 flex flex-col space-y-2 sm:flex-row sm:space-y-0 sm:space-x-2">
                                     <a href="{{ route('residents.edit', ['id' => $resident->id]) }}"><x-secondary-button>Edit</x-secondary-button></a>
                                     @if(auth()->user()->hasRole('admin'))
                                    <form action="{{ route('residents.archive', $resident->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to archive this resident?');" class="inline-block">
                                        @csrf
                                        <x-red-button type="submit">Archive</x-red-button>
                                    </form>
                                    @endif
                                </td>
                                
                                
                                @endif
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @endauth
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js" integrity="sha256-2Pmvv0kuTBOenSvLm6bvfBSSHrUJ+3A7x6P5Ebd07/g=" crossorigin="anonymous"></script>
    <script src="//cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function() {
            let table = $('#myTable').DataTable({
                "lengthMenu": [10, 25, 50, 75, 100],
                "pageLength": 25,
                "columnDefs": [{
                    "orderable": false,
                    "targets": -1
                }]
            });

            // Filter table based on selected sector
            $('#sector_number').on('change', function() {
                const sectorId = $(this).val();

                if (sectorId) {
                    table.column(3).search(sectorId).draw();
                } else {
                    table.column(3).search('').draw();
                }
            });

            const userRows = document.querySelectorAll('.resident-row');

            userRows.forEach((row) => {
                const residentId = row.getAttribute('data-resident-id');

                row.addEventListener('click', () => {
                    window.location.href = `/residents/${residentId}`;
                });
            });
        });
    </script>
</x-app-layout>
