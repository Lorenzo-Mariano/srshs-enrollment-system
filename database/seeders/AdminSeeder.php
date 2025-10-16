<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $registrar = User::where('email', 'admin@santarosa.edu.ph')->first();

        if (! $registrar) {
            User::create([
                'name' => 'Donabel Germino',
                'email' => 'admin@santarosa.edu.ph',
                'password' => Hash::make('qwedcxzas'),
                'role' => 'Admin',
            ]);

            $this->command->info('  Admin created successfully!');
        } else {
            $this->command->info('  Admin already exists!');
        }
    }
}
