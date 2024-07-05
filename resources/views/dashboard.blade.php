<x-app-layout class="bg-gray-100 min-h-screen">
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-5 sm:py-5">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <dl class="grid grid-cols-1 sm:grid-cols-3 lg:grid-cols-5 gap-8">
                <div class="bg-white shadow-md rounded-lg p-6 hover:shadow-lg transition-shadow cursor-pointer"
                    onclick="redirectTo('/residents/list')">
                    <dd class="order-first text-5xl font-bold tracking-tight text-gray-900">{{ $residents }}</dd>
                    <dt class="text-lg leading-7 text-gray-600 mt-2">Residents</dt>
                </div>
                <div class="bg-white shadow-md rounded-lg p-6 hover:shadow-lg transition-shadow cursor-pointer"
                    onclick="redirectTo('/staffs/list')">
                    <dd class="order-first text-5xl font-bold tracking-tight text-gray-900">{{ $barangay_staff }}</dd>
                    <dt class="text-lg leading-7 text-gray-600 mt-2">Barangay Staff</dt>
                </div>
                <div class="bg-white shadow-md rounded-lg p-6 hover:shadow-lg transition-shadow cursor-pointer"
                    onclick="redirectTo('/demographics')">
                    <dd class="order-first text-5xl font-bold tracking-tight text-gray-900">{{ $voters }}</dd>
                    <dt class="text-lg leading-7 text-gray-600 mt-2">Voters</dt>
                </div>
                <div class="bg-white shadow-md rounded-lg p-6 hover:shadow-lg transition-shadow cursor-pointer"
                    onclick="redirectTo('/requests/list')">
                    <dd class="order-first text-5xl font-bold tracking-tight text-green-900">{{ $votersWithTwo }}</dd>
                    <dt class="text-lg leading-7 text-green-600 mt-2">Non-local-voters</dt>
                </div>
                <div class="bg-white shadow-md rounded-lg p-6 hover:shadow-lg transition-shadow cursor-pointer"
                    onclick="redirectTo('/requests/list')">
                    <dd class="order-first text-5xl font-bold tracking-tight text-green-900">{{ $votersZero}}</dd>
                    <dt class="text-lg leading-7 text-green-600 mt-2">Non-voters</dt>
                </div>
            </dl>
        </div>
    </div>

    <div class="py-5 sm:py-5">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <dl class="grid grid-cols-1 sm:grid-cols-3 lg:grid-cols-5 gap-8">
                <div class="bg-white shadow-md rounded-lg p-6 hover:shadow-lg transition-shadow cursor-pointer"
                    onclick="redirectTo('/households/list')">
                    <dd class="order-first text-5xl font-bold tracking-tight text-gray-900">{{ $families }}</dd>
                    <dt class="text-lg leading-7 text-gray-600 mt-2">Families</dt>
                </div>
                <div class="bg-white shadow-md rounded-lg p-6 hover:shadow-lg transition-shadow cursor-pointer"
                    onclick="redirectTo('/households/list')">
                    <dd class="order-first text-5xl font-bold tracking-tight text-gray-900">{{ $households }}</dd>
                    <dt class="text-lg leading-7 text-gray-600 mt-2">Households</dt>
                </div>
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

    <div class="py-5 sm:py-5">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <dl class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Pie chart for voters, non-voters, and non-local voters -->
                <div class="bg-white shadow-md rounded-lg p-6 hover:shadow-lg transition-shadow">
                    <canvas id="votersPieChart"></canvas>
                </div>

                <!-- Bar chart for male and female -->
                <div class="bg-white shadow-md rounded-lg p-6 hover:shadow-lg transition-shadow">
                    <canvas id="genderBarChart"></canvas>
                </div>

                <div class="bg-white shadow-md rounded-lg p-6 hover:shadow-lg transition-shadow">
                    <dl class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-2 gap-2">
                        <div class="bg-white shadow-md rounded-lg p-6 hover:shadow-lg transition-shadow cursor-pointer">
                            <dd class="text-center order-first text-5xl font-bold tracking-tight text-gray-900">{{ $sector1 }}</dd>
                            <dt class="text-lg leading-7 text-gray-600 mt-2">Sector 1</dt>
                        </div>
                        <div class="bg-white shadow-md rounded-lg p-6 hover:shadow-lg transition-shadow cursor-pointer">
                            <dd class="text-center order-first text-5xl font-bold tracking-tight text-gray-900">{{ $sector2 }}</dd>
                            <dt class="text-lg leading-7 text-gray-600 mt-2">Sector 2</dt>
                        </div>
                        <div class="bg-white shadow-md rounded-lg p-6 hover:shadow-lg transition-shadow cursor-pointer">
                            <dd class="text-center order-first text-5xl font-bold tracking-tight text-gray-900">{{ $sector3 }}</dd>
                            <dt class="text-lg leading-7 text-gray-600 mt-2">Sector 3</dt>
                        </div>
                        <div class="bg-white shadow-md rounded-lg p-6 hover:shadow-lg transition-shadow cursor-pointer">
                            <dd class="text-center order-first text-5xl font-bold tracking-tight text-gray-900">{{ $sector4 }}</dd>
                            <dt class="text-lg leading-7 text-gray-600 mt-2">Sector 4</dt>
                        </div>
                        <div class="bg-white shadow-md rounded-lg p-6 hover:shadow-lg transition-shadow cursor-pointer">
                            <dd class="text-center order-first text-5xl font-bold tracking-tight text-gray-900">{{ $sector5 }}</dd>
                            <dt class="text-lg leading-7 text-gray-600 mt-2">Sector 5</dt>
                        </div>
                        <div class="bg-white shadow-md rounded-lg p-6 hover:shadow-lg transition-shadow cursor-pointer">
                            <dd class="text-center order-first text-5xl font-bold tracking-tight text-gray-900">{{ $sector6 }}</dd>
                            <dt class="text-lg leading-7 text-gray-600 mt-2">Sector 6</dt>
                        </div>
                        <div class="bg-white shadow-md rounded-lg p-6 hover:shadow-lg transition-shadow cursor-pointer">
                            <dd class="text-center order-first text-5xl font-bold tracking-tight text-gray-900">{{ $sector7 }}</dd>
                            <dt class="text-lg leading-7 text-gray-600 mt-2">Sector 7</dt>
                        </div>
                    </dl>
                </div>
            </dl>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        function redirectTo(path) {
            window.location = path;
        }

        // Data for pie chart
        const votersPieData = {
            labels: ['Voters', 'Non Voters', 'Non-local Voters'],
            datasets: [{
                data: [{{ $voters }}, {{ $votersZero }}, {{ $votersWithTwo }}],
                backgroundColor: ['#4caf50', '#f44336', '#2196f3'],
                hoverBackgroundColor: ['#66bb6a', '#ef5350', '#42a5f5'],
            }]
        };

        // Config for pie chart
        const votersPieConfig = {
            type: 'pie',
            data: votersPieData,
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                if (context.parsed !== null) {
                                    label += context.parsed + '%';
                                }
                                return label;
                            }
                        }
                    }
                }
            }
        };

        // Data for bar chart
        const genderBarData = {
            labels: ['Male', 'Female'],
            datasets: [{
                label: 'Population',
                data: [{{ $males }}, {{ $females}}],
                backgroundColor: ['#2196f3', '#e91e63'],
                hoverBackgroundColor: ['#42a5f5', '#f06292'],
            }]
        };

        // Config for bar chart
        const genderBarConfig = {
            type: 'bar',
            data: genderBarData,
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false,
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                if (context.raw !== null) {
                                    label += context.raw;
                                }
                                return label;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1  // Ensure the tick marks increment by whole numbers
                        }
                    }
                }
            }
        };

        // Initialize pie chart
        const votersPieChartCtx = document.getElementById('votersPieChart').getContext('2d');
        new Chart(votersPieChartCtx, votersPieConfig);

        // Initialize bar chart
        const genderBarChartCtx = document.getElementById('genderBarChart').getContext('2d');
        new Chart(genderBarChartCtx, genderBarConfig);
    </script>
</x-app-layout>
