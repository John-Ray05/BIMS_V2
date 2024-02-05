<x-app-layout>
    {{-- Header or Page Title --}}
    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-800 leading-tight">
            {{ __('Certificates') }}
        </h2>
    </x-slot>
    {{-- Table & Spacings --}}
    <div class="py-12">
        <div class="max-w-7xl mx-auto">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div>
                    <h1 class="font-bold p-6">List of Certificates Issued &amp; Requests</h1>
                </div>
                <table class="w-full py-3 table-fixed" id="myTable">
                    <thead class="bg-slate-100">
                        <tr>
                            <th class="py-2 px-6 text-left">Name</th>
                            <!-- <th class="py-2 text-left">Purpose</th> -->
                            <th class="py-2 text-left">Date Requested</th>
                            <th class="py-2 text-left">Certificate Type</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($certificates as $certificate)
                        {{-- <div class="group group-hover:bg-emerald-50"> --}}
                        <tr class="odd:bg-white even:bg-slate-50 hover:bg-emerald-100">
                            <td class="px-6">{{ $certificate->getRequestorName() }}</td>
                            <!-- <td class="p-2">{{ $certificate->getPurpose() }}</td> -->
                            <td class="p-2">{{ $certificate->getDateRequested() }}</td>
                            <td class="p-2">{{ $certificate->getCertificateType() }}</td>
                            <td class="p-2">
                                <a href="{{ route('certificates.view', $certificate->getId()) }}" class="btn btn-primary bg-emerald-500 hover:bg-emerald-700 text-sm text-white font-bold py-2 px-4 rounded-full">
                                    Open
                                    <i class="fa-solid fa-up-right-from-square"></i>
                                </a>
                            </td>
                        </tr>
                        {{-- </div> --}}
                        @endforeach
                    </tbody>
                </table>
                <div class="mx-6 my-3">
                    {{ $certificates->links() }}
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
    </script>
</x-app-layout>