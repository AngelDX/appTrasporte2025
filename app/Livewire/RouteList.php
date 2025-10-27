<?php

namespace App\Livewire;

use App\Models\BusRoute;
use Livewire\Component;
use Livewire\Attributes\Computed;

class RouteList extends Component{
    public $searchTerm = '';
    public $selectedRouteId = null;

    #[Computed]
    public function routes(){
        $query = BusRoute::where('is_active', true);

        if ($this->searchTerm) {
            $query->where(function($q) {
                $q->where('name', 'like', '%' . $this->searchTerm . '%')
                  ->orWhere('number', 'like', '%' . $this->searchTerm . '%');
            });
        }

        return $query->get();
    }

    public function selectRoute($routeId){
        $this->selectedRouteId = $this->selectedRouteId === $routeId ? null : $routeId;
        $this->dispatch('route-selected', routeId: $this->selectedRouteId);
    }

    public function render(){
        return view('livewire.route-list');
    }
}
