<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Erstellen eines Admin-Benutzers
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'role' => 'admin',
            'password' => bcrypt('admin123') // Verwenden Sie sichere Passwörter
        ]);

        // Erstellen eines Arzt-Benutzers
        User::factory()->create([
            'name' => 'Doctor User',
            'email' => 'doctor@example.com',
            'role' => 'doctor',
            'password' => bcrypt('doctor123') // Verwenden Sie sichere Passwörter
        ]);

        // Erstellen eines Patienten-Benutzers
        User::factory()->create([
            'name' => 'Patient User',
            'email' => 'patient@example.com',
            'role' => 'patient',
            'password' => bcrypt('patient123') // Verwenden Sie sichere Passwörter
        ]);
    }
}
