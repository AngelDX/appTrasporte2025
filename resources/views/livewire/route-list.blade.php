<div class="route-list-container">
    <div class="search-box">
        <input
            type="text"
            wire:model.live.debounce.300ms="searchTerm"
            placeholder="Buscar ruta..."
            class="search-input"
        >
        @if($searchTerm)
            <button wire:click="$set('searchTerm', '')" class="clear-btn">✕</button>
        @endif
    </div>

    <div class="routes-grid">
        @forelse($this->routes as $route)
            <div
                class="route-card {{ $selectedRouteId === $route->id ? 'selected' : '' }}"
                wire:click="selectRoute({{ $route->id }})"
            >
                <div class="route-color-indicator" style="background-color: {{ $route->color }}"></div>
                <div class="route-info">
                    <h3 class="route-number">Ruta {{ $route->number }}</h3>
                    <p class="route-name">{{ $route->name }}</p>
                    <p class="route-description">{{ Str::limit($route->description, 60) }}</p>
                    <div class="route-meta">
                        <span class="badge">
                            <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10zm0-7a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"/>
                            </svg>
                            {{ $route->stops->count() }} paradas
                        </span>
                        <span class="badge badge-active">
                            @if($route->is_active)
                                ✓ Activa
                            @else
                                ✕ Inactiva
                            @endif
                        </span>
                    </div>
                </div>
            </div>
        @empty
            <div class="no-results">
                <svg width="48" height="48" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/>
                </svg>
                <p>No se encontraron rutas</p>
            </div>
        @endforelse
    </div>

    <style>
        .route-list-container {
            padding: 20px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .search-box {
            position: relative;
            margin-bottom: 30px;
        }

        .search-input {
            width: 100%;
            padding: 15px 45px 15px 20px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 16px;
            transition: all 0.3s;
        }

        .search-input:focus {
            outline: none;
            border-color: #4CAF50;
            box-shadow: 0 0 0 3px rgba(76, 175, 80, 0.1);
        }

        .clear-btn {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: #f0f0f0;
            border: none;
            color: #666;
            cursor: pointer;
            font-size: 18px;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
        }

        .clear-btn:hover {
            background: #e0e0e0;
            color: #333;
        }

        .routes-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }

        .route-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            cursor: pointer;
            transition: all 0.3s;
            border: 2px solid #f0f0f0;
            display: flex;
            gap: 15px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .route-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            border-color: #e0e0e0;
        }

        .route-card.selected {
            border-color: #4CAF50;
            background: #f1f8f4;
            box-shadow: 0 8px 20px rgba(76, 175, 80, 0.2);
        }

        .route-color-indicator {
            width: 6px;
            border-radius: 3px;
            flex-shrink: 0;
        }

        .route-info {
            flex: 1;
        }

        .route-number {
            font-size: 18px;
            font-weight: bold;
            color: #333;
            margin: 0 0 8px 0;
        }

        .route-name {
            font-size: 14px;
            color: #666;
            margin: 0 0 8px 0;
            font-weight: 500;
        }

        .route-description {
            font-size: 13px;
            color: #999;
            margin: 0 0 12px 0;
            line-height: 1.4;
        }

        .route-meta {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 12px;
            background: #f5f5f5;
            border-radius: 20px;
            font-size: 12px;
            color: #666;
        }

        .badge svg {
            width: 14px;
            height: 14px;
        }

        .badge-active {
            background: #e8f5e9;
            color: #4CAF50;
        }

        .no-results {
            grid-column: 1 / -1;
            text-align: center;
            padding: 60px 20px;
            color: #999;
        }

        .no-results svg {
            opacity: 0.3;
            margin-bottom: 20px;
        }

        .no-results p {
            font-size: 16px;
            margin: 0;
        }
    </style>
</div>
