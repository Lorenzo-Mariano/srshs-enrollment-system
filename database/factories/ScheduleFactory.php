<?php

namespace Database\Factories;

use App\Models\Room;
use App\Models\Schedule;
use App\Models\Section;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Database\Eloquent\Factories\Factory;

class ScheduleFactory extends Factory
{
    protected $model = Schedule::class;

    public function definition(): array
    {
        static $timeSlots = [
            ['07:30', '08:30'],
            ['08:30', '09:30'],
            ['09:30', '10:30'],
            // skip recess (10:30–10:45)
            ['10:45', '11:45'],
            // skip lunch (11:45–12:45)
            ['12:45', '13:45'],
            ['13:45', '14:45'],
            ['14:45', '15:30'],
        ];

        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];

        $teacher = Teacher::inRandomOrder()->first();
        $subject = Subject::inRandomOrder()->first();
        $section = Section::inRandomOrder()->first();
        $room = Room::inRandomOrder()->first();

        $day = $this->faker->randomElement($days);
        $slot = $this->faker->randomElement($timeSlots);

        return [
            'TeacherID' => $teacher->TeacherID,
            'SubjectID' => $subject->SubjectID,
            'SectionID' => $section->SectionID,
            'RoomID' => $room->RoomID,
            'Day' => $day,
            'Start_Time' => $slot[0],
            'End_Time' => $slot[1],
        ];
    }
}
