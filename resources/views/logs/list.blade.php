<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-4xl text-gray-800 leading-tight pb-12">
            {{ __('Activity Logs') }}
        </h2>
        <div class="text-right custom-sm:pt-20 custom-sm:pb-2 custom-sm1:pt-6">
            <a onclick="history.back()"><x-blue-button>Back</x-blue-button></a>
        </div>
    </x-slot>
    <div class="max-w-10xl mx-auto">
        <div class="bg-white border overflow-hidden shadow-sm sm:rounded-lg">
            <table class="w-full py-3 px-24 table-fixed" id="myTable">
                <thead class="bg-slate-100">
                    <tr>
                        <th class="py-2 px-6 text-left">User Name</th>
                        <th class="py-2 text-left">Action</th>
                        <th class="py-2 text-left">Description</th>
                        <th class="py-2 text-left">Timestamp</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($logs as $log)
                    <tr class="odd:bg-white even:bg-slate-50 hover:bg-blue-100">
                        <td class="p-2">{{ $log->user->name }}</td>
                        <td class="p-2">{{ $log->action }}</td>
                        <td class="p-2">{{ $log->description }}</td>
                        <td class="p-2">{{ $log->created_at }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $logs->links() }}
        </div>
    </div>
</x-app-layout>
