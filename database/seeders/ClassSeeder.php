<?php

namespace Database\Seeders;

use App\Models\GymClass;
use App\Models\User;
use Illuminate\Database\Seeder;

class ClassSeeder extends Seeder
{
    public function run(): void
    {
        $coach = User::where('email', 'coach@vocafit.ac.id')->first();
        if (!$coach) {
            $this->command->warn('Coach not found, skipping ClassSeeder.');
            return;
        }

        $classes = [
            [
                'name'             => 'Senam Aerobik Pagi',
                'type'             => 'senam',
                'description'      => 'Kelas senam aerobik intensitas sedang yang cocok untuk pemula maupun yang sudah berpengalaman. Latihan kardio menyenangkan dengan musik energik.',
                'schedule_date'    => now()->addDays(1)->toDateString(),
                'schedule_time'    => '07:00:00',
                'duration_minutes' => 60,
                'capacity'         => 20,
                'location'         => 'Studio A, Gedung K1 Lt.2',
                'status'           => 'active',
            ],
            [
                'name'             => 'Boxing Intensif',
                'type'             => 'boxing',
                'description'      => 'Latihan boxing dan combat sports untuk meningkatkan kekuatan, kecepatan, dan koordinasi tubuh. Menggunakan heavy bag dan speed bag.',
                'schedule_date'    => now()->addDays(2)->toDateString(),
                'schedule_time'    => '16:00:00',
                'duration_minutes' => 90,
                'capacity'         => 15,
                'location'         => 'Boxing Area, Gedung K1 Lt.2',
                'status'           => 'active',
            ],
            [
                'name'             => 'Yoga & Mindfulness',
                'type'             => 'yoga',
                'description'      => 'Sesi yoga yang menggabungkan gerakan fisik, pernafasan, dan meditasi untuk keseimbangan tubuh dan pikiran. Cocok untuk semua level.',
                'schedule_date'    => now()->addDays(3)->toDateString(),
                'schedule_time'    => '06:30:00',
                'duration_minutes' => 75,
                'capacity'         => 18,
                'location'         => 'Studio B, Gedung K1 Lt.2',
                'status'           => 'active',
            ],
            [
                'name'             => 'Zumba Dance Fitness',
                'type'             => 'zumba',
                'description'      => 'Program latihan tari Latin yang menyenangkan dan efektif untuk membakar kalori. Tidak perlu pengalaman menari sebelumnya!',
                'schedule_date'    => now()->addDays(4)->toDateString(),
                'schedule_time'    => '17:00:00',
                'duration_minutes' => 60,
                'capacity'         => 25,
                'location'         => 'Studio A, Gedung K1 Lt.2',
                'status'           => 'active',
            ],
            [
                'name'             => 'CrossFit WOD',
                'type'             => 'crossfit',
                'description'      => 'Workout of the Day (WOD) dengan latihan fungsional intensitas tinggi. Gabungan cardio, beban, dan gymnastics untuk kebugaran total.',
                'schedule_date'    => now()->addDays(5)->toDateString(),
                'schedule_time'    => '05:30:00',
                'duration_minutes' => 60,
                'capacity'         => 12,
                'location'         => 'Free Weight Area, Gedung K1 Lt.1',
                'status'           => 'active',
            ],
            [
                'name'             => 'Pilates Core Training',
                'type'             => 'pilates',
                'description'      => 'Latihan Pilates berfokus pada penguatan otot inti (core), postur tubuh, dan fleksibilitas. Sangat direkomendasikan untuk mengatasi nyeri punggung.',
                'schedule_date'    => now()->addDays(6)->toDateString(),
                'schedule_time'    => '08:00:00',
                'duration_minutes' => 60,
                'capacity'         => 15,
                'location'         => 'Studio B, Gedung K1 Lt.2',
                'status'           => 'active',
            ],
            [
                'name'             => 'Senam Aerobik Sore',
                'type'             => 'senam',
                'description'      => 'Kelas senam sore hari yang energik dan menyenangkan. Cocok bagi yang ingin berolahraga setelah jam kuliah atau bekerja.',
                'schedule_date'    => now()->addDays(7)->toDateString(),
                'schedule_time'    => '16:30:00',
                'duration_minutes' => 60,
                'capacity'         => 20,
                'location'         => 'Studio A, Gedung K1 Lt.2',
                'status'           => 'active',
            ],
            [
                'name'             => 'Boxing Pemula',
                'type'             => 'boxing',
                'description'      => 'Kelas boxing khusus pemula – mempelajari teknik dasar jab, cross, hook, footwork, dan defensive movement dengan benar dan aman.',
                'schedule_date'    => now()->addDays(8)->toDateString(),
                'schedule_time'    => '15:00:00',
                'duration_minutes' => 75,
                'capacity'         => 12,
                'location'         => 'Boxing Area, Gedung K1 Lt.2',
                'status'           => 'active',
            ],
        ];

        foreach ($classes as $class) {
            GymClass::updateOrCreate(
                ['name' => $class['name'], 'schedule_date' => $class['schedule_date']],
                array_merge($class, ['coach_id' => $coach->id])
            );
        }

        $this->command->info('✅ ' . count($classes) . ' kelas berhasil dibuat!');
    }
}
