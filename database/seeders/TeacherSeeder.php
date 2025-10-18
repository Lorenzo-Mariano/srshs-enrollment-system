<?php

namespace Database\Seeders;

use App\Models\Strand;
use App\Models\Teacher;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TeacherSeeder extends Seeder
{
    public function run(): void
    {
        $strands = Strand::all();

        if ($strands->isEmpty()) {
            $this->command->warn('  No strands found. Please seed strands before teachers.');

            return;
        }

        $teachers = [
            ['FirstName' => 'Luzviminda', 'LastName' => 'Candelaria', 'Gender' => 'Female'],
            ['FirstName' => 'Donabel', 'LastName' => 'Germino', 'Gender' => 'Female'],
            ['FirstName' => 'Mar', 'LastName' => 'Agustin', 'Gender' => 'Male'],
            ['FirstName' => 'Ma. Theresa', 'LastName' => 'Cabig', 'Gender' => 'Female'],
            ['FirstName' => 'Bernard', 'LastName' => 'Gonzales', 'Gender' => 'Male'],
            ['FirstName' => 'Rey', 'LastName' => 'Laura', 'Gender' => 'Male'],
            ['FirstName' => 'Julius', 'LastName' => 'Maderia', 'Gender' => 'Male'],
            ['FirstName' => 'Daniel', 'LastName' => 'Serapio', 'Gender' => 'Male'],
            ['FirstName' => 'Arnel', 'LastName' => 'Abiog', 'Gender' => 'Male'],
            ['FirstName' => 'Maricris', 'LastName' => 'Belmonte', 'Gender' => 'Female'],
            ['FirstName' => 'Rolito', 'LastName' => 'Ciriaco', 'Gender' => 'Male'],
            ['FirstName' => 'Jojo', 'LastName' => 'Constantino', 'Gender' => 'Male'],
            // ['FirstName' => 'Mary Ann', 'LastName' => 'Gaddi', 'Gender' => 'Female'],
            // ['FirstName' => 'Herodina', 'LastName' => 'Eustaquio', 'Gender' => 'Female'],
            // ['FirstName' => 'Arianne', 'LastName' => 'Lucas', 'Gender' => 'Female'],
            // ['FirstName' => 'Sheryl Lynn', 'LastName' => 'Paladan', 'Gender' => 'Female'],
            // ['FirstName' => 'Jimmy', 'LastName' => 'Payumo', 'Gender' => 'Male'],
            // ['FirstName' => 'Jovilyn', 'LastName' => 'Castillo', 'Gender' => 'Female'],
            // ['FirstName' => 'Gerald Paul', 'LastName' => 'Esquivel', 'Gender' => 'Male'],
            // ['FirstName' => 'Luigi', 'LastName' => 'Mariano', 'Gender' => 'Male'],
            // ['FirstName' => 'Ayessa', 'LastName' => 'Rufino', 'Gender' => 'Female'],
            // ['FirstName' => 'Jocelyn', 'LastName' => 'Santos', 'Gender' => 'Female'],
        ];

        foreach ($teachers as $index => $data) {
            $emailSlug = Str::slug("{$data['FirstName']}.{$data['LastName']}");
            $contact = '0910'.str_pad($index + 1, 7, '0', STR_PAD_LEFT);

            // Assign each teacher a strand specialization — cycle through strands
            $strand = $strands[$index % $strands->count()];

            Teacher::create([
                'FirstName' => $data['FirstName'],
                'LastName' => $data['LastName'],
                'Email' => "{$emailSlug}@santarosa.edu.ph",
                'Contact_Number' => $contact,
                'Address' => 'Santa Rosa',
                'DOB' => now()->subYears(rand(30, 50))->format('Y-m-d'),
                'Gender' => $data['Gender'],
                'Subject_Specialization' => $strand->StrandID,
            ]);
        }

        $this->command->info('  Teachers seeded with strand-based specializations.');
    }
}
