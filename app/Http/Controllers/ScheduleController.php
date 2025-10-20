<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Schedule;
use App\Models\Section;
use App\Models\Subject;
use App\Models\Teacher;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $dayFilter = $request->input('day');
        $teacherFilter = $request->input('teacher');
        $roomFilter = $request->input('room');
        $sectionFilter = $request->input('section');

        $schedules = Schedule::with(['room', 'teacher', 'subject', 'section'])
            ->when($search, function ($query, $search) {
                $query->whereHas('subject', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                });
            })
            ->when($dayFilter, function ($query, $dayFilter) {
                $query->where('Day', $dayFilter);
            })
            ->when($teacherFilter, function ($query, $teacherFilter) {
                $query->where('TeacherID', $teacherFilter);
            })
            ->when($roomFilter, function ($query, $roomFilter) {
                $query->where('RoomID', $roomFilter);
            })
            ->when($sectionFilter, function ($query, $sectionFilter) {
                $query->where('SectionID', $sectionFilter);
            })
            ->orderBy('Day')
            ->orderBy('Start_Time')
            ->paginate(5)
            ->withQueryString();

        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
        $teachers = Teacher::orderBy('LastName')->get();
        $rooms = Room::orderBy('Room_Number')->get();
        $sections = Section::orderBy('Section_Name')->get();

        return view('schedule.schedule_list', compact('schedules', 'days', 'teachers', 'rooms', 'sections'));
    }

    // public function index()
    // {
    //     $teachers = Teacher::orderBy('LastName')->get();
    //     $sections = Section::orderBy('Section_Name')->get();
    //
    //     return view('schedule.schedule_overview', compact('teachers', 'sections'));
    // }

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
        Log::info('CREATEING SCHEDULE SHITE');
        Log::info($request);

        $validated = $request->validate([
            'SubjectID' => 'required|exists:subjects,SubjectID',
            'TeacherID' => 'required|exists:teachers,TeacherID',
            'SectionID' => 'required|exists:sections,SectionID',
            'RoomID' => 'required|exists:rooms,RoomID',
            'Day' => 'required|in:Monday,Tuesday,Wednesday,Thursday,Friday',
            'Start_Time' => 'required|date_format:H:i',
            'End_Time' => 'nullable|date_format:H:i|after:Start_Time',
        ]);

        $subject = Subject::find($validated['SubjectID']);
        $section = Section::find($validated['SectionID']);
        $teacher = Teacher::find($validated['TeacherID']);
        $room = Room::find($validated['RoomID']);

        $errors = [];

        // Elective / strand compatibility
        if ($subject->subject_type === 'Elective' && $subject->StrandID != $section->StrandID) {
            $errors['SubjectID'] = 'Elective subject not compatible with section strand.';
        }

        if (! in_array($section->Grade_Level, [$subject->Grade_Level, 'Both'])) {
            $errors['SubjectID'] = 'Subject not offered for this grade level.';
        }

        if ($teacher->Subject_Specialization != $subject->StrandID) {
            $errors['TeacherID'] = 'Teacher not specialized for this subject strand.';
        }

        if ($room->Room_Type !== $subject->preferred_room_type) {
            $errors['RoomID'] = 'Room type not suitable for this subject.';
        }

        // if ($room->Grade_Level !== $section->Grade_Level) {
        //     $errors['RoomID'] = 'Room grade level mismatch.';
        // }

        if ($this->hasConflict($validated)) {
            $errors['conflict'] = 'Teacher, section, or room already booked at this time.';
        }

        $teacherLoad = Schedule::where('TeacherID', $teacher->TeacherID)
            ->where('Day', $validated['Day'])
            ->count();
        if ($teacherLoad >= 5) {
            $errors['TeacherID'] = 'This teacher has reached their daily teaching limit.';
        }

        if (! empty($errors)) {
            return back()->withInput()->withErrors($errors);
        }

        // Default end time if null
        $validated['End_Time'] ??= \Carbon\Carbon::createFromFormat('H:i', $validated['Start_Time'])
            ->addHour()
            ->format('H:i');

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

        $rooms = Room::all();
        $teachers = Teacher::all();
        $subjects = Subject::all();
        $sections = Section::all();

        return view('schedule.detail', compact('schedules', 'title', 'rooms', 'teachers', 'subjects', 'sections'));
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

        $rooms = Room::all();
        $teachers = Teacher::all();
        $subjects = Subject::all();
        $sections = Section::all();

        return view('schedule.detail', compact('schedules', 'title', 'rooms', 'teachers', 'subjects', 'sections'));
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

    public function filter(Request $request)
    {
        $type = $request->query('type');

        switch ($type) {
            case 'subjects':
                $sectionId = $request->query('section_id');
                $section = Section::find($sectionId);

                if (! $section) {
                    return response()->json([]);
                }

                $subjects = Subject::where(function ($q) use ($section) {
                    $q->whereNull('StrandID') // core subjects
                        ->orWhere('StrandID', $section->StrandID);
                })
                    ->where(function ($q) use ($section) {
                        $q->where('Grade_Level', $section->Grade_Level)
                            ->orWhere('Grade_Level', 'Both');
                    })
                    ->orderBy('name')
                    ->get(['SubjectID', 'name']);

                return response()->json($subjects);

            case 'options':
                $subjectId = $request->query('subject_id');
                $day = $request->query('day');
                $startTime = $request->query('start_time');

                $subject = Subject::find($subjectId);
                if (! $subject || ! $day || ! $startTime) {
                    return response()->json(['teachers' => [], 'rooms' => []]);
                }

                $teacherDailyLimit = 5;

                // Teachers: filter by availability
                $teachers = Teacher::query();
                if (! is_null($subject->StrandID)) {
                    $teachers->where('Subject_Specialization', $subject->StrandID);
                }

                $teachers = $teachers->get()->filter(function ($teacher) use ($day, $startTime, $teacherDailyLimit) {
                    $conflict = Schedule::where('TeacherID', $teacher->TeacherID)
                        ->where('Day', $day)
                        ->where('Start_Time', $startTime)
                        ->exists();

                    $dailyCount = Schedule::where('TeacherID', $teacher->TeacherID)
                        ->where('Day', $day)
                        ->count();

                    return ! $conflict && $dailyCount < $teacherDailyLimit;
                })->values();

                // Rooms – no grade level restriction
                $rooms = Room::where('Room_Type', $subject->preferred_room_type)
                    ->orderBy('Room_Number')
                    ->get(['RoomID', 'Room_Number']);

                return response()->json([
                    'teachers' => $teachers->map(fn ($t) => [
                        'TeacherID' => $t->TeacherID,
                        'FirstName' => $t->FirstName,
                        'LastName' => $t->LastName,
                    ]),
                    'rooms' => $rooms,
                ]);

            default:
                return response()->json(['error' => 'Invalid filter type'], 400);
        }
    }
}
