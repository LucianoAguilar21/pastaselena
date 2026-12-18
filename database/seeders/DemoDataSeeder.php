<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Product;
use App\Models\Rubro;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $rubros = [
            'Rotisería' => ['Pizza muzzarella', 'Empanada de carne', 'Empanada de jamón y queso'],
            'Pastas' => ['Fideos caseros (kg)', 'Ñoquis (kg)', 'Ravioles (plancha)'],
            'Merienda' => ['Rosquitas (docena)', 'Facturas (docena)'],
            'Bebidas' => ['Gaseosa 1.5L', 'Agua 500ml'],
        ];

        $prices = [8500, 1200, 1200, 3500, 3800, 5200, 2500, 4500, 2800, 1000];

        $i = 0;
        foreach ($rubros as $rubroName => $products) {
            $rubro = Rubro::create([
                'name' => $rubroName,
                'slug' => Str::slug($rubroName),
                'is_active' => true,
            ]);

            foreach ($products as $productName) {
                Product::create([
                    'rubro_id' => $rubro->id,
                    'name' => $productName,
                    'price' => $prices[$i++] ?? 1000,
                    'is_active' => true,
                ]);
            }
        }

        Client::create(['name' => 'Consumidor Final']);
        Client::create(['name' => 'Juan Pérez', 'phone' => '11-5555-0001', 'address' => 'San Martín 123']);
    }
}
