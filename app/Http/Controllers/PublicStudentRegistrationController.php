<?php

namespace App\Http\Controllers;

use App\Mail\EnrollmentConfirmation;
use App\Models\StudentRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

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

    public function checkEmail(Request $request)
    {
        $exists = StudentRegistration::where('Email', $request->email)->exists();

        return response()->json(['exists' => $exists]);
    }

    // ✅ Store new registration
    public function store(Request $request)
    {
        try {
            $data = $request->validate([
                // Names
                'FirstName'  => ['required', 'string', 'max:50', 'regex:/^[A-Za-z.\'\s\-]+$/'],
                'MiddleName' => ['nullable', 'string', 'max:50', 'regex:/^[A-Za-z.\'\s\-]+$/'],
                'LastName'   => ['required', 'string', 'max:50', 'regex:/^[A-Za-z.\'\s\-]+$/'],

                // Date & Gender
                'DOB'             => 'required|date',
                'Gender'          => 'required|string|in:Male,Female,Other',
                'Address'         => 'required|string',

                // Contact
                'ContactNo'       => ['required', 'regex:/^(09\d{9}|\+639\d{9})$/'],
                'Email'           => 'required|string|email|max:100|unique:student_registration,Email',
                

                // Academic
                'Strand'          => 'required|integer|exists:strands,StrandID',
                'GradeLevel'      => 'required|string|in:Grade 11,Grade 12',

                // Parents
                'FatherFullName' => ['required', 'string', 'max:100', 'regex:/^[A-Za-z.\'\s\-]+$/'],
                'MotherFullName' => ['required', 'string', 'max:100', 'regex:/^[A-Za-z.\'\s\-]+$/'],
                'FatherContactNo' => ['required', 'regex:/^(09\d{9}|\+639\d{9})$/'],
                'MotherContactNo' => ['required', 'regex:/^(09\d{9}|\+639\d{9})$/'],

                // Files
                'Form138'         => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
                'PSA'             => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            ]);

            // ✅ Handle Form138
            if ($request->hasFile('Form138')) {
                $file = $request->file('Form138');
                $fileName = time().'_'.$file->getClientOriginalName();
                $filePath = $file->storeAs('form138', $fileName, 'public');
                $data['Form138'] = $filePath;
            } else {
                $data['Form138'] = null;
            }

            // ✅ Handle PSA
            if ($request->hasFile('PSA')) {
                $file = $request->file('PSA');
                $fileName = time().'_'.$file->getClientOriginalName();
                $filePath = $file->storeAs('psa', $fileName, 'public');
                $data['PSA'] = $filePath;
            } else {
                $data['PSA'] = null;
            }

            // ✅ System fields
            $data['application_date'] = now();
            $data['current_status'] = 'Pending';
            $data['Status'] = 'Pending';

            // ✅ Save
            $student = StudentRegistration::create($data);

            // ✅ Missing data check
            $missing = [];
            if (! $student->Form138) {
                $missing[] = 'Form 138 not uploaded';
            }
            if (! $student->PSA) {
                $missing[] = 'PSA not uploaded';
            }
            if (! $student->GradeLevel) {
                $missing[] = 'Grade Level missing';
            }
            if (! $student->Strand) {
                $missing[] = 'Strand missing';
            }
            if (! $student->FatherContactNo) {
                $missing[] = 'Father Contact No missing';
            }
            if (! $student->MotherContactNo) {
                $missing[] = 'Mother Contact No missing';
            }

            // ✅ Send email safely
            try {
                Mail::to($student->Email)->send(new EnrollmentConfirmation($student, $missing));
            } catch (\Exception $mailError) {
                Log::error('Mail send failed: '.$mailError->getMessage());
            }

            return back()->with('success', 'Registration submitted successfully!');
        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
