<div>
    @if($route)
        <div class="route-details-container">
            <div class="route-header" style="border-left-color: {{ $route->color }}">
                <div class="back-button">
                    <a href="{{ route('bus-routes.map') }}" wire:navigate>
                        ← Volver al mapa
                    </a>
                </div>

                <div class="route-title-section">
                    <div class="route-badge" style="background-color: {{ $route->color }}">
                        Ruta {{ $route->number }}
                    </div>
                    <h1>{{ $route->name }}</h1>
                    <p class="route-desc">{{ $route->description }}</p>
                </div>
            </div>

            <div class="content-grid">
                <!-- Mapa -->
                <div class="map-section">
                    <div id="route-map" wire:ignore></div>
                </div>

                <!-- Información de paradas -->
                <div class="stops-section">
                    <h2>📍 Paradas de la ruta</h2>
                    <div class="stops-list">
                        @foreach($route->stops as $stop)
                            <div class="stop-item">
                                <div class="stop-number" style="background-color: {{ $route->color }}">
                                    {{ $stop->pivot->order }}
                                </div>
                                <div class="stop-info">
                                    <h3>{{ $stop->name }}</h3>
                                    <p class="stop-address">{{ $stop->address }}</p>
                                    @if($stop->pivot->estimated_minutes > 0)
                                        <p class="stop-time">
                                            ⏱ {{ $stop->pivot->estimated_minutes }} min desde parada anterior
                                        </p>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Resumen de tiempo total -->
                    <div class="route-summary">
                        <div class="summary-item">
                            <strong>Total de paradas:</strong>
                            <span>{{ $route->stops->count() }}</span>
                        </div>
                        <div class="summary-item">
                            <strong>Tiempo estimado:</strong>
                            <span>{{ $route->stops->sum('pivot.estimated_minutes') }} min</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @push('styles')
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
        <style>
            body {
                background: #f5f5f5;
                margin: 0;
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            }

            .route-details-container {
                max-width: 1400px;
                margin: 0 auto;
                padding: 20px;
            }

            .route-header {
                background: white;
                padding: 30px;
                border-radius: 12px;
                margin-bottom: 20px;
                border-left: 6px solid;
                box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            }

            .back-button {
                margin-bottom: 20px;
            }

            .back-button a {
                color: #666;
                text-decoration: none;
                display: inline-flex;
                align-items: center;
                gap: 5px;
                padding: 8px 16px;
                border-radius: 8px;
                transition: all 0.3s;
            }

            .back-button a:hover {
                background: #f0f0f0;
                color: #333;
            }

            .route-title-section {
                display: flex;
                flex-direction: column;
                gap: 10px;
            }

            .route-badge {
                display: inline-block;
                padding: 8px 16px;
                border-radius: 20px;
                color: white;
                font-weight: bold;
                font-size: 14px;
                width: fit-content;
            }

            .route-title-section h1 {
                margin: 0;
                font-size: 32px;
                color: #333;
            }

            .route-desc {
                margin: 0;
                color: #666;
                font-size: 16px;
            }

            .content-grid {
                display: grid;
                grid-template-columns: 1fr 400px;
                gap: 20px;
            }

            @media (max-width: 1024px) {
                .content-grid {
                    grid-template-columns: 1fr;
                }
            }

            .map-section {
                background: white;
                border-radius: 12px;
                overflow: hidden;
                box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            }

            #route-map {
                height: 600px;
                width: 100%;
            }

            .stops-section {
                background: white;
                border-radius: 12px;
                padding: 25px;
                box-shadow: 0 2px 8px rgba(0,0,0,0.1);
                height: fit-content;
            }

            .stops-section h2 {
                margin: 0 0 20px 0;
                font-size: 20px;
                color: #333;
            }

            .stops-list {
                display: flex;
                flex-direction: column;
                gap: 15px;
                margin-bottom: 25px;
            }

            .stop-item {
                display: flex;
                gap: 15px;
                padding: 15px;
                background: #f9f9f9;
                border-radius: 10px;
                transition: all 0.3s;
            }

            .stop-item:hover {
                background: #f0f0f0;
                transform: translateX(5px);
            }

            .stop-number {
                width: 40px;
                height: 40px;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                font-weight: bold;
                flex-shrink: 0;
            }

            .stop-info {
                flex: 1;
            }

            .stop-info h3 {
                margin: 0 0 5px 0;
                font-size: 16px;
                color: #333;
            }

            .stop-address {
                margin: 0;
                font-size: 13px;
                color: #999;
            }

            .stop-time {
                margin: 5px 0 0 0;
                font-size: 12px;
                color: #666;
            }

            .route-summary {
                padding: 20px;
                background: #f0f7ff;
                border-radius: 10px;
                border: 1px solid #d0e7ff;
            }

            .summary-item {
                display: flex;
                justify-content: space-between;
                padding: 10px 0;
                border-bottom: 1px solid #e0e0e0;
            }

            .summary-item:last-child {
                border-bottom: none;
            }

            .summary-item strong {
                color: #333;
            }

            .summary-item span {
                color: #666;
                font-weight: 500;
            }
        </style>
        @endpush

        @push('scripts')
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const route = @json([
                    'color' => $route->color,
                    'stops' => $route->stops->map(fn($s) => [
                        'name' => $s->name,
                        'lat' => (float) $s->latitude,
                        'lng' => (float) $s->longitude,
                        'order' => $s->pivot->order,
                    ]),
                    'points' => $route->routePoints->map(fn($p) => [
                        'lat' => (float) $p->latitude,
                        'lng' => (float) $p->longitude,
                    ])
                ]);

                // Calcular centro del mapa
                const centerLat = route.stops.reduce((sum, s) => sum + s.lat, 0) / route.stops.length;
                const centerLng = route.stops.reduce((sum, s) => sum + s.lng, 0) / route.stops.length;

                const map = L.map('route-map').setView([centerLat, centerLng], 13);

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '© OpenStreetMap contributors'
                }).addTo(map);

                // Dibujar línea de ruta
                if (route.points.length > 0) {
                    const polyline = L.polyline(
                        route.points.map(p => [p.lat, p.lng]),
                        {
                            color: route.color,
                            weight: 5,
                            opacity: 0.8
                        }
                    ).addTo(map);

                    // Ajustar vista a la ruta
                    map.fitBounds(polyline.getBounds(), { padding: [50, 50] });
                }

                // Agregar marcadores de paradas
                route.stops.forEach(stop => {
                    const marker = L.circleMarker([stop.lat, stop.lng], {
                        radius: 12,
                        fillColor: route.color,
                        color: '#fff',
                        weight: 3,
                        opacity: 1,
                        fillOpacity: 0.9
                    }).addTo(map);

                    marker.bindPopup(`
                        <div style="font-family: Arial, sans-serif;">
                            <b style="font-size: 14px; color: ${route.color};">
                                Parada ${stop.order}
                            </b><br>
                            <span style="font-size: 13px; color: #333;">
                                ${stop.name}
                            </span>
                        </div>
                    `);
                });
            });
        </script>
        @endpush
    @else
        <div class="not-found">
            <h1>Ruta no encontrada</h1>
            <p>La ruta que buscas no existe o ha sido eliminada.</p>
            <a href="{{ route('bus-routes.map') }}" wire:navigate>Volver al mapa</a>
        </div>

        <style>
            .not-found {
                text-align: center;
                padding: 100px 20px;
            }

            .not-found h1 {
                font-size: 32px;
                color: #333;
                margin-bottom: 15px;
            }

            .not-found p {
                color: #666;
                margin-bottom: 30px;
            }

            .not-found a {
                display: inline-block;
                padding: 12px 24px;
                background: #4CAF50;
                color: white;
                text-decoration: none;
                border-radius: 8px;
                transition: all 0.3s;
            }

            .not-found a:hover {
                background: #45a049;
                transform: translateY(-2px);
            }
        </style>
    @endif
</div>
