<?php

namespace App\Http\Controllers;

use App\Mail\EnrollmentConfirmation;
use App\Models\Section;
use App\Models\Strand;
use App\Models\Student;
use App\Models\StudentRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class PublicStudentRegistrationController extends Controller
{
    public function student_register_Form(Request $request)
    {
        $query = StudentRegistration::query();

        if ($request->has('search')) {
            $search = $request->get('search');
            $query->where('RegistrationID', 'LIKE', "%{$search}%");
        }

        $registrations = $query->get();

        return view('public_registration.student_register', compact('registrations'));
    }

    public function student_register()
    {
        return view('public_student.student_register');
    }

    public function showOldRegistrationForm()
    {
        return view('public_student.old_student_registration');
    }

    public function store(Request $request)
    {
        try {
            $data = $request->validate([
                'FirstName' => 'required|string|max:50',
                'MiddleName' => 'nullable|string|max:50',
                'LastName' => 'required|string|max:50',
                'DOB' => 'required|date',
                'Gender' => 'required|string|in:Male,Female,Other',
                'Address' => 'required|string',
                'ContactNo' => 'required|string|max:15',
                'Email' => 'required|string|email|max:100|unique:student_registration',
                'Strand' => 'required|string|in:STEM,ABM,HUMSS',
                'GradeLevel' => 'required|string|in:Grade 11,Grade 12',
                'FatherFullName' => 'required|string|max:100',
                'MotherFullName' => 'required|string|max:100',
                'FatherContactNo' => 'required|string|max:15',
                'MotherContactNo' => 'required|string|max:15',
                'Form138' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            ]);

            if ($request->hasFile('Form138')) {
                $filePath = $request->file('Form138')->store('form138', 'public');
                $data['Form138'] = $filePath;
            } else {
                $data['Form138'] = null;
            }

            $data['application_date'] = now();
            $data['current_status'] = 'Pending';

            $registration = StudentRegistration::create($data);
            $plainPassword = Str::random(10);

            $strandId = Strand::where('Strand_Name', $registration->Strand)->first()->StrandID;

            $studentData = [
                'RegistrationID' => $registration->RegistrationID,
                'DOB' => $registration->DOB,
                'Gender' => $registration->Gender,
                'Address' => $registration->Address,
                'ContactNo' => $registration->ContactNo,
                'Email' => $registration->Email,
                'GradeLevel' => $registration->GradeLevel,
                'StrandID' => $strandId,
                'SectionID' => Section::where('StrandID', $strandId)->first()->SectionID,
                'password' => Hash::make($plainPassword),
            ];

            // Create the Student record (account) with pending status
            $student = Student::create($studentData);

            $missing = [];

            if (empty($registration->FatherFullName)) {
                $missing[] = 'Father\'s full name not provided';
            }

            if (empty($registration->MotherFullName)) {
                $missing[] = 'Mother\'s full name not provided';
            }

            if (empty($registration->FatherContactNo)) {
                $missing[] = 'Father\'s contact number not provided';
            }

            if (empty($registration->MotherContactNo)) {
                $missing[] = 'Mother\'s contact number not provided';
            }

            // Acknowledgement for submission of form. This now has the password.
            Mail::to($student->Email)->send(new EnrollmentConfirmation($registration, $missing, $plainPassword));

            return back()->with('success', 'Registration submitted successfully!');
        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
