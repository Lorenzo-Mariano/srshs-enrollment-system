<?php

namespace Database\Seeders;

use App\Models\Room;
use App\Models\SchoolYear;
use App\Models\Section;
use App\Models\Strand;
use Illuminate\Database\Seeder;

class SectionSeeder extends Seeder
{
    public function run(): void
    {
        $currentSy = SchoolYear::where('is_current', true)->first();

        // Check for strands
        if (Strand::count() == 0) {
            $this->command->info('Please seed strands first!');

            return;
        }

        // Fetch all classroom rooms
        $classroomRooms = Room::where('Room_Type', 'Classroom')->get();
        $roomCount = $classroomRooms->count();

        if ($roomCount == 0) {
            $this->command->info('  No classrooms available! Cannot create sections.');

            return;
        }

        // Keep track of how many sections we can still create
        $remainingRooms = $roomCount;

        $strands = Strand::all();

        foreach ($strands as $strand) {
            if ($remainingRooms <= 0) {
                $this->command->info('  Ran out of rooms — stopping section creation.');
                break;
            }

            // Each strand gets one Grade 11 and one Grade 12 section
            $sections = [
                [
                    'Section_Name' => $strand->Strand_Name.'-11A',
                    'StrandID' => $strand->StrandID,
                    'Grade_Level' => 'Grade 11',
                    'description' => 'Section A for Grade 11 '.$strand->Strand_Name,
                ],
                [
                    'Section_Name' => $strand->Strand_Name.'-12A',
                    'StrandID' => $strand->StrandID,
                    'Grade_Level' => 'Grade 12',
                    'description' => 'Section A for Grade 12 '.$strand->Strand_Name,
                ],
            ];

            foreach ($sections as $section) {
                if ($remainingRooms <= 0) {
                    break;
                }

                Section::firstOrCreate([
                    'school_year_id' => $currentSy->id,
                    'Section_Name' => $section['Section_Name'],
                    'StrandID' => $section['StrandID'],
                ], $section);

                $remainingRooms--;
            }
        }

        $this->command->info('  Section seeding completed successfully.');
    }
}
