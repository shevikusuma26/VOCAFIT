<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin
        $admin = User::updateOrCreate(
            ['email' => 'admin@vocafit.ac.id'],
            [
                'name' => 'Administrator VOCAFIT',
                'email' => 'admin@vocafit.ac.id',
                'password' => Hash::make('vocafit2024'),
                'phone' => '081234567890',
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );
        $admin->assignRole('admin');

        // Create Sample Coach
        $coach = User::updateOrCreate(
            ['email' => 'coach@vocafit.ac.id'],
            [
                'name' => 'Coach Budi Santoso',
                'email' => 'coach@vocafit.ac.id',
                'password' => Hash::make('vocafit2024'),
                'phone' => '082345678901',
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );
        $coach->assignRole('coach');

        // Create Sample Coach 2
        $coach2 = User::updateOrCreate(
            ['email' => 'coach2@vocafit.ac.id'],
            [
                'name' => 'Coach Sari Dewi',
                'email' => 'coach2@vocafit.ac.id',
                'password' => Hash::make('vocafit2024'),
                'phone' => '083456789012',
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );
        $coach2->assignRole('coach');

        // Create Sample Member
        $member = User::updateOrCreate(
            ['email' => 'member@vocafit.ac.id'],
            [
                'name' => 'Ahmad Fauzi',
                'email' => 'member@vocafit.ac.id',
                'password' => Hash::make('vocafit2024'),
                'phone' => '085678901234',
                'category' => 'mahasiswa_vokasi',
                'status' => 'active',
                'email_verified_at' => now(),
                'qr_token' => \Illuminate\Support\Str::random(32),
            ]
        );
        $member->assignRole('member');
    }
}
