<x-app-layout>
    {{-- Header or Page Title --}}
    <x-slot name="header">
        <h2 class="font-bold text-4xl text-gray-800 leading-tight pb-12">
            {{ __('Permits') }}
        </h2>
        <div class="text-right custom-sm:pt-20 custom-sm:pb-2 custom-sm1:pt-6">
            <a onclick="history.back()"><x-blue-button>Back</x-blue-button></a>
        </div>
    </x-slot>
    {{-- Table & Spacings --}}
    <div>
        <div class="max-w-10xl mx-auto">
            <div class="bg-white border overflow-hidden shadow-sm sm:rounded-lg">
                <div>
                    <h1 class="font-bold p-6">List of Permits Issued &amp; Requests</h1>
                </div>
                <table class="w-full py-3 table-fixed" id="myTable">
                    <thead class="bg-slate-100">
                        <tr>
                            <th class="py-2 px-6 text-left">Name</th>
                            <!-- <th class="py-2 text-left">Purpose</th> -->
                            <th class="py-2 text-left">Date Requested</th>
                            <th class="py-2 text-left">Permit Type</th>
                            <th class="py-2 text-left">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($permits as $permit)
                        {{-- <div class="group group-hover:bg-blue-50"> --}}
                        <tr class="odd:bg-white even:bg-slate-50 hover:bg-blue-100">
                            <td class="px-6">{{ $permit->getRequestorName() }}</td>
                            <!-- <td class="p-2">{{ $permit->getPurpose() }}</td> -->
                            <td class="p-2">{{ $permit->getDateRequested() }}</td>
                            <td class="p-2">{{ $permit->getPermitType() }}</td>
                            <td class="p-2">
                                
                                <a href="{{ route('permit.view', $permit->getId()) }}">
                                <x-secondary-button>
                                    Open
                                    <i class="fa-solid fa-up-right-from-square"></i>
                                </x-secondary-button>
                                </a>
                            </td>
                        </tr>
                        {{-- </div> --}}
                        @endforeach
                    </tbody>
                </table>
                <div class="mx-6 my-3">
                    {{ $permits->links() }}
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