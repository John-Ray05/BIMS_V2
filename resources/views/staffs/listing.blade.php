<x-app-layout>
    {{-- Header or Page Title --}}
    <x-slot name="header">
        <h1 class="font-bold text-4xl text-gray-800 leading-tight">
            {{ __('Barangay Staffs') }}
        </h1>
    </x-slot>
    {{-- Table & Spacings --}}
    @if(auth()->user()->hasRole('admin'))
        <div class="text-right">
            <x-primary-button class="mx-14" id="create-barangay-staff-btn">Add Barangay Staff</x-primary-button>
        </div>
    @endif
    <div class="py-12">
        <div class="max-w-7xl mx-auto">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="grid grid-cols-2">
                    <div>
                        <h1 class="font-bold p-6">List of Barangay Staffs</h1>
                    </div>
                    <div class="text-right p-4">
                        <x-primary-button id="export-barangay-staff-btn">Export Barangay Staffs</x-primary-button>
                    </div>
                </div>
                @auth
                <table class="w-full py-3 table-fixed" id="myTable">
                    <thead class="bg-slate-100 text-center">
                        <tr>
                            <th class="py-2 px-6">Full Name</th>
                            <th class="py-2">Position</th>
                            <!-- <th class="py-2">Job Description</th> -->
                            <!-- <th class="py-2">Date Hired</th> -->
                            @if(auth()->user()->hasRole('admin'))
                                <th></th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($staffs as $staff)
                        <tr class="staff-row odd:bg-white even:bg-slate-50 hover:bg-emerald-100 text-center" data-staff-id="{{ $staff->id }}">
                            <td class="px-6">{{ $staff->full_name }}</td>
                            <td class="p-2">{{ $staff->position }}</td>
                            <!-- <td class="p-2">{{ $staff->job_description }}</td> -->
                            <!-- <td class="p-2">{{ $staff->date_hired }}</td> -->
                            @if(auth()->user()->hasRole('admin'))
                                <td>
                                    <a href="{{ route('staffs.edit', $staff->id) }}" class="btn btn-primary bg-emerald-500 hover:bg-emerald-700 text-sm text-white font-bold py-2 px-4 rounded-full">
                                        Edit
                                    </a>
                                </td>
                            @endif
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @endauth
                <div class="mx-6 my-3">
                    {{ $staffs->links() }}
                </div>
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
        });
        const staffRows = document.querySelectorAll('.staff-row');

        staffRows.forEach((row) => {
            const staffId = row.getAttribute('data-staff-id');

            row.addEventListener('click', () => {
                window.location.href = `/staffs/${staffId}/view`;
            });
        });

        document.getElementById('create-barangay-staff-btn').addEventListener('click', function() {
            window.location.href = "{{ route('staffs.create') }}";
        });

        document.getElementById('export-barangay-staff-btn').addEventListener('click', function() {
            window.location.href = "{{ route('staffs.export') }}";
        });
    </script>
</x-app-layout>