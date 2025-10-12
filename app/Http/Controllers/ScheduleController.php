<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Schedule;
use App\Models\Section;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    /**
     * Display a paginated list of schedules with optional search.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $dayFilter = $request->input('day');
        $teacherFilter = $request->input('teacher');
        $roomFilter = $request->input('room');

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
            ->orderBy('Day')
            ->orderBy('Start_Time')
            ->paginate(5)
            ->withQueryString();

        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
        $teachers = Teacher::orderBy('LastName')->get();
        $rooms = Room::orderBy('Room_Number')->get();

        return view('schedule.schedule_list', compact('schedules', 'days', 'teachers', 'rooms'));
    }

    /**
     * Show the form for creating a new schedule.
     */
    public function create()
    {
        $subjects = Subject::all();
        $teachers = Teacher::all();
        $sections = Section::all();
        $rooms = Room::all();

        return view('schedule.create', compact('subjects', 'teachers', 'sections', 'rooms'));
    }

    /**
     * Store a newly created schedule.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'SubjectID' => 'required|exists:subjects,SubjectID',
            'TeacherID' => 'required|exists:teachers,TeacherID',
            'SectionID' => 'required|exists:sections,SectionID',
            'RoomID' => 'required|exists:rooms,RoomID',
            'Day' => 'required|in:Monday,Tuesday,Wednesday,Thursday,Friday',
            'Start_Time' => 'required|date_format:H:i',
            'End_Time' => 'required|date_format:H:i|after:Start_Time',
        ]);

        // Get the subject and section to check compatibility
        $subject = Subject::findOrFail($validated['SubjectID']);
        $section = Section::findOrFail($validated['SectionID']);

        // Core subjects are compatible with all sections
        // Elective subjects must match the strand of the section
        if ($subject->subject_type === 'Elective' && $subject->StrandID != $section->StrandID) {
            return back()
                ->withInput()
                ->withErrors([
                    'subject_section_mismatch' => 'The selected elective subject is not compatible with this section\'s strand.',
                ]);
        }

        // Check for scheduling conflicts
        $conflict = Schedule::where('Day', $validated['Day'])
            ->where(function ($q) use ($validated) {
                $q->where('TeacherID', $validated['TeacherID'])
                    ->orWhere('RoomID', $validated['RoomID'])
                    ->orWhere('SectionID', $validated['SectionID']);
            })
            ->where(function ($q) use ($validated) {
                $q->whereBetween('Start_Time', [$validated['Start_Time'], $validated['End_Time']])
                    ->orWhereBetween('End_Time', [$validated['Start_Time'], $validated['End_Time']])
                    ->orWhere(function ($q2) use ($validated) {
                        // Handles cases where new class fully contains another class
                        $q2->where('Start_Time', '<=', $validated['Start_Time'])
                            ->where('End_Time', '>=', $validated['End_Time']);
                    });
            })
            ->exists();

        if ($conflict) {
            return back()
                ->withInput()
                ->withErrors([
                    'conflict' => 'Schedule conflict detected. Either the teacher, section, or room is already booked at this time.',
                ]);
        }

        Schedule::create($validated);

        return redirect()
            ->route('schedule.index')
            ->with('success', 'Schedule created successfully');
    }

    /**
     * Show the form for editing an existing schedule.
     */
    public function edit(Schedule $schedule)
    {
        $subjects = Subject::all();
        $teachers = Teacher::all();
        $sections = Section::all();
        $rooms = Room::all();

        return view('schedule.edit', compact('schedule', 'subjects', 'teachers', 'sections', 'rooms'));
    }

    /**
     * Update an existing schedule.
     */
    public function update(Request $request, Schedule $schedule)
    {
        $validated = $request->validate([
            'SubjectID' => 'required|exists:subjects,SubjectID',
            'TeacherID' => 'required|exists:teachers,TeacherID',
            'SectionID' => 'required|exists:sections,SectionID',
            'RoomID' => 'required|exists:rooms,RoomID',
            'Day' => 'required|in:Monday,Tuesday,Wednesday,Thursday,Friday',
            'Start_Time' => 'required|date_format:H:i',
            'End_Time' => 'required|date_format:H:i|after:Start_Time',
        ]);

        // Check for scheduling conflicts (excluding the current schedule being updated)
        $conflict = Schedule::where('Day', $validated['Day'])
            ->where('ScheduleID', '!=', $schedule->ScheduleID)
            ->where(function ($q) use ($validated) {
                $q->where('TeacherID', $validated['TeacherID'])
                    ->orWhere('RoomID', $validated['RoomID'])
                    ->orWhere('SectionID', $validated['SectionID']);
            })
            ->where(function ($q) use ($validated) {
                $q->whereBetween('Start_Time', [$validated['Start_Time'], $validated['End_Time']])
                    ->orWhereBetween('End_Time', [$validated['Start_Time'], $validated['End_Time']])
                    ->orWhere(function ($q2) use ($validated) {
                        // Handles cases where new class fully contains another class
                        $q2->where('Start_Time', '<=', $validated['Start_Time'])
                            ->where('End_Time', '>=', $validated['End_Time']);
                    });
            })
            ->exists();

        if ($conflict) {
            return back()
                ->withInput()
                ->withErrors([
                    'conflict' => 'Schedule conflict detected. Either the teacher, section, or room is already booked at this time.',
                ]);
        }

        $schedule->update($validated);

        return redirect()->route('schedule.index')
            ->with('success', 'Schedule updated successfully');
    }

    /**
     * Delete a schedule.
     */
    public function destroy(Schedule $schedule)
    {
        $schedule->delete();

        return redirect()->route('schedule.index')
            ->with('success', 'Schedule deleted successfully');
    }
}
