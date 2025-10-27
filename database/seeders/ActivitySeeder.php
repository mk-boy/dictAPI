<?php

namespace Database\Seeders;

use App\Models\Activity;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ActivitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Level 1 activities
        $food = Activity::create(['name' => 'Еда', 'level' => 1]);
        $cars = Activity::create(['name' => 'Автомобили', 'level' => 1]);
        
        // Level 2 activities (under Еда)
        $meat = Activity::create([
            'name' => 'Мясная продукция',
            'parent_id' => $food->id,
            'level' => 2
        ]);
        $dairy = Activity::create([
            'name' => 'Молочная продукция',
            'parent_id' => $food->id,
            'level' => 2
        ]);
        
        // Level 2 activities (under Автомобили)
        $trucks = Activity::create([
            'name' => 'Грузовые',
            'parent_id' => $cars->id,
            'level' => 2
        ]);
        $carsLevel = Activity::create([
            'name' => 'Легковые',
            'parent_id' => $cars->id,
            'level' => 2
        ]);
        
        // Level 3 activities (under Легковые)
        Activity::create([
            'name' => 'Запчасти',
            'parent_id' => $carsLevel->id,
            'level' => 3
        ]);
        Activity::create([
            'name' => 'Аксессуары',
            'parent_id' => $carsLevel->id,
            'level' => 3
        ]);
    }
}
