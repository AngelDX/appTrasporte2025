<div>
    <div id="map" wire:ignore style="height: 100vh; width: 100%;"></div>

    <div class="route-panel">
        <h2>🚌 Rutas de Colectivos</h2>

        <div class="search-box">
            <input
                type="text"
                wire:model.live.debounce.300ms="searchTerm"
                placeholder="Buscar ruta..."
                class="search-input"
            >
            @if($searchTerm)
                <button wire:click="clearSearch" class="clear-btn">✕</button>
            @endif
        </div>

        <div id="routes-list">
            @forelse($routes as $route)
                <div
                    class="route-item {{ $selectedRouteId === $route['id'] ? 'active' : '' }}"
                    style="border-left-color: {{ $route['color'] }}"
                    wire:click="selectRoute({{ $route['id'] }})"
                >
                    <div class="route-number">Ruta {{ $route['number'] }}</div>
                    <div class="route-name">{{ $route['name'] }}</div>
                    <div class="stops-count">{{ count($route['stops']) }} paradas</div>
                </div>
            @empty
                <p class="no-results">No se encontraron rutas</p>
            @endforelse
        </div>
    </div>

    @push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        #map { position: fixed; top: 0; left: 0; }

        .route-panel {
            position: fixed;
            top: 20px;
            right: 20px;
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
            z-index: 1000;
            width: 320px;
            max-height: 85vh;
            overflow-y: auto;
        }

        h2 {
            margin-bottom: 15px;
            font-size: 20px;
            color: #333;
        }

        .search-box {
            position: relative;
            margin-bottom: 15px;
        }

        .search-input {
            width: 100%;
            padding: 10px 35px 10px 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.3s;
        }

        .search-input:focus {
            outline: none;
            border-color: #4CAF50;
        }

        .clear-btn {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #999;
            cursor: pointer;
            font-size: 16px;
            padding: 5px;
        }

        .clear-btn:hover { color: #333; }

        .route-item {
            padding: 12px;
            margin: 8px 0;
            cursor: pointer;
            border-radius: 8px;
            border-left: 4px solid;
            transition: all 0.3s;
            background: #fafafa;
        }

        .route-item:hover {
            background: #f0f0f0;
            transform: translateX(-3px);
        }

        .route-item.active {
            background: #e3f2fd;
            box-shadow: 0 2px 8px rgba(33, 150, 243, 0.3);
        }

        .route-number {
            font-weight: bold;
            font-size: 16px;
            color: #333;
            margin-bottom: 4px;
        }

        .route-name {
            font-size: 13px;
            color: #666;
            margin-bottom: 4px;
        }

        .stops-count {
            font-size: 12px;
            color: #999;
        }

        .no-results {
            text-align: center;
            color: #999;
            padding: 20px;
            font-size: 14px;
        }
    </style>
    @endpush

    @push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        document.addEventListener('livewire:init', () => {
            let map = L.map('map').setView([-15.4969, -70.1322], 13);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors'
            }).addTo(map);

            let routeLayers = {};
            let currentRouteId = null;

            function clearAllLayers() {
                Object.values(routeLayers).forEach(layer => {
                    map.removeLayer(layer);
                });
            }

            function displayRoute(routeId) {
                const routes = @json($routes);
                const route = routes.find(r => r.id === routeId);

                if (!route) return;

                const routeGroup = L.layerGroup();

                // Dibujar línea de ruta
                if (route.points.length > 0) {
                    const polyline = L.polyline(
                        route.points.map(p => [p.lat, p.lng]),
                        {
                            color: route.color,
                            weight: 5,
                            opacity: 0.8,
                            smoothFactor: 1
                        }
                    );
                    routeGroup.addLayer(polyline);
                }

                // Agregar marcadores de paradas
                route.stops.forEach((stop, index) => {
                    const marker = L.circleMarker([stop.lat, stop.lng], {
                        radius: 10,
                        fillColor: route.color,
                        color: '#fff',
                        weight: 3,
                        opacity: 1,
                        fillOpacity: 0.9
                    });

                    marker.bindPopup(`
                        <div style="font-family: Arial, sans-serif;">
                            <b style="font-size: 14px; color: ${route.color};">
                                ${stop.name}
                            </b><br>
                            <span style="font-size: 12px; color: #666;">
                                Ruta ${route.number} - Parada ${stop.order}
                            </span><br>
                            ${stop.estimated_minutes > 0 ?
                                `<span style="font-size: 11px; color: #999;">
                                    ⏱ ${stop.estimated_minutes} min desde parada anterior
                                </span>`
                                : ''}
                        </div>
                    `);

                    routeGroup.addLayer(marker);
                });

                routeLayers[routeId] = routeGroup;
                routeGroup.addTo(map);

                // Ajustar vista
                if (route.points.length > 0) {
                    const bounds = L.latLngBounds(route.points.map(p => [p.lat, p.lng]));
                    map.fitBounds(bounds, { padding: [50, 50] });
                }
            }

            // Escuchar evento de selección de ruta
            Livewire.on('route-selected', (event) => {
                clearAllLayers();

                if (event.routeId) {
                    displayRoute(event.routeId);
                    currentRouteId = event.routeId;
                } else {
                    currentRouteId = null;
                    map.setView([-15.4969, -70.1322], 13);
                }
            });

            // Actualizar rutas cuando cambia la búsqueda
            Livewire.on('routes-updated', () => {
                clearAllLayers();
                currentRouteId = null;
                map.setView([-15.4969, -70.1322], 13);
            });
        });
    </script>
    @endpush
</div>
