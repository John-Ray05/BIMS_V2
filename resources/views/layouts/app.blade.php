<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Barangay Information Management System') }}</title>
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    {{-- <link rel="stylesheet" href="{{ asset('css/app.css') }}"> --}}
    {{-- <script src="{{ asset('js/app.js') }}" defer></script> --}}

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    {{-- Icon --}}

    <!-- datatables -->
    <link rel="stylesheet" href="//cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">

    {{-- Styles --}}
    <style>
        /*custom styling */
        #myTable_wrapper {
            padding: 10px;
        }

        #myTable_filter input[type="search"] {
            border: 1px solid #ccc;
            border-radius: 10px;
            padding: 6px;
        }

        #myTable_length select {
            border: 1px solid #ccc;
            border-radius: 4px;
            padding-left: 5px;
            padding-right: 30px;
        }

        .odd {
            background-color: #fff;
        }

        .even {
            background-color: #f8f8f8;
        }

        .resident-row:hover {
            background-color: #e5f7f7;
        }
    </style>
    <style>
        #map-container {
            height: 100%;
            width: 100%;
            max-height: 500px;
        }

        html,
        body {
            height: 100%;
            margin: 0;
            padding: 0;
        }

        .tbl-addresses {
            position: absolute;
            top: 142px;
            background: darkgoldenrod;
            height: 356px;
            width: 353px;
            padding: 14px;
        }

        .container {
            width: 80%;
            max-width: 600px;
            margin: auto;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            background-color: #fff;
            padding: 20px;
        }

        h2 {
            text-align: center;
        }

        #searchInput {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        #addressList {
            list-style-type: none;
            padding: 0;
        }

        #addressList li {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }

        #addressList li:last-child {
            border-bottom: none;
        }

        ul#addressList {
            overflow: scroll;
            overflow-x: hidden;
            margin: 3px;
            height: 250px;
        }

        ul#addressList a {
            text-decoration: none !important;
            color: #fff !important;
        }
    </style>

</head>

<body class="font-sans antialiased bg-gray-100">
    <div class="relative">
        @include('layouts.navigation')
        @include('layouts.sidenavigation')

        <!-- Page Content -->
        <div id="content" class="m-auto w-3/4 mt-28">
            <!-- Page Heading -->
            @if (isset($header))
                <header>
                    <div class="max-w-7xl mx-auto grid grid-cols-2">
                        {{ $header }}
                    </div>
                </header>
            @endif
            {{ $slot }}
        </div>
    </div>
    @yield('scripts')

    <script>
        const toggleButton = document.getElementById('toggleButton');
        const burgerIcon = document.getElementById('burgerIcon');
        const closeIcon = document.getElementById('closeIcon');
        const content = document.getElementById('content');
        const sidebar = document.getElementById('sidebar');
        const sidebarContent = document.getElementById('sidebarContent');

        // Show the sidebar by default
        sidebarContent.classList.remove('hidden');
        sidebar.classList.remove('w-10');
        sidebar.classList.add('w-1/5');
        content.classList.remove('m-auto');
        content.classList.add('right-10', 'absolute');
        burgerIcon.classList.add('hidden');
        closeIcon.classList.remove('hidden');

        toggleButton.addEventListener('click', function() {
            const isOpen = sidebar.classList.contains('w-1/5');
            if (isOpen) {
                sidebarContent.classList.add('hidden');
                sidebar.classList.remove('w-1/5');
                sidebar.classList.add('w-10');
                content.classList.add('m-auto');
                content.classList.remove('right-10', 'absolute');
                burgerIcon.classList.remove('hidden');
                closeIcon.classList.add('hidden');
            } else {
                sidebarContent.classList.remove('hidden');
                sidebar.classList.remove('w-10');
                sidebar.classList.add('w-1/5');
                content.classList.remove('m-auto');
                content.classList.add('right-10', 'absolute');
                burgerIcon.classList.add('hidden');
                closeIcon.classList.remove('hidden');
            }
        });
    </script>
</body>

</html>
