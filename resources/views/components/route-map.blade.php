@props(['mapId' => 'shipmentMap', 'heightClass' => 'h-80', 'points' => [], 'hasCurrentLocation' => true])

<div class="relative w-full {{ $heightClass }} rounded-xl overflow-hidden border border-[#FCE8ED]">
    <div id="{{ $mapId }}" class="w-full h-full z-0"></div>

    <!-- Map Legend -->
    <div class="absolute bottom-3 left-3 z-[400] bg-white/95 backdrop-blur px-3 py-2 rounded-xl shadow-md border border-[#FCE8ED] text-[11px] space-y-1 pointer-events-auto">
        <div class="font-bold text-[#24212A] mb-1">Map Legend</div>
        <div class="flex items-center gap-2">
            <span class="w-3 h-3 rounded-full bg-[#A30D2D] border-2 border-white shadow-xs inline-block"></span>
            <span class="text-slate-600">Origin (Sender)</span>
        </div>
        <div class="flex items-center gap-2">
            <span class="w-3 h-3 rounded-full bg-[#D97706] border-2 border-white shadow-xs inline-block"></span>
            <span class="text-slate-600">Current Location</span>
        </div>
        <div class="flex items-center gap-2">
            <span class="w-3 h-3 rounded-full bg-[#059669] border-2 border-white shadow-xs inline-block"></span>
            <span class="text-slate-600">Destination (Recipient)</span>
        </div>
        <div class="flex items-center gap-2 pt-0.5">
            <span class="w-4 border-t-2 border-dashed border-[#A30D2D] inline-block"></span>
            <span class="text-slate-600">Shipment Route</span>
        </div>
    </div>

    @if(count($points) === 0)
        <div class="absolute inset-0 z-[450] flex items-center justify-center bg-[#FFF9F5]/85 backdrop-blur-xs p-6 text-center">
            <div class="max-w-xs space-y-1">
                <p class="text-sm font-bold text-[#24212A]">Coordinates Not Available</p>
                <p class="text-xs text-slate-500">Origin and destination coordinates have not been set for this shipment yet.</p>
            </div>
        </div>
    @elseif(!$hasCurrentLocation)
        <div class="absolute top-3 left-3 z-[400] bg-white/95 backdrop-blur px-3 py-1.5 rounded-xl shadow border border-amber-200 text-[11px] text-amber-800 font-semibold">
            Current location has not been updated yet
        </div>
    @endif
</div>

@push('styles')
<style>
    .leaflet-container {
        width: 100%;
        height: 100%;
        background: #AADAFF;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }
    .leaflet-tile-container img {
        image-rendering: -webkit-optimize-contrast;
    }
</style>
@endpush

@push('scripts')
<script>
(function() {
    const points = @json($points);
    const southWest = L.latLng(-80, -179.9);
    const northEast = L.latLng(80, 179.9);
    const worldBounds = L.latLngBounds(southWest, northEast);

    const map = L.map('{{ $mapId }}', {
        center: [20, 45],
        zoom: 2,
        minZoom: 1,
        maxZoom: 18,
        zoomControl: true,
        scrollWheelZoom: true,
        doubleClickZoom: true,
        dragging: true,
        touchZoom: true,
        boxZoom: true,
        worldCopyJump: false,
        zoomSnap: 0.25,
        zoomDelta: 0.5,
        wheelPxPerZoomLevel: 120,
        wheelDebounceTime: 20,
        inertia: true,
        inertiaDeceleration: 2400,
        inertiaMaxSpeed: 1800,
        zoomAnimation: true,
        fadeAnimation: true,
        markerZoomAnimation: true
    });

    // Topographic layer (light green land + turquoise ocean) as default
    const googleTopo = L.tileLayer('https://{s}.google.com/vt/lyrs=p&hl=id&x={x}&y={y}&z={z}&scale=2', {
        minZoom: 1,
        maxZoom: 18,
        tileSize: 256,
        noWrap: false,
        keepBuffer: 4,
        updateWhenIdle: false,
        subdomains: ['mt0', 'mt1', 'mt2', 'mt3'],
        attribution: '&copy; Google Maps | &copy; OpenStreetMap contributors'
    });

    const googleStreets = L.tileLayer('https://{s}.google.com/vt/lyrs=m&hl=id&x={x}&y={y}&z={z}&scale=2', {
        minZoom: 1,
        maxZoom: 18,
        tileSize: 256,
        noWrap: false,
        keepBuffer: 4,
        updateWhenIdle: false,
        subdomains: ['mt0', 'mt1', 'mt2', 'mt3'],
        attribution: '&copy; Google Maps'
    });

    const osmStandard = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        minZoom: 1,
        maxZoom: 18,
        noWrap: false,
        detectRetina: true,
        keepBuffer: 4,
        attribution: '&copy; OpenStreetMap contributors'
    });

    googleTopo.addTo(map);

    L.control.layers({
        'Topographic': googleTopo,
        'Google Maps': googleStreets,
        'OpenStreetMap': osmStandard
    }).addTo(map);

    if (points.length > 0) {
        const coords = points.map(p => [p.lat, p.lng]);

        const routeLine = L.polyline(coords, {
            color: '#A30D2D',
            weight: 3.5,
            opacity: 0.9,
            dashArray: '7, 6',
            smoothFactor: 1.5
        }).addTo(map);

        points.forEach((p, idx) => {
            let color = '#24212A';
            let size = 12;
            if (p.type === 'origin') { color = '#A30D2D'; size = 18; }
            else if (p.type === 'current') { color = '#D97706'; size = 18; }
            else if (p.type === 'destination') { color = '#059669'; size = 18; }

            const dotIcon = L.divIcon({
                className: 'draggable-route-dot',
                html: `<div style="width:${size}px;height:${size}px;border-radius:9999px;background:${color};border:2.5px solid #ffffff;box-shadow:0 2px 6px rgba(0,0,0,0.3);cursor:grab;"></div>`,
                iconSize: [size, size],
                iconAnchor: [size / 2, size / 2],
                popupAnchor: [0, -(size / 2)]
            });

            const marker = L.marker([p.lat, p.lng], {
                icon: dotIcon,
                draggable: true
            }).addTo(map);

            const formattedTime = p.time ? new Date(p.time).toLocaleString() : 'Not updated yet';
            const statusText = (p.status || '').replaceAll('_', ' ').toUpperCase();

            marker.bindPopup(`
                <div style="font-family: 'Plus Jakarta Sans', sans-serif; min-width: 190px; line-height: 1.45;">
                    <div style="font-size:10px; font-weight:800; text-transform:uppercase; color:${color}; letter-spacing:0.04em;">
                        ${p.role_label || p.type}
                    </div>
                    <div style="font-size:12px; font-weight:800; color:#24212A; margin-top:2px;">
                        ${p.shipment_id || ''}
                    </div>
                    <div style="font-size:11px; color:#475569; margin-top:4px;">
                        <strong>Party:</strong> ${p.party_name || '-'}<br>
                        <strong>Address:</strong> ${p.address || p.name}<br>
                        <strong>City/Country:</strong> ${p.city_country || '-'}<br>
                        <strong>Status:</strong> <span style="color:#A30D2D; font-weight:700;">${statusText}</span><br>
                        <strong>Updated:</strong> ${formattedTime}
                    </div>
                </div>
            `);

            marker.on('drag', function(e) {
                const pos = e.target.getLatLng();
                coords[idx] = [pos.lat, pos.lng];
                p.lat = pos.lat;
                p.lng = pos.lng;
                routeLine.setLatLngs(coords);
            });

            marker.on('click', function() {
                map.flyTo([p.lat, p.lng], Math.max(map.getZoom(), 5.5), {
                    duration: 0.8,
                    easeLinearity: 0.25
                });
            });
        });

        map.fitBounds(coords, {
            padding: [45, 45],
            maxZoom: 6
        });
    }

    setTimeout(() => map.invalidateSize(), 150);
    window.addEventListener('resize', () => map.invalidateSize());
})();
</script>
@endpush
