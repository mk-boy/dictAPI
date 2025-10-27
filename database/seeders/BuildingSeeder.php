<?php

namespace Database\Seeders;

use App\Models\Building;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BuildingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Building::create([
            'address' => 'г. Москва, ул. Ленина, д. 1, офис 3',
            'latitude' => 55.7558,
            'longitude' => 37.6173
        ]);
        
        Building::create([
            'address' => 'г. Москва, ул. Блюхера, д. 32/1',
            'latitude' => 55.751244,
            'longitude' => 37.618423
        ]);
        
        Building::create([
            'address' => 'г. Санкт-Петербург, Невский проспект, д. 28',
            'latitude' => 59.9343,
            'longitude' => 30.3351
        ]);
        
        Building::create([
            'address' => 'г. Москва, Арбат, д. 10',
            'latitude' => 55.7524,
            'longitude' => 37.5998
        ]);
        
        Building::create([
            'address' => 'г. Екатеринбург, ул. Ленина, д. 50а',
            'latitude' => 56.8431,
            'longitude' => 60.6454
        ]);
    }
}
