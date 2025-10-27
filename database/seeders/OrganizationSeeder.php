<?php

namespace Database\Seeders;

use App\Models\Organization;
use App\Models\OrganizationPhone;
use App\Models\Activity;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OrganizationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $activities = Activity::all()->keyBy('name');
        
        // Organization 1
        $org1 = Organization::create([
            'name' => 'ООО "Рога и Копыта"',
            'building_id' => 1
        ]);
        
        OrganizationPhone::create(['organization_id' => $org1->id, 'phone' => '2-222-222']);
        OrganizationPhone::create(['organization_id' => $org1->id, 'phone' => '3-333-333']);
        
        $org1->activities()->attach([
            $activities['Молочная продукция']->id,
            $activities['Мясная продукция']->id
        ]);
        
        // Organization 2
        $org2 = Organization::create([
            'name' => 'ООО "Авто Прокат"',
            'building_id' => 2
        ]);
        
        OrganizationPhone::create(['organization_id' => $org2->id, 'phone' => '8-923-666-13-13']);
        OrganizationPhone::create(['organization_id' => $org2->id, 'phone' => '8-999-123-45-67']);
        
        $org2->activities()->attach([
            $activities['Грузовые']->id,
            $activities['Легковые']->id
        ]);
        
        // Organization 3
        $org3 = Organization::create([
            'name' => 'ООО "Молочный Двор"',
            'building_id' => 1
        ]);
        
        OrganizationPhone::create(['organization_id' => $org3->id, 'phone' => '8-800-555-35-35']);
        
        $org3->activities()->attach([
            $activities['Молочная продукция']->id
        ]);
        
        // Organization 4
        $org4 = Organization::create([
            'name' => 'ООО "АвтоЗапчасти Плюс"',
            'building_id' => 3
        ]);
        
        OrganizationPhone::create(['organization_id' => $org4->id, 'phone' => '4-444-444']);
        OrganizationPhone::create(['organization_id' => $org4->id, 'phone' => '5-555-555']);
        
        $org4->activities()->attach([
            $activities['Запчасти']->id,
            $activities['Аксессуары']->id
        ]);
        
        // Organization 5
        $org5 = Organization::create([
            'name' => 'ООО "Свежие Овощи"',
            'building_id' => 2
        ]);
        
        OrganizationPhone::create(['organization_id' => $org5->id, 'phone' => '6-666-666']);
        
        $org5->activities()->attach([
            $activities['Еда']->id
        ]);
        
        // Organization 6
        $org6 = Organization::create([
            'name' => 'ООО "Мясная Лавка"',
            'building_id' => 4
        ]);
        
        OrganizationPhone::create(['organization_id' => $org6->id, 'phone' => '7-777-777']);
        OrganizationPhone::create(['organization_id' => $org6->id, 'phone' => '8-888-888']);
        
        $org6->activities()->attach([
            $activities['Мясная продукция']->id
        ]);
    }
}
