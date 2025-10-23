<?php

namespace App\Http\Controllers;

use App\Models\Province;
use App\Models\Schedule;
use App\Models\SchoolYear;
use App\Models\Section;
use App\Models\Strand;
use App\Models\Student;
use App\Models\StudentRegistration;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $query = Student::with(['registration', 'strand', 'section']);

        if ($request->has('search')) {
            $search = $request->get('search');
            $query->where('StudentID', 'LIKE', "%{$search}%")
                ->orWhereHas('registration', function ($q) use ($search) {
                    $q->where('FirstName', 'LIKE', "%{$search}%")
                        ->orWhere('LastName', 'LIKE', "%{$search}%");
                });
        }

        $students = $query->paginate(5);

        return view('students.index', compact('students'));
    }

    public function updateInfo(Request $request, $id)
    {
        $validated = $request->validate([
            'FirstName' => 'required|string|max:255',
            'MiddleName' => 'nullable|string|max:255',
            'LastName' => 'required|string|max:255',
            'Email' => 'required|email|max:255',
            'ContactNo' => 'required|string|max:20',
            'Address' => 'nullable|string|max:255',
            'DOB' => 'nullable|date',
        ]);

        $student = \App\Models\Student::findOrFail($id);
        $student->update($validated);

        return redirect()->back()->with('success', 'Information updated successfully!');
    }

    public function create()
    {
        $strands = Strand::all();
        $students = StudentRegistration::where('current_status', 'Approved')->get();
        $sections = Section::all();

        return view('students.create', compact('students', 'strands', 'sections'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'RegistrationID' => 'required|exists:student_registration,RegistrationID',
            'DOB' => 'required|date',
            'Gender' => 'required|in:Male,Female,Other',
            'Address' => 'required|string|max:255',
            'ContactNo' => 'required|string|max:255',
            'Email' => 'required|email|unique:students,Email',
            'StrandID' => 'required|exists:strands,StrandID',
            'GradeLevel' => 'required|in:Grade 11,Grade 12',
            'SectionID' => 'required|exists:sections,SectionID',
            'Password' => 'nullable|string|min:8|confirmed',
        ]);

        if (! empty($validated['Password'])) {
            $validated['Password'] = Hash::make($validated['Password']);
        } else {
            unset($validated['Password']);
        }

        Student::create($validated);

        return redirect()->route('students.index')->with('success', 'Student created successfully');
    }

    public function edit($id)
    {
        $students = Student::with(['registration', 'strand', 'section'])->findOrFail($id);
        $strands = Strand::all();
        $sections = Section::all();

        return view('students.edit', compact('students', 'strands', 'sections'));
    }

    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $validated = $request->validate([
            'RegistrationID' => 'required|exists:student_registration,RegistrationID',
            'DOB' => 'required|date',
            'Gender' => 'required|in:Male,Female,Other',
            'ContactNo' => 'required|string|max:255',
            'Email' => [
                'required',
                'email',
                Rule::unique('students', 'Email')->ignore($id, 'StudentID'),
            ],
            'StrandID' => 'required|exists:strands,StrandID',
            'GradeLevel' => 'required|in:Grade 11,Grade 12',
            'SectionID' => 'required|exists:sections,SectionID',
            // 'Password' => 'nullable|string|min:8|confirmed',
        ]);

        if (! empty($validated['Password'])) {
            $validated['Password'] = Hash::make($validated['Password']);
        } else {
            unset($validated['Password']);
        }

        $student->update($validated);

        return redirect()->route('students.index')->with('success', 'Student updated successfully.');
    }

    public function destroy($id)
    {
        $student = Student::findOrFail($id);
        $student->delete();

        return redirect()->route('students.index')->with('success', 'Student deleted successfully');
    }

    public function searchStudent(Request $request)
    {
        try {
            $studentId = $request->input('student_id');

            $student = Student::with(['registration', 'strand', 'section'])
                ->where('StudentID', $studentId)
                ->where('GradeLevel', 'Grade 11')
                ->first();

            if (! $student) {
                return back()->with('error', 'Student not found or not in Grade 11');
            }

            return view('public_student.old_student_registration', compact('student'));

        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function studentDashboard()
    {
        $student = Auth::guard('students')->user(); // FIXED

        return view('student.dashboard', compact('student'));
    }

    public function subjects(Request $request)
    {
        $student = Auth::guard('students')->user();

        $currentMonth = now()->month;
        $currentSemester = $currentMonth >= 8 || $currentMonth <= 3 ? '1st Semester' : '2nd Semester';

        $coreSubjects = Subject::where('subject_type', 'Core')
            ->where(function ($query) use ($student) {
                $query->where('Grade_Level', $student->GradeLevel)
                    ->orWhere('Grade_Level', 'Both');
            })
            ->orderBy('name')
            ->get();

        $electiveSubjects = Subject::where('subject_type', 'Elective')
            ->where('StrandID', $student->strand->StrandID)
            ->where(function ($query) use ($student) {
                $query->where('Grade_Level', $student->GradeLevel)
                    ->orWhere('Grade_Level', 'Both');
            })
            ->orderBy('name')
            ->get();

        $subjects = $coreSubjects->merge($electiveSubjects);

        return view('student.subjects', compact('subjects', 'student', 'currentSemester'));
    }

    public function schedule(Request $request)
    {
        $student = Auth::guard('students')->user();

        $schedules = Schedule::with(['subject', 'teacher', 'room'])
            ->where('SectionID', $student->SectionID)
            ->get();

        return view('student.schedule', compact('schedules', 'student'));
    }

    public function enrollmentStatus()
    {
        $student = Auth::guard('students')->user();

        $alreadyEnrolledG12 = StudentRegistration::where('LRN', $student->registration->LRN)
            ->where('GradeLevel', 'Grade 12')
            ->exists();

        $schoolYears = SchoolYear::orderBy('start')->get();
        $student = Auth::guard('students')->user();
        $registration = $student->registration;
        $provinces = Province::all();

        return view('student.enrollment_status', compact('student', 'registration', 'provinces', 'schoolYears', 'alreadyEnrolledG12'));
    }

    public function getPromoted(Request $request, $id)
    {
        $request->validate([
            'school_year_id' => 'required|exists:school_years,id',
        ]);

        $existingRegistration = StudentRegistration::findOrFail($id);

        if ($existingRegistration->school_year_id == $request->school_year_id) {
            return back()->with('error', 'Cannot enroll in the same school year.');
        }

        if (strtolower($existingRegistration->GradeLevel) !== 'grade 11') {
            return back()->with('error', 'Only Grade 11 students can be promoted to Grade 12.');
        }

        $newRegistrationData = $existingRegistration->replicate()->toArray();
        $newRegistrationData['school_year_id'] = $request->school_year_id;
        $newRegistrationData['GradeLevel'] = 'Grade 12';
        $newRegistrationData['application_date'] = now();
        $newRegistrationData['current_status'] = 'Pending';
        $newRegistrationData['approved_date'] = null;
        $newRegistrationData['rejected_date'] = null;

        try {
            $newRegistration = StudentRegistration::create($newRegistrationData);

            return redirect()
                ->back()
                ->with('success', 'Student successfully enrolled for Grade 12.');
        } catch (\Exception $e) {
            Log::error('Promotion failed: '.$e->getMessage());

            return back()->with('error', 'An error occurred while promoting the student. Please try again.');
        }
    }
}
