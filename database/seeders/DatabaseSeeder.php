<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Court;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user (default)
        User::create([
            'name'     => 'Admin PadelGo',
            'email'    => 'admin@padelgo.id',
            'password' => Hash::make('password'),
            'role'     => 'admin',
            'phone'    => '081234567890',
        ]);

        // Admin user (requested)
        User::create([
            'name'     => 'Admin PadelGo',
            'email'    => 'padelgo@containeradmin.co',
            'password' => Hash::make('Admingolang123'),
            'role'     => 'admin',
            'phone'    => '081234567890',
        ]);

        // Regular user
        User::create([
            'name'     => 'Andi Maulana',
            'email'    => 'andi@example.com',
            'password' => Hash::make('password'),
            'role'     => 'user',
            'phone'    => '082345678901',
        ]);

        // Sample courts
        $courts = [
            [
                'name'          => 'Padel Court 1',
                'type'          => 'Indoor',
                'price_per_hour'=> 200000,
                'description'   => 'Lapangan indoor premium dengan AC dan pencahayaan optimal.',
                'location'      => 'Gedung A, Lt.2',
                'rating'        => 4.8,
            ],
            [
                'name'          => 'Padel Court 2',
                'type'          => 'Outdoor',
                'price_per_hour'=> 180000,
                'description'   => 'Lapangan outdoor dengan rumput sintetis berkualitas tinggi.',
                'location'      => 'Area B',
                'rating'        => 4.6,
            ],
            [
                'name'          => 'Padel Court 3',
                'type'          => 'Semi Indoor',
                'price_per_hour'=> 150000,
                'description'   => 'Lapangan semi indoor dengan atap transparan.',
                'location'      => 'Area C',
                'rating'        => 4.7,
            ],
            [
                'name'          => 'Padel Court 4',
                'type'          => 'Indoor',
                'price_per_hour'=> 220000,
                'description'   => 'Lapangan VIP dengan fasilitas lengkap dan loker.',
                'location'      => 'Gedung B, Lt.1',
                'rating'        => 4.9,
            ],
            [
                'name'          => 'Padel Court 5',
                'type'          => 'Outdoor',
                'price_per_hour'=> 160000,
                'description'   => 'Lapangan outdoor standar internasional.',
                'location'      => 'Area D',
                'rating'        => 4.5,
            ],
        ];

        foreach ($courts as $court) {
            Court::create($court);
        }
    }
}
