<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Map') }}
        </h2>
    </x-slot>

    <head>
        <title>OpenStreetMap Example</title>
        <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    </head>
    <body>

        <div class="container">
            <div class="main-content">
                <h2>Bus Tracking</h2>
                <div>
                    <label for="busSelect">Select Bus:</label>
                    <select id="busSelect" class="form-control" onchange="onBusSelectChange()">
                        <option value="">Select a Bus</option>
                        @foreach ($buses as $bus)
                            <option value="{{ $bus->id }}" data-latitude="{{ $bus->latitude }}" data-longitude="{{ $bus->longitude }}">{{ $bus->bus_number }}</option>
                        @endforeach
                    </select>
                </div>
    
            </div>
        
         <div id="map"></div>
    </div>   

        <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
        <script>
             var map;
        var markers = [];

        function initMap() {
            map = L.map('map').setView([-7.3343, 112.7357], 14);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors',
            }).addTo(map);

            @foreach ($buses as $bus)
                var marker{{ $bus->id }} = L.marker([{{ $bus->latitude }}, {{ $bus->longitude }}], {
                    title: '{{ $bus->bus_number }}'
                });

                markers.push(marker{{ $bus->id }});
            @endforeach;

            // Use L.layerGroup to add all markers to the map
            var markerGroup = L.layerGroup(markers);
            markerGroup.addTo(map);
        }

        function onBusSelectChange() {
            var selectedBusId = document.getElementById('busSelect').value;

            // Hide all markers
            markers.forEach(function(marker) {
                marker.setOpacity(0);
            });

            // Show the selected marker
            if (selectedBusId) {
                var selectedOption = document.getElementById('busSelect').options[document.getElementById('busSelect').selectedIndex];
                var latitude = selectedOption.getAttribute('data-latitude');
                var longitude = selectedOption.getAttribute('data-longitude');

                var selectedMarker = markers.find(function(marker) {
                    return marker.getLatLng().lat === parseFloat(latitude) && marker.getLatLng().lng === parseFloat(longitude);
                });

                if (selectedMarker) {
                    selectedMarker.setOpacity(1);
                    map.setView(selectedMarker.getLatLng(), 14);
                }
            }
        }

        // Initialize the map when the page is loaded
        document.addEventListener('DOMContentLoaded', function () {
             if (typeof initMap === 'function') {
            initMap();
     }
});

        </script>
    </body>
</x-app-layout>


<style>
    #map {
    height: 600px;
}

    </style>