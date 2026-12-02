<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\RoomType;
use App\Models\Room;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create roles
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $receptionistRole = Role::firstOrCreate(['name' => 'receptionist']);

        // Create permissions
        $permissions = [
            'rooms.view', 'rooms.create', 'rooms.edit', 'rooms.delete',
            'room-types.view', 'room-types.create', 'room-types.edit', 'room-types.delete',
            'guests.view', 'guests.create', 'guests.edit', 'guests.delete',
            'bookings.view', 'bookings.create', 'bookings.edit',
            'payments.view', 'payments.create', 'payments.verify',
            'users.view', 'users.create', 'users.edit', 'users.delete',
        ];
        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm]);
        }

        // Admin gets all
        $adminRole->syncPermissions($permissions);

        // Receptionist permissions
        $receptionistRole->syncPermissions([
            'rooms.view',
            'guests.view', 'guests.create', 'guests.edit',
            'bookings.view', 'bookings.create', 'bookings.edit',
            'payments.view', 'payments.create', 'payments.verify',
        ]);

        // Create Admin user
        $admin = User::firstOrCreate(['email' => 'admin@hotel.com'], [
            'name'     => 'Administrator',
            'password' => Hash::make('password'),
        ]);
        $admin->assignRole($adminRole);

        // Create Receptionist user
        $receptionist = User::firstOrCreate(['email' => 'resepsionis@hotel.com'], [
            'name'     => 'Resepsionis Hotel',
            'password' => Hash::make('password'),
        ]);
        $receptionist->assignRole($receptionistRole);

        // Create Room Types
        $standard = RoomType::firstOrCreate(['name' => 'Standard'], [
            'capacity' => 2,
            'price_per_night' => 350000,
        ]);
        $deluxe = RoomType::firstOrCreate(['name' => 'Deluxe'], [
            'capacity' => 2,
            'price_per_night' => 550000,
        ]);
        $suite = RoomType::firstOrCreate(['name' => 'Suite'], [
            'capacity' => 4,
            'price_per_night' => 1200000,
        ]);

        // Create Rooms
        $roomData = [
            ['room_number' => '101', 'id_room_type' => $standard->id_room_type, 'status' => 'available'],
            ['room_number' => '102', 'id_room_type' => $standard->id_room_type, 'status' => 'available'],
            ['room_number' => '103', 'id_room_type' => $standard->id_room_type, 'status' => 'available'],
            ['room_number' => '201', 'id_room_type' => $deluxe->id_room_type,   'status' => 'available'],
            ['room_number' => '202', 'id_room_type' => $deluxe->id_room_type,   'status' => 'available'],
            ['room_number' => '301', 'id_room_type' => $suite->id_room_type,    'status' => 'available'],
        ];
        foreach ($roomData as $rd) {
            Room::firstOrCreate(['room_number' => $rd['room_number']], $rd);
        }

        $this->call(FacilitySeeder::class);
    }
}
