<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Schedule;
use App\Models\Section;
use App\Models\Subject;
use App\Models\Teacher;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index()
    {
        $teachers = Teacher::orderBy('LastName')->get();
        $sections = Section::orderBy('Section_Name')->get();

        return view('schedule.schedule_overview', compact('teachers', 'sections'));
    }

    public function create()
    {
        return view('schedule.create', [
            'subjects' => Subject::all(),
            'teachers' => Teacher::all(),
            'sections' => Section::all(),
            'rooms' => Room::all(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'SubjectID' => 'required|exists:subjects,SubjectID',
            'TeacherID' => 'required|exists:teachers,TeacherID',
            'SectionID' => 'required|exists:sections,SectionID',
            'RoomID' => 'required|exists:rooms,RoomID',
            'Day' => 'required|in:Monday,Tuesday,Wednesday,Thursday,Friday',
            'Start_Time' => 'required|date_format:H:i',
            'End_Time' => 'nullable|date_format:H:i|after:Start_Time',
        ]);

        // Default End_Time = Start_Time + 1 hour
        $validated['End_Time'] ??= Carbon::createFromFormat('H:i', $validated['Start_Time'])
            ->addHour()
            ->format('H:i');

        // Elective compatibility check
        $subject = Subject::find($validated['SubjectID']);
        $section = Section::find($validated['SectionID']);

        if ($subject->subject_type === 'Elective' && $subject->StrandID != $section->StrandID) {
            return back()->withErrors(['subject_section_mismatch' => 'Elective subject not compatible with section strand.']);
        }

        // Conflict check
        if ($this->hasConflict($validated)) {
            return back()->withErrors(['conflict' => 'Teacher, section, or room already booked.']);
        }

        Schedule::create($validated);

        return $request->expectsJson()
            ? response()->json(['message' => 'Schedule created successfully'])
            : redirect()->route('schedule.index')->with('success', 'Schedule created successfully');
    }

    public function update(Request $request, Schedule $schedule)
    {
        $validated = $request->validate([
            'SubjectID' => 'required|exists:subjects,SubjectID',
            'TeacherID' => 'required|exists:teachers,TeacherID',
            'SectionID' => 'required|exists:sections,SectionID',
            'RoomID' => 'required|exists:rooms,RoomID',
            'Day' => 'required|in:Monday,Tuesday,Wednesday,Thursday,Friday',
            'Start_Time' => 'required|date_format:H:i',
            'End_Time' => 'nullable|date_format:H:i|after:Start_Time',
        ]);

        $validated['End_Time'] ??= Carbon::createFromFormat('H:i', $validated['Start_Time'])
            ->addHour()
            ->format('H:i');

        if ($this->hasConflict($validated, $schedule->ScheduleID)) {
            return back()->withErrors(['conflict' => 'Schedule conflict detected.']);
        }

        $schedule->update($validated);

        return redirect()->route('schedule.index')->with('success', 'Schedule updated successfully');
    }

    protected function hasConflict(array $data, $ignoreId = null)
    {
        return Schedule::where('Day', $data['Day'])
            ->when($ignoreId, fn ($q) => $q->where('ScheduleID', '!=', $ignoreId))
            ->where(function ($q) use ($data) {
                $q->where('TeacherID', $data['TeacherID'])
                    ->orWhere('RoomID', $data['RoomID'])
                    ->orWhere('SectionID', $data['SectionID']);
            })
            ->where(function ($q) use ($data) {
                $q->whereBetween('Start_Time', [$data['Start_Time'], $data['End_Time']])
                    ->orWhereBetween('End_Time', [$data['Start_Time'], $data['End_Time']])
                    ->orWhere(fn ($q2) => $q2
                        ->where('Start_Time', '<=', $data['Start_Time'])
                        ->where('End_Time', '>=', $data['End_Time']));
            })
            ->exists();
    }

    public function getData(Schedule $schedule)
    {
        return response()->json($schedule->load(['teacher', 'subject', 'section', 'room']));
    }

    public function getAvailableOptions(Request $request)
    {
        $day = $request->query('day');
        $time = $request->query('time');

        if (! $day || ! $time) {
            return response()->json(['error' => 'Missing parameters'], 422);
        }

        $end = Carbon::createFromFormat('H:i', $time)->addHour()->format('H:i');

        $busy = Schedule::where('Day', $day)
            ->where(function ($q) use ($time, $end) {
                $q->whereBetween('Start_Time', [$time, $end])
                    ->orWhereBetween('End_Time', [$time, $end])
                    ->orWhere(fn ($q2) => $q2->where('Start_Time', '<=', $time)->where('End_Time', '>=', $end));
            })
            ->get(['TeacherID', 'RoomID', 'SectionID']);

        return response()->json([
            'teachers' => Teacher::whereNotIn('TeacherID', $busy->pluck('TeacherID'))->get(),
            'sections' => Section::whereNotIn('SectionID', $busy->pluck('SectionID'))->get(),
            'rooms' => Room::whereNotIn('RoomID', $busy->pluck('RoomID'))->get(),
            'subjects' => Subject::all(),
        ]);
    }

    public function viewBySection($id)
    {
        $section = Section::with(['strand'])->findOrFail($id);
        $schedules = Schedule::with(['teacher', 'subject', 'room'])
            ->where('SectionID', $id)
            ->orderByRaw("FIELD(Day, 'Monday','Tuesday','Wednesday','Thursday','Friday')")
            ->orderBy('Start_Time')
            ->get();

        $title = "Schedule for Section: {$section->Section_Name}";

        return view('schedule.detail', compact('schedules', 'title'));
    }

    public function viewByTeacher($id)
    {
        $teacher = Teacher::findOrFail($id);
        $schedules = Schedule::with(['subject', 'section', 'room'])
            ->where('TeacherID', $id)
            ->orderByRaw("FIELD(Day, 'Monday','Tuesday','Wednesday','Thursday','Friday')")
            ->orderBy('Start_Time')
            ->get();

        $title = "Schedule for Teacher: {$teacher->LastName}, {$teacher->FirstName}";

        return view('schedule.detail', compact('schedules', 'title'));
    }

    public function generateDraft(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:teacher,section',
            'id' => 'required|integer',
        ]);

        $type = $validated['type'];
        $id = $validated['id'];

        // Generate a "mock" schedule — similar to your seeder logic
        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
        $timeSlots = ['07:30', '08:30', '09:30', '10:30', '11:30', '13:00', '14:00'];

        if ($type === 'section') {
            $section = Section::findOrFail($id);
            $subjects = Subject::where(function ($q) use ($section) {
                $q->where('Grade_Level', $section->Grade_Level)
                    ->orWhere('Grade_Level', 'Both');
            })->where(function ($q) use ($section) {
                $q->whereNull('StrandID')
                    ->orWhere('StrandID', $section->StrandID);
            })->get();
        } else {
            // Teacher-based: subjects under teacher’s specialization
            $teacher = Teacher::findOrFail($id);
            $subjects = Subject::where('StrandID', $teacher->Subject_Specialization)
                ->orWhereNull('StrandID')
                ->get();
        }

        $draft = [];
        $sessionsPerSubjectPerWeek = 4;
        $slotDurationMinutes = 60;

        foreach ($subjects as $subject) {
            $sessions = 0;
            $slots = collect($days)->crossJoin($timeSlots)->shuffle();

            foreach ($slots as [$day, $time]) {
                if ($sessions >= $sessionsPerSubjectPerWeek) {
                    break;
                }

                $start = \Carbon\Carbon::createFromFormat('H:i', $time);
                $end = $start->copy()->addMinutes($slotDurationMinutes);

                $draft[] = [
                    'Subject' => $subject->name,
                    'SubjectID' => $subject->SubjectID,
                    'Day' => $day,
                    'Start_Time' => $start->format('H:i'),
                    'End_Time' => $end->format('H:i'),
                    'TeacherID' => $type === 'teacher' ? $id : null,
                    'SectionID' => $type === 'section' ? $id : null,
                    'RoomID' => null,
                ];

                $sessions++;
            }
        }

        return response()->json([
            'message' => 'Draft schedule generated successfully!',
            'data' => $draft,
        ]);
    }

    public function finalize(Request $request)
    {
        $validated = $request->validate([
            'entries' => 'required|array',
            'entries.*.SubjectID' => 'required|integer|exists:subjects,SubjectID',
            'entries.*.Day' => 'required|in:Monday,Tuesday,Wednesday,Thursday,Friday',
            'entries.*.Start_Time' => 'required|date_format:H:i',
            'entries.*.End_Time' => 'required|date_format:H:i|after:entries.*.Start_Time',
        ]);

        foreach ($validated['entries'] as $entry) {
            Schedule::create([
                'TeacherID' => $entry['TeacherID'] ?? null,
                'SectionID' => $entry['SectionID'] ?? null,
                'SubjectID' => $entry['SubjectID'],
                'RoomID' => $entry['RoomID'] ?? 1,
                'Day' => $entry['Day'],
                'Start_Time' => $entry['Start_Time'],
                'End_Time' => $entry['End_Time'],
            ]);
        }

        return response()->json(['message' => 'Schedules saved successfully!']);
    }
}
