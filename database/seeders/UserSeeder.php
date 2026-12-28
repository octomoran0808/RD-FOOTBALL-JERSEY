<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@footballstore.id'],
            [
                'name' => 'Admin RD Football Store',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '081200001001',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $budi = User::updateOrCreate(
            ['email' => 'budi@example.com'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('password'),
                'role' => 'user',
                'phone' => '081234567890',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        if ($budi->addresses()->count() === 0) {
            Address::create([
                'user_id' => $budi->id,
                'label' => 'Rumah',
                'recipient_name' => 'Budi Santoso',
                'recipient_phone' => '081234567890',
                'address_line' => 'Jl. Sudirman Kav. 45, Kebayoran Baru',
                'city' => 'Jakarta Selatan',
                'province' => 'DKI Jakarta',
                'postal_code' => '12190',
                'is_default' => true,
            ]);

            Address::create([
                'user_id' => $budi->id,
                'label' => 'Kantor',
                'recipient_name' => 'Budi Santoso',
                'recipient_phone' => '081234567890',
                'address_line' => 'Jl. Asia Afrika No. 88',
                'city' => 'Bandung',
                'province' => 'Jawa Barat',
                'postal_code' => '40261',
                'is_default' => false,
            ]);
        }

        $siti = User::updateOrCreate(
            ['email' => 'siti@example.com'],
            [
                'name' => 'Siti Rahma',
                'password' => Hash::make('password'),
                'role' => 'user',
                'phone' => '082198765432',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        if ($siti->addresses()->count() === 0) {
            Address::create([
                'user_id' => $siti->id,
                'label' => 'Rumah',
                'recipient_name' => 'Siti Rahma',
                'recipient_phone' => '082198765432',
                'address_line' => 'Jl. Diponegoro No. 19, Tegalsari',
                'city' => 'Surabaya',
                'province' => 'Jawa Timur',
                'postal_code' => '60264',
                'is_default' => true,
            ]);
        }

        $andi = User::updateOrCreate(
            ['email' => 'andi@example.com'],
            [
                'name' => 'Andi Pratama',
                'password' => Hash::make('password'),
                'role' => 'user',
                'phone' => '085611223344',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        if ($andi->addresses()->count() === 0) {
            Address::create([
                'user_id' => $andi->id,
                'label' => 'Rumah',
                'recipient_name' => 'Andi Pratama',
                'recipient_phone' => '085611223344',
                'address_line' => 'Jl. Malioboro No. 52',
                'city' => 'Yogyakarta',
                'province' => 'DI Yogyakarta',
                'postal_code' => '55271',
                'is_default' => true,
            ]);
        }
    }
}
