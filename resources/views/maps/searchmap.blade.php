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
            <x-primary-button><a href="../../index" >Back</a></x-primary-button>
        </div>
        @endif
    </x-slot>
    {{-- <div class="flex items-center">
        <div class="w-1/2">
            <h1 class="text-xl">Geographics Maps</h1>
        </div>
        <div class="w-1/2 text-right">
            <a class="bg-blue-500 text-white px-4 py-2 rounded" href="../../maps">Back</a>
        </div>
    </div> --}}
    {{-- <br>
    <div class="p-6 bg-white border-b border-gray-200">
        <div id="map-container" style="width: 100%; height: 100vh;"></div>
    </div> --}}

    <div class="max-w-10xl mx-auto">
        <div class="bg-white border overflow-hidden shadow-sm sm:rounded-lg">
<div class="p-6 bg-white border-b border-gray-200">
    <div id="map-container" style="width: 100%; height: 100vh;"></div>
</div>
</div>
</div>
    </div>
    <script src="//cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script>
        function initMap() {
            // console.log('test');
            var addressArray = @json($addresses);
            console.log(addressArray);
            console.log(typeof addressArray);

            var map = new google.maps.Map(document.getElementById('map-container'), {
                zoom: 15, 
                center: {lat: 14.92222, lng: 120.479909}  
            });
            
            var geocoder = new google.maps.Geocoder();
            
            addressArray.forEach(function(addr)
            {
                getCoordinates(geocoder, map, addr);
            })
        }


        function getCoordinates(geocoder, map, address) {
            
            geocoder.geocode({
                'address': address
            }, function(results, status) {
                if (status == 'OK') {
                    // var latitude = results[0].geometry.location.lat();
                    // var longitude = results[0].geometry.location.lng();

                    // const myLatLng = {
                    //     lat: latitude,
                    //     lng: longitude
                    // };
                    // const zoomLevel = 50;

                    // const map = new google.maps.Map(document.getElementById('map-container'), {
                    //     zoom: zoomLevel,
                    //     center: myLatLng
                    // });

                    const marker = new google.maps.Marker({
                        position: results[0].geometry.location,
                        map: map,
                        title: 'My Location'
                    });

                    const infoWindow = new google.maps.InfoWindow({
                        content: address
                    });

                    marker.addListener('click', () => {
                        infoWindow.open(map, marker);
                    });

                } else {
                    alert('Geocode was not successful for the following reason: ' + status);
                }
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
    </script>

    <script async defer
        src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCGALtYQRHGUahRs6HmVfNTaqTKicXrxzg&callback=initMap"></script>
</x-app-layout>
