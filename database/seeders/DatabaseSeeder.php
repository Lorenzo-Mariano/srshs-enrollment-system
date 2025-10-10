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
        $this->call([
            SuperAdminSeeder::class,
            AdminSeeder::class,
            TeacherSeeder::class,
            EmployeeSeeder::class,
            StrandSeeder::class,
            SectionSeeder::class,
            RoomSeeder::class,
            SubjectSeeder::class,
            ScheduleSeeder::class,
            ProvinceSeeder::class,
            CitySeeder::class,
            BarangaySeeder::class,
            SchoolSeeder::class,
        ]);
    }
}
