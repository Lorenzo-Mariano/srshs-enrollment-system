<?php

namespace Database\Seeders;

use App\Models\Room;
use App\Models\Strand;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $stem = Strand::where('Strand_Name', 'STEM')->first();
        $abm = Strand::where('Strand_Name', 'ABM')->first();
        $humss = Strand::where('Strand_Name', 'HUMSS')->first();
        $gas = Strand::where('Strand_Name', 'GAS')->first();
        $he = Strand::where('Strand_Name', 'HE')->first();
        $ict = Strand::where('Strand_Name', 'ICT')->first();

        // Academic cluster (seed first)
        $academicRooms = [
            [
                'Room_Number' => 'A101',
                'Building' => 'Basic ED Building',
                'Floor' => '1st Floor',
                'Room_Type' => 'Classroom',
                'StrandID' => $stem->StrandID,
                'Grade_Level' => 'Grade 11',
                'Capacity' => 40,
                'is_available' => true,
            ],
            [
                'Room_Number' => 'A102',
                'Building' => 'Basic ED Building',
                'Floor' => '1st Floor',
                'Room_Type' => 'Classroom',
                'StrandID' => $stem->StrandID,
                'Grade_Level' => 'Grade 12',
                'Capacity' => 40,
                'is_available' => true,
            ],
            [
                'Room_Number' => 'B201',
                'Building' => 'Basic ED Building',
                'Floor' => '2nd Floor',
                'Room_Type' => 'Classroom',
                'StrandID' => $abm->StrandID,
                'Grade_Level' => 'Grade 11',
                'Capacity' => 40,
                'is_available' => true,
            ],
            [
                'Room_Number' => 'B202',
                'Building' => 'Basic ED Building',
                'Floor' => '2nd Floor',
                'Room_Type' => 'Classroom',
                'StrandID' => $abm->StrandID,
                'Grade_Level' => 'Grade 12',
                'Capacity' => 40,
                'is_available' => true,
            ],
            [
                'Room_Number' => 'C301',
                'Building' => 'Basic ED Building',
                'Floor' => '3rd Floor',
                'Room_Type' => 'Classroom',
                'StrandID' => $humss->StrandID,
                'Grade_Level' => 'Grade 11',
                'Capacity' => 40,
                'is_available' => true,
            ],
            [
                'Room_Number' => 'C302',
                'Building' => 'Basic ED Building',
                'Floor' => '3rd Floor',
                'Room_Type' => 'Classroom',
                'StrandID' => $humss->StrandID,
                'Grade_Level' => 'Grade 12',
                'Capacity' => 40,
                'is_available' => true,
            ],
            [
                'Room_Number' => 'D401',
                'Building' => 'Basic ED Building',
                'Floor' => '4th Floor',
                'Room_Type' => 'Classroom',
                'StrandID' => $gas->StrandID,
                'Grade_Level' => 'Grade 11',
                'Capacity' => 40,
                'is_available' => true,
            ],
            [
                'Room_Number' => 'D402',
                'Building' => 'Basic ED Building',
                'Floor' => '4th Floor',
                'Room_Type' => 'Classroom',
                'StrandID' => $gas->StrandID,
                'Grade_Level' => 'Grade 12',
                'Capacity' => 40,
                'is_available' => true,
            ],
        ];

        // TechPro / TVL cluster (seed after academic)
        $techproRooms = [
            [
                'Room_Number' => 'T401',
                'Building' => 'Tech-Voc Building',
                'Floor' => '1st Floor',
                'Room_Type' => 'Computer Lab',
                'StrandID' => $ict->StrandID,
                'Grade_Level' => 'Grade 11',
                'Capacity' => 35,
                'is_available' => true,
            ],
            [
                'Room_Number' => 'T402',
                'Building' => 'Tech-Voc Building',
                'Floor' => '1st Floor',
                'Room_Type' => 'Computer Lab',
                'StrandID' => $ict->StrandID,
                'Grade_Level' => 'Grade 12',
                'Capacity' => 35,
                'is_available' => true,
            ],
            [
                'Room_Number' => 'W501',
                'Building' => 'Tech-Voc Building',
                'Floor' => '2nd Floor',
                'Room_Type' => 'Workshop',
                'StrandID' => $ict->StrandID,
                'Grade_Level' => 'Grade 11',
                'Capacity' => 30,
                'is_available' => true,
            ],
            [
                'Room_Number' => 'W502',
                'Building' => 'Tech-Voc Building',
                'Floor' => '2nd Floor',
                'Room_Type' => 'Workshop',
                'StrandID' => $ict->StrandID,
                'Grade_Level' => 'Grade 12',
                'Capacity' => 30,
                'is_available' => true,
            ],
            [
                'Room_Number' => 'H601',
                'Building' => 'Tech-Voc Building',
                'Floor' => '3rd Floor',
                'Room_Type' => 'Kitchen Lab',
                'StrandID' => $he->StrandID,
                'Grade_Level' => 'Grade 11',
                'Capacity' => 25,
                'is_available' => true,
            ],
            [
                'Room_Number' => 'A701',
                'Building' => 'Agri Building',
                'Floor' => 'Ground Floor',
                'Room_Type' => 'Agri Lab',
                'StrandID' => $he->StrandID,
                'Grade_Level' => 'Grade 11',
                'Capacity' => 30,
                'is_available' => true,
            ],
        ];

        // Merge so academic rooms are created first, then techpro
        $rooms = array_merge($academicRooms, $techproRooms);
        foreach ($rooms as $room) {
            Room::firstOrCreate(
                ['Room_Number' => $room['Room_Number']],
                [
                    'Building' => $room['Building'],
                    'Floor' => $room['Floor'],
                    'Room_Type' => $room['Room_Type'],
                    'StrandID' => $room['StrandID'],
                    'Grade_Level' => $room['Grade_Level'],
                    'Capacity' => $room['Capacity'],
                    'is_available' => $room['is_available'],
                ]
            );
        }

        $this->command->info('  Rooms seeded successfully (assigned to specific strands based on room type).');
    }
}
