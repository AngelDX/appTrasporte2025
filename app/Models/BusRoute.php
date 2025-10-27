<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BusRoute extends Model
{
    protected $fillable = ['name', 'number', 'color', 'description', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function stops(): BelongsToMany
    {
        return $this->belongsToMany(BusStop::class, 'bus_route_stops')
                    ->withPivot('order', 'estimated_minutes')
                    ->orderBy('bus_route_stops.order');
    }

    public function routePoints(): HasMany
    {
        return $this->hasMany(RoutePoint::class)->orderBy('sequence');
    }
}
