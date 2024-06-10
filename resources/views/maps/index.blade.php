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
    {{-- <div class="flex items-center">
        <div class="w-1/2">
            <h1 class="text-xl">Geographics Maps</h1>
        </div>
        <div class="w-1/2 text-right">
            <button class="bg-blue-500 text-white px-4 py-2 rounded" onclick="openModal('myModal')">Search
                Location</button>
        </div>
    </div> --}}


    <x-slot name="header">
        <h2 class="font-bold text-4xl text-gray-800 leading-tight pb-12">
            {{ __('Geomapping') }}
        </h2>
        @if(auth()->user()->hasRole('admin'))
        <div class="text-right">
            <x-primary-button onclick="openModal('myModal')">Locate</x-primary-button>
        </div>
        @endif
    </x-slot>

        <div class="max-w-10xl mx-auto">
            <div class="bg-white border overflow-hidden shadow-sm sm:rounded-lg">
    <div class="p-6 bg-white border-b border-gray-200">
        <div id="map-container" style="width: 100%; height: 100vh;"></div>
</div>
</div>
</div>

    <!-- Modal -->
    <div id="myModal" class="fixed inset-0 flex items-center justify-center bg-gray-800 bg-opacity-75 hidden">
        <div class="bg-white rounded-lg shadow-lg w-full mx-4 md:mx-6 lg:mx-8 max-w-3xl">
            <div class="p-4 border-b flex justify-between items-center">
                <h2 class="text-lg font-bold">Search Location</h2>
                <x-primary-button class="text-gray-500 hover:text-gray-700" onclick="closeModal('myModal')">X</x-primary-button>
            </div>
            <div class="p-4" id="tbl-main">
                <table class="w-full py-3 table-fixed" id="myTable">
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
                                {{-- <td class="columns-auto p-1">{{ $resident->occupations ? $resident->occupation : ''}}</td> --}}
                                
                                <td class="columns-auto p-1">{{ $resident->occupation ? $resident->occupation->name : 'N/A' }}</td>
                                <td class="p-2">{{ $resident->address }}</td>
                                <td class="p-2">
                                    {{-- <a href="{{ route('searchmap',['location' => str_replace("#", "", $resident->address), 'isMultipleLocation'search=> false]) }}">View Map</a> --}}
                                    <a href="#" onclick="loadLocations(false, '{{str_replace('#', '', $resident->address)}}')">View Map</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-4 border-t flex justify-end">
                <x-primary-button class="text-gray-500 hover:text-gray-700 mr-5" onclick="loadLocations(true)">View All</x-primary-button>
                <x-primary-button class="text-gray-500 hover:text-gray-700" onclick="closeModal('myModal')">Close</x-primary-button>
            </div>
        </div>
    </div>
    <script src="//cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script>
        function initMap() {
            // const myLatLng = {
            //     lat: 14.5776984,
            //     lng: 121.0405488
            // };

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
        }

        // document.getElementById('address-form').addEventListener('submit', function(event) {
        //     event.preventDefault();
        //     var address = document.getElementById('address').value;
        //     getCoordinates(address);
        // });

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


            // window.location.href = url;
            // const loadMapUrl = "{{ route('loadMap') }}";
            // const jsonString = JSON.stringify(locationObject);
            // const encodedString = encodeURIComponent(jsonString);
            // const url = `${loadMapUrl}?p=${encodedString}`;
            // return url;
            // return "{{ route('loadMap', ['p' => json_encode('test')] )}}";
            // return route('loadMap');


            // const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
            // fetch("{{ route('loadMap') }}",
            // {
            //     method: 'POST',
            //     headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
            //     body: JSON.stringify(locationObject)
            // })
            // .then(response => response.text()) // Get the response as text
            // .then(html => {
            //     // Replace the content of a specific div with the new content
            //     document.getElementById('map-container').innerHTML = html;

            //     // Dynamically load the Google Maps API script with the callback to initMap
            //     const script = document.createElement('script');
            //     script.src = "https://maps.googleapis.com/maps/api/js?key=AIzaSyCGALtYQRHGUahRs6HmVfNTaqTKicXrxzg&callback=initMap";
            //     script.async = true;
            //     script.defer = true;
            //     document.body.appendChild(script);
            // })
            // .catch(error => {
            //     console.error('Error:', error);
            // });
        

        
        // var searchValue = table.search().draw();

        // $('.dataTables_filter input').unbind().keyup(function() {
        //     var value = $(this).val();
        //     if (value.length>3) {
        //         // console.log(table.search(value).draw());
        //         var tableData = table.rows( {page:'current'} ).data();
        //     } 
        // });

        // function getCoordinates(address) {
        //     var geocoder = new google.maps.Geocoder();
        //     geocoder.geocode({
        //         'address': address
        //     }, function(results, status) {
        //         if (status == 'OK') {
        //             var latitude = results[0].geometry.location.lat();
        //             var longitude = results[0].geometry.location.lng();
        //             document.getElementById('result').innerHTML = 'Latitude: ' + latitude + '<br>Longitude: ' +
        //                 longitude + "<br>Complete Address: " + address;
        //         } else {
        //             alert('Geocode was not successful for the following reason: ' + status);
        //         }
        //     });
        // }
    </script>

    <script async defer
        src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCGALtYQRHGUahRs6HmVfNTaqTKicXrxzg&callback=initMap"></script>
</x-app-layout>
