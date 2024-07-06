<x-app-layout>
    <style>
        div#tbl-main {
            overflow: auto;
            height: 339px;
            overflow-x: hidden;
        }

        .bg-white.rounded-lg.shadow-lg.w-full.mx-4.md\:mx-6.lg\:mx-8.max-w-3xl {
            max-width: 100% !important;
        }
    </style>
    <x-slot name="header">    
        <h2 class="font-bold text-4xl text-gray-800 leading-tight pb-12">
            {{ __('Geomapping') }}
        </h2>
        @if(auth()->user()->hasRole('admin'))
        <div class="text-right custom-sm:pt-20 custom-sm:pb-2 custom-sm1:pt-6">
            <x-blue-button onclick="openModal('myModal')">Locate</x-blue-button>
        </div>
        @endif 
    </x-slot>

    <div class="bg-white border overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-2 bg-white border-b border-gray-200">
            <div id="map-container" style="width: 100%; height: 100vh;"></div>
        </div>
    </div>

    <!-- Modal -->
    <div id="myModal" class="fixed inset-0 flex items-center justify-center bg-gray-800 bg-opacity-75 hidden">
        <div class="bg-white rounded-lg shadow-lg w-full mx-4 md:mx-6 lg:mx-8 max-w-3xl">
            <div class="p-4 border-b flex justify-between items-center">
                <h2 class="text-lg font-bold">Search Location</h2>
                <x-primary-button class="text-gray-500 hover:text-gray-700" onclick="closeModal('myModal')">X</x-primary-button>
            </div>
            <div id="tbl-main" style="overflow-x: auto;">
                <table class="p-5" id="myTable">
                    <thead class="bg-slate-100 m-5">
                        <tr>
                            <th class="columns-auto py-4 px-4 text-left">Name</th>
                            <th class="columns-auto py-1 text-left">Gender</th>
                            <th class="columns-auto py-1 text-left">Age</th>
                            <th class="columns-auto py-1 text-left">Sector</th>
                            <th class="columns-auto py-1 text-left">Residency Type</th>
                            <th class="columns-auto py-1 text-left">Contact #</th>
                            <th class="columns-auto py-1 text-left">Health Condition</th>
                            <th class="columns-auto py-1 text-left">Educational Attainment</th>
                            <th class="columns-auto py-1 text-left">Occupation</th>
                            <th class="columns-auto py-1 text-left">Address</th>
                            <th class="columns-auto py-1 text-left">Locate</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($residents as $resident)
                            <tr class="odd:bg-white even:bg-slate-50 hover:bg-red-100 resident-row"
                                data-resident-id="{{ $resident->id }}">
                                <td class="columns-auto py-4 px-4">{{ $resident->getFullName() }}</td>
                                <td class="columns-auto p-1">{{ $resident->getGender() }}</td>
                                <td class="columns-auto p-1">{{ $resident->getAge() }}</td>
                                <td class="columns-auto p-1">{{ $resident->sector ? $resident->sector->number : 'N/A' }}</td>
                                <td class="columns-auto p-1">{{ $resident->getResidencyType() }}</td>
                                <td class="columns-auto p-1">{{ $resident->getContactNumber() }}</td>
                                <td class="columns-auto p-1">{{ $resident->getHealthStatus() }}</td>
                                <td class="columns-auto p-1">{{ $resident->educational_attainment_display }}</td>
                                <td class="columns-auto p-1">{{ $resident->occupation ? $resident->occupation->name : 'N/A' }}</td>
                                <td class="p-2">{{ $resident->address }}</td>
                                <td class="p-2">
                                <x-blue-button class="py-5"><a href="#" onclick="loadLocations(false, '{{str_replace('#', '', $resident->address)}}')">View Map</a></x-blue-button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-4 border-t flex justify-end">
                <x-secondary-button class="text-gray-500 hover:text-gray-700 mr-5" onclick="loadLocations(true)">View All</x-secondary-button>
                <x-red-button class="text-gray-500 hover:text-gray-700 ml-5" onclick="closeModal('myModal')">Close</x-red-button>
            </div>
        </div>
    </div>

    <script src="//cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script>
        function initMap() {
            const myLatLng = {
                lat: {{ isset($_GET['lat']) ? $_GET['lat'] : 14.92222 }},
                lng: {{ isset($_GET['lng']) ? $_GET['lng'] : 120.479909 }}
            };
            const zoomLevel = 15;

            const map = new google.maps.Map(document.getElementById('map-container'), {
                zoom: zoomLevel,
                center: myLatLng
            });

            const completeAddress = 'Barangay Bodega';

            const marker = new google.maps.Marker({
                position: myLatLng,
                map: map,
                title: 'My Location'
            });

            const infoWindow = new google.maps.InfoWindow({
                content: completeAddress
            });

            marker.addListener('click', () => {
                infoWindow.open(map, marker);
            });

            // Define the coordinates for the polygon
            const bodegaCoords = [
                { lat: 14.929851, lng: 120.473737 },
                { lat: 14.925739, lng: 120.481605 },
                { lat: 14.924888, lng: 120.481070 },
                { lat: 14.924253, lng: 120.481085 },
                { lat: 14.921804, lng: 120.484241 },
                { lat: 14.919063, lng: 120.486037 },
                { lat: 14.916016, lng: 120.485098 },
                { lat: 14.914082, lng: 120.483974 },
                { lat: 14.914964, lng: 120.477034 },
                { lat: 14.915433, lng: 120.475020 },
                { lat: 14.920003, lng: 120.475220 },
                { lat: 14.923194, lng: 120.472824 },


            ];

            // Create the polygon
            const bodegaPolygon = new google.maps.Polygon({
                paths: bodegaCoords,
                strokeColor: '#FF0000',
                strokeOpacity: 0.8,
                strokeWeight: 2,
                fillColor: '',
                fillOpacity: 0.05
            });

            bodegaPolygon.setMap(map);
        }

        function openModal(id) {
            document.getElementById(id).classList.remove('hidden');
        }

        function closeModal(id) {
            document.getElementById(id).classList.add('hidden');
        }

        let table = $('#myTable').DataTable({
            "lengthMenu": [10, 25, 50, 75, 100],
            "pageLength": 25,
            "columnDefs": [{
                "orderable": false,
                "targets": -1
            }]
        });

        function loadLocations(isMultipleLocation, address = ''){
            let locationObject = {};
            if(isMultipleLocation && !address){
                let tableData = table.rows( {page:'current'} ).data();
                let filteredTableData = tableData.map(array => array[9]).filter(item => item !== undefined);
                locationObject = Object.fromEntries(
                    Object.entries(filteredTableData).filter(([key, value]) => Number.isInteger(Number(key)))
                );
                console.log(tableData);
            }
            else{
                locationObject = {0 : address};
            }

            const jsonString = JSON.stringify(locationObject);
            console.log(jsonString);
            const encodedString = encodeURIComponent(jsonString);
            console.log(encodedString)
            const url = `{{ route('loadMap') }}?p=${encodedString}`;
            console.log($.fn.dataTable.version)
            window.location.href = url;
        }
    </script>

    <script async defer
        src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCGALtYQRHGUahRs6HmVfNTaqTKicXrxzg&callback=initMap"></script>
</x-app-layout>
