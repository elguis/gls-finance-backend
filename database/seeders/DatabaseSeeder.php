<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // Création d'un utilisateur de test uniquement s'il n'existe pas
        User::firstOrCreate(
            [
                'phone' => '690000000'
            ],
            [
                'name' => 'Test User',
                'password' => bcrypt('password'),
                'phone_verified' => true
            ]
        );

        $this->call([
            RoleSeeder::class,
            PermissionSeeder::class,
        ]);
    }
}
