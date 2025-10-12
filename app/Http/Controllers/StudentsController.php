<?php

namespace App\Http\Controllers;

use App\Models\Section;
use App\Models\Strand;
use App\Models\Student;
use App\Models\StudentRegistration;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentsController extends Controller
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
            'SectionID' => 'required|string|max:255',
        ]);

        Student::create($validated);

        return redirect()->route('students.index')->with('success', 'Student created successfully');
    }

    public function edit($id)
    {
        $student = Student::findOrFail($id);
        $strands = Strand::all();
        $students = Student::findOrFail($id);

        return view('students.edit', compact('students', 'strands'));
    }

    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $validated = $request->validate([
            'RegistrationID' => 'required|exists:student_registration,RegistrationID',
            'DOB' => 'required|date',
            'Gender' => 'required|in:Male,Female,Other',
            'Address' => 'required|string|max:255',
            'ContactNo' => 'required|string|max:255',
            'Email' => [
                'required',
                'email',
                Rule::unique('students', 'Email')->ignore($id, 'StudentID'),
            ],
            'StrandID' => 'required|exists:strands,StrandID',
            'GradeLevel' => 'required|in:Grade 11,Grade 12',
            'SectionID' => 'required|string|max:255',
        ]);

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
}
