<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Equipment;

class EquipmentSeeder extends Seeder
{
    public function run(): void
    {
        $equipments = [
            ['name' => 'Treadmill Pro 3000', 'category' => 'Cardio', 'status' => 'good', 'quantity' => 5, 'description' => 'Treadmill bermotor dengan kecepatan 0-20 km/h dan incline 0-15%.'],
            ['name' => 'Treadmill Basic', 'category' => 'Cardio', 'status' => 'maintenance', 'quantity' => 2, 'description' => 'Treadmill standar dengan kecepatan 0-16 km/h.'],
            ['name' => 'Stationary Bike', 'category' => 'Cardio', 'status' => 'good', 'quantity' => 4, 'description' => 'Sepeda statis dengan resistance adjustable.'],
            ['name' => 'Elliptical Machine', 'category' => 'Cardio', 'status' => 'good', 'quantity' => 3, 'description' => 'Mesin elliptical untuk latihan low-impact.'],
            ['name' => 'Rowing Machine', 'category' => 'Cardio', 'status' => 'good', 'quantity' => 2, 'description' => 'Mesin rowing untuk full-body workout.'],
            ['name' => 'Dumbbell Set (2-40kg)', 'category' => 'Free Weight', 'status' => 'good', 'quantity' => 1, 'description' => 'Set dumbbell lengkap dari 2 kg hingga 40 kg.'],
            ['name' => 'Barbell Set', 'category' => 'Free Weight', 'status' => 'good', 'quantity' => 3, 'description' => 'Barbell dengan plate dari 1.25 kg hingga 20 kg.'],
            ['name' => 'EZ Bar', 'category' => 'Free Weight', 'status' => 'good', 'quantity' => 4, 'description' => 'EZ bar untuk bicep curl dan tricep workout.'],
            ['name' => 'Weight Plate Rack', 'category' => 'Free Weight', 'status' => 'good', 'quantity' => 2, 'description' => 'Rak plate olympic.'],
            ['name' => 'Lat Pulldown Machine', 'category' => 'Resistance', 'status' => 'good', 'quantity' => 2, 'description' => 'Mesin lat pulldown dengan cable system.'],
            ['name' => 'Cable Crossover Machine', 'category' => 'Resistance', 'status' => 'good', 'quantity' => 1, 'description' => 'Mesin cable crossover untuk full-body workout.'],
            ['name' => 'Chest Press Machine', 'category' => 'Resistance', 'status' => 'good', 'quantity' => 2, 'description' => 'Mesin chest press pneumatic.'],
            ['name' => 'Leg Press Machine', 'category' => 'Resistance', 'status' => 'damaged', 'quantity' => 1, 'description' => 'Mesin leg press 45 derajat.'],
            ['name' => 'Smith Machine', 'category' => 'Resistance', 'status' => 'good', 'quantity' => 1, 'description' => 'Smith machine dengan guided barbell.'],
            ['name' => 'Pull-Up Bar', 'category' => 'Functional', 'status' => 'good', 'quantity' => 3, 'description' => 'Wall-mounted pull-up bar.'],
            ['name' => 'Boxing Bag', 'category' => 'Boxing', 'status' => 'good', 'quantity' => 4, 'description' => 'Hanging heavy boxing bag 30 kg.'],
            ['name' => 'Speed Bag', 'category' => 'Boxing', 'status' => 'good', 'quantity' => 2, 'description' => 'Speed bag platform.'],
            ['name' => 'Yoga Mat', 'category' => 'Functional', 'status' => 'good', 'quantity' => 20, 'description' => 'Matras yoga anti-slip.'],
            ['name' => 'Resistance Band Set', 'category' => 'Functional', 'status' => 'good', 'quantity' => 10, 'description' => 'Set resistance band dari light hingga heavy.'],
            ['name' => 'Kettlebell Set', 'category' => 'Functional', 'status' => 'good', 'quantity' => 1, 'description' => 'Set kettlebell dari 4 kg hingga 32 kg.'],
        ];

        foreach ($equipments as $equipment) {
            Equipment::updateOrCreate(
                ['name' => $equipment['name']],
                $equipment
            );
        }
    }
}
