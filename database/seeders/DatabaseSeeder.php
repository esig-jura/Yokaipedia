<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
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
        $this->call([
            RoleSeeder::class,
            PaysSeeder::class,
            DangerSeeder::class,
            YokaiSeeder::class
        ]);

        $roleAdmin = Role::where('nom', 'admin')->firstOrFail();
        $roleUtilisateur = Role::where('nom', 'utilisateur')->firstOrFail();

        User::factory()->create([
            'nom' => 'Admin',
            'email' => 'admin@example.com',
            'role_id' => $roleAdmin->id,
        ]);

        User::factory()->create([
            'nom' => 'Utilisateur Test',
            'email' => 'test@example.com',
            'role_id' => $roleUtilisateur->id,
        ]);
    }
}
