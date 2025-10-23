<?php

namespace Database\Seeders;

use App\Models\Room;
use App\Models\Schedule;
use App\Models\SchoolYear;
use App\Models\Section;
use App\Models\Subject;
use App\Models\Teacher;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class ScheduleSeeder extends Seeder
{
    public function run(): void
    {
        // Quick sanity check
        if (Subject::count() == 0 || Teacher::count() == 0 || Section::count() == 0 || Room::count() == 0) {
            $this->command->info('  Please seed subjects, teachers, sections, and rooms first!');

            return;
        }

        $currentSy = SchoolYear::where('is_current', true)->first();

        // Configurations
        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
        $timeSlots = ['07:30', '08:30', '09:30', '10:30', '11:30', '13:00', '14:00'];
        $slotDurationMinutes = 60;
        $sessionsPerSubjectPerWeek = 4;
        $teacherDailyLimit = 5;

        // Preload data
        $teachers = Teacher::all()->keyBy('TeacherID');
        $rooms = Room::all()->groupBy('Room_Type');
        $sections = Section::all();

        // Occupancy trackers
        $occupied = [
            'section' => [],
            'teacher' => [],
            'room' => [],
            'teacherDaily' => [],
        ];

        // Helper: check if slot is occupied
        $isOccupied = fn (&$map, $id, $day, $time) => isset($map[$id][$day][$time]) && $map[$id][$day][$time] === true;

        // Helper: mark slot occupied
        $markOccupied = fn (&$map, $id, $day, $time) => $map[$id][$day][$time] = true;

        // Pick an available teacher
        $assignTeacher = function ($subject, $day, $time) use ($teachers, &$occupied, $teacherDailyLimit) {
            // Step 1: Filter available teachers
            $available = $teachers->filter(function ($t) use ($day, $time, &$occupied, $teacherDailyLimit) {
                $id = $t->TeacherID;
                $dailyCount = $occupied['teacherDaily'][$id][$day] ?? 0;

                return empty($occupied['teacher'][$id][$day][$time]) && $dailyCount < $teacherDailyLimit;
            });

            if ($available->isEmpty()) {
                return null;
            }

            // Step 2: Sort by suitability
            $available = $available->sortBy(function ($t) use ($subject, &$occupied) {
                $score = 0;

                // Prefer teachers whose specialization matches the subject's strand
                if (! empty($subject->StrandID) && $t->Subject_Specialization == $subject->StrandID) {
                    $score -= 10;
                }

                // For core subjects (no strand), all teachers are equally eligible

                // Favor teachers with lighter total load
                $load = 0;
                if (isset($occupied['teacher'][$t->TeacherID])) {
                    foreach ($occupied['teacher'][$t->TeacherID] as $slots) {
                        $load += count($slots);
                    }
                }

                return $load + $score;
            });

            // Step 3: Pick the best available teacher
            $teacher = $available->first();
            $id = $teacher->TeacherID;

            // Mark occupancy
            $occupied['teacher'][$id][$day][$time] = true;
            $occupied['teacherDaily'][$id][$day] = ($occupied['teacherDaily'][$id][$day] ?? 0) + 1;

            return $id;
        };

        // Pick a room based on preferred_room_type
        $assignRoom = function ($subject, $day, $time) use (&$occupied, $rooms) {
            $type = $subject->preferred_room_type ?? 'Classroom';
            $candidates = $rooms[$type] ?? collect();

            if ($candidates->isEmpty()) {
                // fallback to any available room
                $candidates = $rooms->flatten();
            }

            foreach ($candidates as $room) {
                $rid = $room->RoomID;
                if (empty($occupied['room'][$rid][$day][$time])) {
                    $occupied['room'][$rid][$day][$time] = true;

                    return $rid;
                }
            }

            return null;
        };

        // Ready to build schedules
        $schedules = [];

        foreach ($sections as $section) {
            $this->command->info("  Scheduling for section {$section->Section_Name}");

            $subjects = Subject::where(function ($q) use ($section) {
                $q->where('Grade_Level', $section->Grade_Level)
                    ->orWhere('Grade_Level', 'Both');
            })->where(function ($q) use ($section) {
                $q->whereNull('StrandID')
                    ->orWhere('StrandID', $section->StrandID);
            })->get();

            if ($subjects->isEmpty()) {
                $this->command->warn("  ⚠️ No subjects found for {$section->Section_Name}");

                continue;
            }

            // 5 core + 2 electives max
            $chosen = $subjects->groupBy('subject_type')->flatMap(function ($group, $type) {
                return $group->shuffle()->take($type === 'Core' ? 5 : 2);
            });

            foreach ($chosen as $subject) {
                $sessions = 0;
                $slots = collect($days)->crossJoin($timeSlots)->shuffle();

                foreach ($slots as [$day, $time]) {
                    if ($sessions >= $sessionsPerSubjectPerWeek) {
                        break;
                    }

                    // skip if section already occupied
                    if ($isOccupied($occupied['section'], $section->SectionID, $day, $time)) {
                        continue;
                    }

                    $teacherId = $assignTeacher($subject, $day, $time);
                    if (! $teacherId) {
                        continue;
                    }

                    $roomId = $assignRoom($subject, $day, $time);
                    if (! $roomId) {
                        continue;
                    }

                    // mark section occupied
                    $markOccupied($occupied['section'], $section->SectionID, $day, $time);

                    $start = Carbon::createFromFormat('H:i', $time);
                    $end = $start->copy()->addMinutes($slotDurationMinutes);

                    $schedules[] = [
                        'school_year_id' => $currentSy->id,
                        'RoomID' => $roomId,
                        'TeacherID' => $teacherId,
                        'SubjectID' => $subject->SubjectID,
                        'SectionID' => $section->SectionID,
                        'Day' => $day,
                        'Start_Time' => $start->format('H:i'),
                        'End_Time' => $end->format('H:i'),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];

                    $sessions++;
                }

                if ($sessions < $sessionsPerSubjectPerWeek) {
                    $this->command->warn("  ⚠️ {$subject->name}: only {$sessions}/{$sessionsPerSubjectPerWeek} sessions scheduled.");
                }
            }
        }

        // Bulk insert
        if (! empty($schedules)) {
            foreach (array_chunk($schedules, 500) as $chunk) {
                Schedule::insert($chunk);
            }
        }

        $this->command->info('  Schedule seeding complete. Created '.count($schedules).' entries.');
    }
}
