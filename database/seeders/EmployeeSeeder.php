<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $registrar = User::where('email', 'Registrar@umindanao.edu.oh')->first();

        if (! $registrar) {
            User::create([
                'name' => 'Registrar',
                'email' => 'Registrar@santarosa.edu.ph',
                'password' => Hash::make('Registrar'),
                'role' => 'Registrar',
            ]);

            $this->command->info('  Registrar created successfully!');
        } else {
            $this->command->info('Registrar already exists!');
        }
    }
}
