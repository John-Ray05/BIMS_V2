<x-app-layout class="bg-blue-300 w-full h-screen">
    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="bg-white py-5 sm:py-5">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <dl class="grid grid-cols-1 gap-x-8 gap-y-16 text-center lg:grid-cols-2">
                <div class="mx-auto flex max-w-xs flex-col gap-y-4"
                    onclick="redirectTo('/complaints/list')">
                    <dt class="text-base leading-7 text-red-600">Complaints</dt>
                    <dd class="order-first text-3xl font-semibold tracking-tight text-red-900 sm:text-5xl">{{ $complaints }}</dd>
                </div>
                <div class="mx-auto flex max-w-xs flex-col gap-y-4"
                    onclick="redirectTo('/requests/list')">
                    <dt class="text-base leading-7 text-blue-600">Requests</dt>
                    <dd class="order-first text-3xl font-semibold tracking-tight text-blue-900 sm:text-5xl">{{ $documents_requests }}</dd>
                </div>
            </dl>
        </div>
    </div>

    <div class="bg-white py-5 sm:py-5">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <dl class="grid grid-cols-1 gap-x-8 gap-y-16 text-center lg:grid-cols-3">
                <div class="mx-auto flex max-w-xs flex-col gap-y-4"
                    onclick="redirectTo('/residents/list')">
                    <dt class="text-base leading-7 text-gray-600">Residents</dt>
                    <dd class="order-first text-3xl font-semibold tracking-tight text-gray-900 sm:text-5xl">{{ $residents }}</dd>
                </div>
                <div class="mx-auto flex max-w-xs flex-col gap-y-4"
                    onclick="redirectTo('/households/list')">
                    <dt class="text-base leading-7 text-gray-600">Households</dt>
                    <dd class="order-first text-3xl font-semibold tracking-tight text-gray-900 sm:text-5xl">{{ $households }}</dd>
                </div>
                <div class="mx-auto flex max-w-xs flex-col gap-y-4"
                    onclick="redirectTo('/voters')">
                    <dt class="text-base leading-7 text-gray-600">Voters</dt>
                    <dd class="order-first text-3xl font-semibold tracking-tight text-gray-900 sm:text-5xl">{{ $voters }}</dd>
                </div>
            </dl>
        </div>
    </div>

    <div class="bg-white py-5 sm:py-5">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <dl class="grid grid-cols-1 gap-x-8 gap-y-16 text-center lg:grid-cols-3">
                <div class="mx-auto flex max-w-xs flex-col gap-y-4"
                    onclick="redirectTo('/families/list')">
                    <dt class="text-base leading-7 text-gray-600">Families</dt>
                    <dd class="order-first text-3xl font-semibold tracking-tight text-gray-900 sm:text-5xl">{{ $families }}</dd>
                </div>
                <div class="mx-auto flex max-w-xs flex-col gap-y-4"
                    onclick="redirectTo('/staff/list')">
                    <dt class="text-base leading-7 text-gray-600">Barangay Staff</dt>
                    <dd class="order-first text-3xl font-semibold tracking-tight text-gray-900 sm:text-5xl">{{ $barangay_staff }}</dd>
                </div>
                <div class="mx-auto flex max-w-xs flex-col gap-y-4"
                    onclick="redirectTo('/projects/list')">
                    <dt class="text-base leading-7 text-gray-600">Projects</dt>
                    <dd class="order-first text-3xl font-semibold tracking-tight text-gray-900 sm:text-5xl">{{ $projects }}</dd>
                </div>
            </dl>
        </div>
    </div>
    
    {{-- <script async defer
    src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCGALtYQRHGUahRs6HmVfNTaqTKicXrxzg&callback=initMap">
  </script> --}}
</head>
<body>
  {{-- <div id="map-container" style="width: 100%px; height: 400px;"></div>
  <br>
  <input type="text" id="address-input" placeholder="Enter Address">
  <button onclick="geocodeAddress()">Geocode</button>

  <script>
    function initMap() {
      const myLatLng = { lat: 14.9214911, lng: 120.4800597 }; // Sydney, Australia coordinates ([latitude || 14.9214911, longitude || 120.4800597], 13);
      const zoomLevel = 17;
      const map = new google.maps.Map(document.getElementById('map-container'), {
        zoom: zoomLevel,
        center: myLatLng
      });
    }
  </script>

<script>
function redirectTo(path) {
    window.location = path;

    function initMap() {
  // Set the desired location (replace with your coordinates)
  const myLatLng = { lat: 37.7749, lng: -122.4194 }; // Example coordinates for San Francisco

  // Create a new map object
  const map = new google.maps.Map(document.getElementById("map"), {
    zoom: 10,
    center: myLatLng,
  });
}
}
</script> --}}
</x-app-layout>
