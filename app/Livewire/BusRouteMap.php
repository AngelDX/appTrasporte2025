<?php

namespace App\Livewire;

use App\Models\BusRoute;
use Livewire\Component;

class BusRouteMap extends Component{

    public $routes = [];
    public $selectedRouteId = null;
    public $searchTerm = '';

    public function mount(){
        $this->loadRoutes();
    }

    public function loadRoutes()
    {
        $query = BusRoute::with(['stops', 'routePoints'])
                         ->where('is_active', true);

        if ($this->searchTerm) {
            $query->where(function($q) {
                $q->where('name', 'like', '%' . $this->searchTerm . '%')
                  ->orWhere('number', 'like', '%' . $this->searchTerm . '%');
            });
        }

        $this->routes = $query->get()->map(function ($route) {
            return [
                'id' => $route->id,
                'name' => $route->name,
                'number' => $route->number,
                'color' => $route->color,
                'description' => $route->description,
                'stops' => $route->stops->map(fn($stop) => [
                    'id' => $stop->id,
                    'name' => $stop->name,
                    'lat' => (float) $stop->latitude,
                    'lng' => (float) $stop->longitude,
                    'address' => $stop->address,
                    'order' => $stop->pivot->order,
                    'estimated_minutes' => $stop->pivot->estimated_minutes,
                ])->toArray(),
                'points' => $route->routePoints->map(fn($point) => [
                    'lat' => (float) $point->latitude,
                    'lng' => (float) $point->longitude,
                ])->toArray(),
            ];
        })->toArray();
    }

    public function selectRoute($routeId)
    {
        $this->selectedRouteId = $this->selectedRouteId === $routeId ? null : $routeId;
        $this->dispatch('route-selected', routeId: $this->selectedRouteId);
    }

    public function updatedSearchTerm()
    {
        $this->loadRoutes();
        $this->selectedRouteId = null;
        $this->dispatch('routes-updated');
    }

    public function clearSearch()
    {
        $this->searchTerm = '';
        $this->loadRoutes();
        $this->dispatch('routes-updated');
    }

    public function render()
    {
        return view('livewire.bus-route-map');
    }
}
