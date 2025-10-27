<?php

namespace Database\Seeders;

use App\Models\BusRoute;
use App\Models\BusStop;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BusRouteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void {
        // Crear paradas en Juliaca
        $stops = [
            // Zona Centro
            ['name' => 'Plaza Bolognesi', 'lat' => -15.4969, 'lng' => -70.1322],
            ['name' => 'Terminal Terrestre Juliaca', 'lat' => -15.4756, 'lng' => -70.1289],
            ['name' => 'Mercado Santa Bárbara', 'lat' => -15.4950, 'lng' => -70.1360],
            ['name' => 'Plaza de Armas Juliaca', 'lat' => -15.5000, 'lng' => -70.1328],

            // Zona San José
            ['name' => 'Urb. San José', 'lat' => -15.4820, 'lng' => -70.1450],
            ['name' => 'Parque San José', 'lat' => -15.4835, 'lng' => -70.1465],

            // Zona San Martín
            ['name' => 'Av. Circunvalación', 'lat' => -15.5050, 'lng' => -70.1250],
            ['name' => 'Aeropuerto Inca Manco Cápac', 'lat' => -15.4670, 'lng' => -70.1580],

            // Zona Mercado
            ['name' => 'Mercado Túpac Amaru', 'lat' => -15.4920, 'lng' => -70.1300],
            ['name' => 'Hospital Carlos Monge Medrano', 'lat' => -15.4885, 'lng' => -70.1420],

            // Zona Universidad
            ['name' => 'Universidad Andina Néstor Cáceres', 'lat' => -15.4710, 'lng' => -70.1350],
            ['name' => 'Universidad Peruana Unión', 'lat' => -15.5420, 'lng' => -70.1750],

            // Zona Industrial
            ['name' => 'Parque Industrial', 'lat' => -15.4650, 'lng' => -70.1200],
            ['name' => 'Salida Puno', 'lat' => -15.5150, 'lng' => -70.1400],
        ];

        $busStops = [];
        foreach ($stops as $stop) {
            $busStops[] = BusStop::create([
                'name' => $stop['name'],
                'latitude' => $stop['lat'],
                'longitude' => $stop['lng'],
                'address' => 'Juliaca, Puno, Perú',
            ]);
        }

        // ========== RUTA 1: CENTRO - SAN JOSÉ ==========
        $route1 = BusRoute::create([
            'name' => 'Centro - San José',
            'number' => '1',
            'color' => '#FF0000',
            'description' => 'Conecta el centro de Juliaca con la urbanización San José',
            'is_active' => true,
        ]);

        $route1->stops()->attach($busStops[0]->id, ['order' => 1, 'estimated_minutes' => 0]); // Plaza Bolognesi
        $route1->stops()->attach($busStops[2]->id, ['order' => 2, 'estimated_minutes' => 5]); // Mercado Santa Bárbara
        $route1->stops()->attach($busStops[4]->id, ['order' => 3, 'estimated_minutes' => 8]); // Urb. San José
        $route1->stops()->attach($busStops[5]->id, ['order' => 4, 'estimated_minutes' => 10]); // Parque San José

        $routePoints1 = [
            ['lat' => -15.4969, 'lng' => -70.1322, 'seq' => 1],
            ['lat' => -15.4960, 'lng' => -70.1345, 'seq' => 2],
            ['lat' => -15.4950, 'lng' => -70.1360, 'seq' => 3],
            ['lat' => -15.4900, 'lng' => -70.1400, 'seq' => 4],
            ['lat' => -15.4820, 'lng' => -70.1450, 'seq' => 5],
            ['lat' => -15.4835, 'lng' => -70.1465, 'seq' => 6],
        ];

        foreach ($routePoints1 as $point) {
            $route1->routePoints()->create([
                'latitude' => $point['lat'],
                'longitude' => $point['lng'],
                'sequence' => $point['seq'],
            ]);
        }

        // ========== RUTA 2: TERMINAL - HOSPITAL ==========
        $route2 = BusRoute::create([
            'name' => 'Terminal - Hospital',
            'number' => '2',
            'color' => '#0000FF',
            'description' => 'Desde el Terminal Terrestre hasta el Hospital Carlos Monge Medrano',
            'is_active' => true,
        ]);

        $route2->stops()->attach($busStops[1]->id, ['order' => 1, 'estimated_minutes' => 0]); // Terminal
        $route2->stops()->attach($busStops[0]->id, ['order' => 2, 'estimated_minutes' => 6]); // Plaza Bolognesi
        $route2->stops()->attach($busStops[8]->id, ['order' => 3, 'estimated_minutes' => 10]); // Mercado Túpac Amaru
        $route2->stops()->attach($busStops[9]->id, ['order' => 4, 'estimated_minutes' => 15]); // Hospital

        $routePoints2 = [
            ['lat' => -15.4756, 'lng' => -70.1289, 'seq' => 1],
            ['lat' => -15.4850, 'lng' => -70.1300, 'seq' => 2],
            ['lat' => -15.4969, 'lng' => -70.1322, 'seq' => 3],
            ['lat' => -15.4920, 'lng' => -70.1300, 'seq' => 4],
            ['lat' => -15.4900, 'lng' => -70.1380, 'seq' => 5],
            ['lat' => -15.4885, 'lng' => -70.1420, 'seq' => 6],
        ];

        foreach ($routePoints2 as $point) {
            $route2->routePoints()->create([
                'latitude' => $point['lat'],
                'longitude' => $point['lng'],
                'sequence' => $point['seq'],
            ]);
        }

        // ========== RUTA 3: AEROPUERTO - CENTRO ==========
        $route3 = BusRoute::create([
            'name' => 'Aeropuerto - Centro',
            'number' => '3',
            'color' => '#00AA00',
            'description' => 'Conecta el Aeropuerto con el centro de Juliaca',
            'is_active' => true,
        ]);

        $route3->stops()->attach($busStops[7]->id, ['order' => 1, 'estimated_minutes' => 0]); // Aeropuerto
        $route3->stops()->attach($busStops[10]->id, ['order' => 2, 'estimated_minutes' => 5]); // UANCV
        $route3->stops()->attach($busStops[1]->id, ['order' => 3, 'estimated_minutes' => 10]); // Terminal
        $route3->stops()->attach($busStops[3]->id, ['order' => 4, 'estimated_minutes' => 15]); // Plaza de Armas

        $routePoints3 = [
            ['lat' => -15.4670, 'lng' => -70.1580, 'seq' => 1],
            ['lat' => -15.4700, 'lng' => -70.1450, 'seq' => 2],
            ['lat' => -15.4710, 'lng' => -70.1350, 'seq' => 3],
            ['lat' => -15.4756, 'lng' => -70.1289, 'seq' => 4],
            ['lat' => -15.4900, 'lng' => -70.1310, 'seq' => 5],
            ['lat' => -15.5000, 'lng' => -70.1328, 'seq' => 6],
        ];

        foreach ($routePoints3 as $point) {
            $route3->routePoints()->create([
                'latitude' => $point['lat'],
                'longitude' => $point['lng'],
                'sequence' => $point['seq'],
            ]);
        }

        // ========== RUTA 4: CIRCUNVALACIÓN ==========
        $route4 = BusRoute::create([
            'name' => 'Circunvalación',
            'number' => '4',
            'color' => '#FF6600',
            'description' => 'Ruta circular por la avenida circunvalación',
            'is_active' => true,
        ]);

        $route4->stops()->attach($busStops[3]->id, ['order' => 1, 'estimated_minutes' => 0]); // Plaza de Armas
        $route4->stops()->attach($busStops[6]->id, ['order' => 2, 'estimated_minutes' => 7]); // Av. Circunvalación
        $route4->stops()->attach($busStops[12]->id, ['order' => 3, 'estimated_minutes' => 12]); // Parque Industrial
        $route4->stops()->attach($busStops[1]->id, ['order' => 4, 'estimated_minutes' => 18]); // Terminal

        $routePoints4 = [
            ['lat' => -15.5000, 'lng' => -70.1328, 'seq' => 1],
            ['lat' => -15.5030, 'lng' => -70.1280, 'seq' => 2],
            ['lat' => -15.5050, 'lng' => -70.1250, 'seq' => 3],
            ['lat' => -15.4850, 'lng' => -70.1220, 'seq' => 4],
            ['lat' => -15.4650, 'lng' => -70.1200, 'seq' => 5],
            ['lat' => -15.4700, 'lng' => -70.1250, 'seq' => 6],
            ['lat' => -15.4756, 'lng' => -70.1289, 'seq' => 7],
        ];

        foreach ($routePoints4 as $point) {
            $route4->routePoints()->create([
                'latitude' => $point['lat'],
                'longitude' => $point['lng'],
                'sequence' => $point['seq'],
            ]);
        }
    }
}
