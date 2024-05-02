<x-app-layout>
    {{-- Header or Page Title --}}
    <x-slot name="header">
        <h1 class="font-bold text-4xl text-gray-800 leading-tight">
            {{ __('Complaints') }}
        </h1>
    </x-slot>
    {{-- Table & Spacings --}}
    @if(auth()->user()->hasRole('admin'))
    <div class="text-right">
        <x-primary-button class="mx-14" id="create-complaint-button">Add New Complaint</x-primary-button>
    </div>
    @endif
    <div class="py-12">
        <div class="max-w-7xl mx-auto">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="grid grid-cols-2">
                    <div>
                        <h1 class="font-bold p-6">List of Complaints</h1>
                    </div>
                    <div class="text-right p-4">
                        <x-primary-button class="mx-14" id="export-complaints-btn">Export Complaints</x-primary-button>
                    </div>
                </div>
                @auth
                <table class="w-full py-3 table-fixed" id="myTable">
                    <thead class="bg-slate-100 text-center">
                        <tr>
                            <th class="py-2 px-6">Title</th>
                            <th class="py-2">Complainant</th>
                            <th class="py-2">Assailant</th>
                            <th class="py-2">Location</th>
                            @if(auth()->user()->hasRole('admin'))
                                <th></th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($complaints as $complaint)
                        <tr class="complaint-row odd:bg-white even:bg-slate-50 hover:bg-emerald-100 text-center" data-complaint-id="{{ $complaint->id }}">
                            <td class="px-6">{{ $complaint->title }}</td>
                            <td class="p-2">{{ $complaint->complainant }}</td>
                            <td class="p-2">{{ $complaint->assailant }}</td>
                            <td class="p-2">{{ $complaint->incident_location }}</td>
                            @if(auth()->user()->hasRole('admin'))
                                <td>
                                    <a href="{{ route('complaints.edit', $complaint->id) }}" class="btn btn-primary bg-emerald-500 hover:bg-emerald-700 text-sm text-white font-bold py-2 px-4 rounded-full">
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
                    {{ $complaints->links() }}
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

        const complaintRows = document.querySelectorAll('.complaint-row');

        complaintRows.forEach((row) => {
            const complaintId = row.getAttribute('data-complaint-id');

            row.addEventListener('click', () => {
                window.location.href = `/complaints/${complaintId}/view`;
            });
        });

        document.getElementById('create-complaint-button').addEventListener('click', function() {
            window.location.href = "{{ route('complaints.create') }}";
        });

        document.getElementById('export-complaints-btn').addEventListener('click', function() {
            window.location.href = "{{ route('complaints.export') }}";
        });
    </script>
</x-app-layout>