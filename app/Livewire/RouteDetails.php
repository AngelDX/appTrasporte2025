<?php

namespace App\Livewire;

use App\Models\BusRoute;
use Livewire\Component;

class RouteDetails extends Component{
    public ?BusRoute $route = null;
    public $routeId;

    public function mount($routeId = null){
        if ($routeId) {
            $this->loadRoute($routeId);
        }
    }

    public function loadRoute($routeId){
        $this->routeId = $routeId;
        $this->route = BusRoute::with(['stops', 'routePoints'])
                               ->find($routeId);
    }

    public function render(){
        return view('livewire.route-details');
    }
}
