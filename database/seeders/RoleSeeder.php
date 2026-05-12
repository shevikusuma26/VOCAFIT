<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create roles
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $memberRole = Role::firstOrCreate(['name' => 'member', 'guard_name' => 'web']);
        $coachRole = Role::firstOrCreate(['name' => 'coach', 'guard_name' => 'web']);

        // Define permissions
        $permissions = [
            // Member management
            'view members', 'create members', 'edit members', 'delete members', 'verify members',
            // Membership
            'view memberships', 'create memberships', 'edit memberships', 'delete memberships',
            // Payments
            'view payments', 'verify payments', 'reject payments',
            // Attendance
            'view attendances', 'scan qr', 'record attendance',
            // Classes
            'view classes', 'create classes', 'edit classes', 'delete classes',
            // Bookings
            'view bookings', 'manage bookings',
            // Equipment
            'view equipment', 'create equipment', 'edit equipment', 'delete equipment',
            // Notifications
            'send notifications',
            // Dashboard
            'view admin dashboard', 'view member dashboard', 'view coach dashboard',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // Assign permissions to admin
        $adminRole->givePermissionTo(Permission::all());

        // Member permissions
        $memberRole->givePermissionTo([
            'view memberships', 'view bookings', 'view attendances', 'view member dashboard',
        ]);

        // Coach permissions
        $coachRole->givePermissionTo([
            'view classes', 'view bookings', 'manage bookings', 'record attendance', 'view coach dashboard',
        ]);
    }
}
