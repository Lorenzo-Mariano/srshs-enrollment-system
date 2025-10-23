<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // some should be called for demo purposes (factory instead), some for inherent needs,
        // some not at all.
        $this->call([
            AdminSeeder::class, // needed
            StrandSeeder::class, // needed
            TeacherSeeder::class, // for demo
            EmployeeSeeder::class, // for demo? kinda not needed anymore
            RoomSeeder::class, // needed but might need adjustment
            SchoolYearSeeder::class, // for demo
            SectionSeeder::class, // for demo (or maybe just automate?)
            SubjectSeeder::class, // needed
            ScheduleSeeder::class, // for demo
            ProvinceSeeder::class, // needed
            CitySeeder::class, // needed
            BarangaySeeder::class, // needed
            SchoolSeeder::class, // needed
            StudentRegistrationSeeder::class, // for demo only
            StudentSeeder::class, // demo
        ]);
    }
}
