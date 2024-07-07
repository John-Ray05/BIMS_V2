<!-- resources/views/residents/archived.blade.php -->
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-4xl text-gray-800 leading-tight pb-12">
            {{ __('Archived Residents') }}
        </h2>
        <div class="text-right custom-sm:pt-20 custom-sm:pb-2 custom-sm1:pt-6">
            <a onclick="history.back()"><x-blue-button>Back</x-blue-button></a>
        </div>
    </x-slot>

    <div>
        <div class="bg-white border overflow-hidden shadow-sm sm:rounded-lg">
            <div class="grid grid-cols-1">
                <div>
                    <h1 class="font-bold p-6">List of Archived Residents</h1>
                </div>
            </div>
            <div id="tbl-main" style="overflow-x: auto;">
                <table class="w-full p-3" id="archivedTable">
                    <thead class="bg-slate-100 m-5">
                        <tr>
                            <th class="columns-auto py-4 px-4 text-left">Name</th>
                            <th class="columns-auto py-1 text-left">Gender</th>
                            <th class="columns-auto py-1 text-left">Age</th>
                            <th class="columns-auto py-1 text-left">Sector</th>
                            <th class="columns-auto py-1 text-left">Residency Type</th>
                            <th class="columns-auto py-1 text-left">Contact Information</th>
                            <th class="columns-auto py-1 text-left">Health Condition</th>
                            <th class="columns-auto py-1 text-left">Educational Attainment</th>
                            <th class="columns-auto py-1 text-left">Archive Date</th>
                            @if(auth()->user()->hasRole('admin', 'bhw'))
                                    <th class="columns-auto p-4 text-left">Actions</th>
                                    {{-- <th class="columns-auto p-4 text-left"> </th> --}}
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($archivedResidents as $resident)
                        <tr class="odd:bg-white even:bg-slate-50 hover:bg-red-100 resident-row" data-resident-id="{{ $resident->id }}">
                            <td class="columns-auto py-4 px-4">{{ $resident->getFullName() }}</td>
                            <td class="columns-auto p-1">{{ $resident->getGender() }}</td>
                            <td class="columns-auto p-1">{{ $resident->getAge() }}</td>
                            <td class="columns-auto p-1">{{ $resident->sector ? $resident->sector->number : 'N/A' }}</td>
                            <td class="columns-auto p-1">{{ $resident->getResidencyType() }}</td>
                            <td class="columns-auto p-1">{{ $resident->getContactNumber() }}</td>
                            <td class="columns-auto p-1">{{ $resident->getHealthStatus() }}</td>
                            <td class="columns-auto p-1">{{ $resident->educational_attainment_display }}</td>
                            <td class="columns-auto p-1">{{ $resident->archived_at }}</td>
                            @if(auth()->user()->hasRole('admin', 'bhw'))
                            {{-- <td class="columns-auto p-1">
                                            <form action="{{ route('residents.destroy', $resident->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this resident?');" style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <x-danger-button type="submit">Delete</x-danger-button>
                                            </form>
                                            
                                    @endif
                            </td> --}}
                            <td><form action="{{ route('residents.restore', $resident->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to restore this resident?');" style="display: inline;">
                                @csrf
                                <x-secondary-button type="submit">Restore</x-secondary-button>
                            </form>
                            @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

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
