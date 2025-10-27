<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class BusStop extends Model
{
    protected $fillable = ['name', 'latitude', 'longitude', 'address'];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
    ];

    public function routes(): BelongsToMany
    {
        return $this->belongsToMany(BusRoute::class, 'bus_route_stops')
                    ->withPivot('order', 'estimated_minutes');
    }
}
