<x-app-layout class="bg-gray-100 min-h-screen">
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-5 sm:py-5">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <dl class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="bg-white shadow-md rounded-lg p-6 hover:shadow-lg transition-shadow cursor-pointer"
                    onclick="redirectTo('/residents/list')">
                    <dd class="order-first text-5xl font-bold tracking-tight text-gray-900">{{ $residents }}</dd>
                    <dt class="text-lg leading-7 text-gray-600 mt-2">Residents</dt>
                </div>
                <div class="bg-white shadow-md rounded-lg p-6 hover:shadow-lg transition-shadow cursor-pointer"
                    onclick="redirectTo('/voters')">
                    <dd class="order-first text-5xl font-bold tracking-tight text-gray-900">{{ $voters }}</dd>
                    <dt class="text-lg leading-7 text-gray-600 mt-2">Voters</dt>
                </div>
                <div class="bg-white shadow-md rounded-lg p-6 hover:shadow-lg transition-shadow cursor-pointer"
                    onclick="redirectTo('/requests/list')">
                    <dd class="order-first text-5xl font-bold tracking-tight text-green-900">{{ $votersWithTwo }}</dd>
                    <dt class="text-lg leading-7 text-green-600 mt-2">Non-local-voters</dt>
                </div>
            </dl>
        </div>
    </div>

    <div class="py-5 sm:py-5">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <dl class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="bg-white shadow-md rounded-lg p-6 hover:shadow-lg transition-shadow cursor-pointer"
                    onclick="redirectTo('/families/list')">
                    <dd class="order-first text-5xl font-bold tracking-tight text-gray-900">{{ $families }}</dd>
                    <dt class="text-lg leading-7 text-gray-600 mt-2">Families</dt>
                </div>
                <div class="bg-white shadow-md rounded-lg p-6 hover:shadow-lg transition-shadow cursor-pointer"
                    onclick="redirectTo('/households/list')">
                    <dd class="order-first text-5xl font-bold tracking-tight text-gray-900">{{ $households }}</dd>
                    <dt class="text-lg leading-7 text-gray-600 mt-2">Households</dt>
                </div>
                <div class="bg-white shadow-md rounded-lg p-6 hover:shadow-lg transition-shadow cursor-pointer"
                    onclick="redirectTo('/staff/list')">
                    <dd class="order-first text-5xl font-bold tracking-tight text-gray-900">{{ $barangay_staff }}</dd>
                    <dt class="text-lg leading-7 text-gray-600 mt-2">Barangay Staff</dt>
                </div>
                
            </dl>
        </div>
    </div>

    <div class="py-5 sm:py-5">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <dl class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="bg-white shadow-md rounded-lg p-6 hover:shadow-lg transition-shadow cursor-pointer"
                    onclick="redirectTo('/complaints/list')">
                    <dd class="order-first text-5xl font-bold tracking-tight text-red-900">{{ $complaints }}</dd>
                    <dt class="text-lg leading-7 text-red-600 mt-2">Complaints</dt>
                </div>
                <div class="bg-white shadow-md rounded-lg p-6 hover:shadow-lg transition-shadow cursor-pointer"
                    onclick="redirectTo('/requests/list')">
                    <dd class="order-first text-5xl font-bold tracking-tight text-blue-900">{{ $documents_requests }}</dd>
                    <dt class="text-lg leading-7 text-blue-600 mt-2">Requests</dt>
                </div>
                <div class="bg-white shadow-md rounded-lg p-6 hover:shadow-lg transition-shadow cursor-pointer"
                    onclick="redirectTo('/projects/list')">
                    <dd class="order-first text-5xl font-bold tracking-tight text-gray-900">{{ $projects }}</dd>
                    <dt class="text-lg leading-7 text-gray-600 mt-2">Projects</dt>
                </div>
            </dl>
        </div>
    </div>

    <script>
        function redirectTo(path) {
            window.location = path;
        }
    </script>
</x-app-layout>
