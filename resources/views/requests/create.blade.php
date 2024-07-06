<x-app-layout>
    {{-- Header or Page Title --}}
    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-800 leading-tight pb-6">
            {{ __('Create a Request') }}
        </h2>
        <div class="text-right custom-sm:pt-20 custom-sm:pb-2 custom-sm1:pt-6">
            <a onclick="history.back()"><x-blue-button>Back</x-blue-button></a>
        </div>
    </x-slot>
    

    <form action="{{ route('requests.store') }}" method="POST" class="grid grid-flow-row">
        @csrf
        <div class="grid grid-cols-2 gap-4 bg-white p-5 border rounded-md">
            <div>
                <label for="requested_by" class="text-sm text-slate-700">Requestor Name:</label>
                <input autocomplete="off" list="requested_by" name="requested_by" required id="requested_by_input"
                       class="w-full p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-blue-500 focus:border-blue-500">
                <input type="hidden" name="requested_by_id" id="requested_by_id">
                <datalist id="requested_by">
                    @foreach ($residents as $resident)
                        <option value="{{ $resident->getFullName() }}" data-resident-id="{{ $resident->getId() }}"></option>
                    @endforeach
                </datalist>
            </div>
            <div class="form-group">
                <label for="purpose" class="text-sm text-slate-700">Purpose:</label>
                <x-input type="text" class="form-control" id="purpose" name="purpose" value="{{ old('purpose') }}"
                    container="w-80" required></x-input>
            </div>
            <div class="form-group">
                <label for="request_status" class="text-sm text-slate-700">Status:</label>
                <select name="request_status" id="request_status"
                    class="inline-flex items-center p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-blue-500 focus:border-blue-500 w-full"
                    required>
                    <option disabled selected>Select Status</option>
                    <option value="new">New</option>
                    <option value="approved">Approved</option>
                    <option value="rejected">Rejected</option>
                    <option value="pending">Pending</option>
                    <option value="cancelled">Cancelled</option>
                </select>
            </div>
            <div class="form-group">
                <label for="document_type" class="text-sm text-slate-700">Document Type:</label>
                <select name="document_type" id="document_type" required
                    class="inline-flex items-center p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-blue-500 focus:border-blue-500 w-full">
                    <option disabled selected>Select Document Type</option>
                    <option value="clearance">Clearance</option>
                    <option value="permit">Permit</option>
                    <option value="certificate">Certificate</option>
                    <option value="cedula">Cedula</option>
                </select>
            </div>


        </div>
        <div class="m-5 text-right">
            <x-blue-button type="submit">Save Request</x-blue-button>
        </div>
    </form>
    <script>
        document.getElementById('requested_by_input').addEventListener('input', function() {
            var input = this;
            var dataList = document.getElementById('requested_by');
            var hiddenField = document.getElementById('requested_by_id');
    
            var selectedOption = Array.from(dataList.options).find(function(option) {
                return option.value === input.value;
            });
    
            if (selectedOption) {
                hiddenField.value = selectedOption.getAttribute('data-resident-id');
            } else {
                hiddenField.value = '';
            }
        });
    </script>
</x-app-layout>
