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
        
        User::create([
            'name' => 'Usuario Cliente',
            'email' => 'usuario@gmail.com',
            'password' => \Illuminate\Support\Facades\Hash::make('123456789'),
            'role' => 'user',
        ]);

        User::create([
            'name' => 'Dueño de Canchas',
            'email' => 'dueno@gmail.com',
            'password' => \Illuminate\Support\Facades\Hash::make('123456789'),
            'role' => 'owner',
        ]);

        User::create([
            'name' => 'Administrador',
            'email' => 'nyam@gmail.com',
            'password' => \Illuminate\Support\Facades\Hash::make('123456789'),
            'role' => 'admin',
        ]);
    }
}
