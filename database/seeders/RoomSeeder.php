<?php

namespace Database\Seeders;

use App\Models\Room;
use App\Models\Strand;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        // Fetch strands for room assignment
        $stem = Strand::where('Strand_Name', 'STEM')->first();
        $abm = Strand::where('Strand_Name', 'ABM')->first();
        $humss = Strand::where('Strand_Name', 'HUMSS')->first();
        $gas = Strand::where('Strand_Name', 'GAS')->first();
        $he = Strand::where('Strand_Name', 'HE')->first();
        $ict = Strand::where('Strand_Name', 'ICT')->first();

        $classrooms = [
            ['A101', 'Basic Ed Building', '1st Floor', 'Grade 11'],
            ['A102', 'Basic Ed Building', '1st Floor', 'Grade 12'],
            ['B201', 'Basic Ed Building', '2nd Floor', 'Grade 11'],
            ['B202', 'Basic Ed Building', '2nd Floor', 'Grade 12'],
            ['C301', 'Basic Ed Building', '3rd Floor', 'Grade 11'],
            ['C302', 'Basic Ed Building', '3rd Floor', 'Grade 12'],
            ['D401', 'Basic Ed Building', '4th Floor', 'Grade 11'],
            ['D402', 'Basic Ed Building', '4th Floor', 'Grade 12'],
            ['E501', 'Main Building', '5th Floor', 'Grade 11'],
            ['E502', 'Main Building', '5th Floor', 'Grade 12'],
            ['F601', 'Main Building', '6th Floor', 'Grade 11'],
        ];

        $classroomRooms = array_map(function ($room) {
            return [
                'Room_Number' => $room[0],
                'Building' => $room[1],
                'Floor' => $room[2],
                'Room_Type' => 'Classroom',
                'StrandID' => null, // any strand can use
                'Grade_Level' => $room[3],
                'Capacity' => 40,
                'is_available' => true,
            ];
        }, $classrooms);

        $computerLabs = [
            [
                'Room_Number' => 'T401',
                'Building' => 'Tech-Voc Building',
                'Floor' => '1st Floor',
                'Room_Type' => 'Computer Lab',
                'StrandID' => $ict?->StrandID,
                'Grade_Level' => 'Grade 11',
                'Capacity' => 35,
                'is_available' => true,
            ],
            [
                'Room_Number' => 'T402',
                'Building' => 'Tech-Voc Building',
                'Floor' => '1st Floor',
                'Room_Type' => 'Computer Lab',
                'StrandID' => $ict?->StrandID,
                'Grade_Level' => 'Grade 12',
                'Capacity' => 35,
                'is_available' => true,
            ],
        ];

        $scienceLab = [
            [
                'Room_Number' => 'S501',
                'Building' => 'Science Wing',
                'Floor' => '2nd Floor',
                'Room_Type' => 'Science Lab',
                'StrandID' => $stem?->StrandID,
                'Grade_Level' => 'Grade 11',
                'Capacity' => 30,
                'is_available' => true,
            ],
        ];

        $cookeryLabs = [
            [
                'Room_Number' => 'H601',
                'Building' => 'Tech-Voc Building',
                'Floor' => '3rd Floor',
                'Room_Type' => 'Cookery Lab',
                'StrandID' => $he?->StrandID,
                'Grade_Level' => 'Grade 11',
                'Capacity' => 25,
                'is_available' => true,
            ],
            [
                'Room_Number' => 'H602',
                'Building' => 'Tech-Voc Building',
                'Floor' => '3rd Floor',
                'Room_Type' => 'Cookery Lab',
                'StrandID' => $he?->StrandID,
                'Grade_Level' => 'Grade 12',
                'Capacity' => 25,
                'is_available' => true,
            ],
        ];

        $rooms = array_merge($classroomRooms, $computerLabs, $scienceLab, $cookeryLabs);

        foreach ($rooms as $room) {
            Room::firstOrCreate(
                ['Room_Number' => $room['Room_Number']],
                $room
            );
        }

        $this->command->info('  Rooms seeded successfully: 11 classrooms, 2 computer labs, 1 science lab, 2 cookery labs.');
    }
}
