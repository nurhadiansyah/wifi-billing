<?php

namespace Database\Seeders;

use App\Models\Package;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $seedPassword = env('SEED_DEFAULT_PASSWORD', 'password123');
        if (app()->isProduction() && $seedPassword === 'password123') {
            throw new \RuntimeException('Set SEED_DEFAULT_PASSWORD di .env sebelum menjalankan DatabaseSeeder di produksi.');
        }

        $defaultPackage = Package::firstOrCreate(
            ['name' => 'Paket 15 Mbps'],
            [
                'speed' => '15 Mbps',
                'price' => 180000,
                'description' => 'Internet fiber unlimited tanpa FUP untuk 4 sampai 5 perangkat.',
            ]
        );

        User::updateOrCreate(
            ['email' => 'admin@dreamnet.local'],
            [
                'name' => 'Admin DreamNet',
                'phone' => '085256486282',
                'password' => Hash::make($seedPassword),
                'role' => 'admin',
                'status' => 'aktif',
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'pelanggan@dreamnet.local'],
            [
                'name' => 'Pelanggan DreamNet',
                'phone' => '081234567890',
                'password' => Hash::make($seedPassword),
                'role' => 'client',
                'status' => 'aktif',
                'address' => 'Makassar, Indonesia',
                'package_id' => $defaultPackage->id,
                'tanggal_tagihan' => now()->addDays(14)->toDateString(),
                'activation_date' => now()->toDateString(),
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'viewer@dreamnet.local'],
            [
                'name' => 'Viewer DreamNet',
                'phone' => '081200000003',
                'password' => Hash::make($seedPassword),
                'role' => 'viewer',
                'status' => 'aktif',
                'address' => 'Makassar, Indonesia',
                'package_id' => $defaultPackage->id,
                'email_verified_at' => now(),
            ]
        );
    }
}
