<?php

namespace App\Http\Controllers;

use App\Mail\ApprovalMail;
use App\Models\Student;
use App\Models\StudentRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class RegistrationController extends Controller
{
    public function __construct()
    {
        if (! Auth::check()) {
            redirect('/login')->send();
        }
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        if ($user->role !== 'Registrar' && $user->role !== 'Admin') {
            return redirect('/')->with('error', 'Unauthorized access');
        }

        $query = StudentRegistration::query();

        if ($request->has('search')) {
            $search = $request->get('search');
            $query->where('RegistrationID', 'LIKE', "%{$search}%");
        }

        $registrations = $query->paginate(5);

        return view('students_registration.index', compact('registrations'));
    }

    public function create()
    {
        return view('students_registration.create');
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
                'Form138' => 'required|file|max:10240', // any file type, max 10MB
            ]);

            if ($request->hasFile('Form138')) {
                $filePath = $request->file('Form138')->store('form138', 'public');
                $data['Form138'] = $filePath;
            } else {
                $data['Form138'] = null;
            }

            $data['Status'] = 'Pending';

            StudentRegistration::create($data);

            return redirect()->route('students_registration.index')
                ->with('success', 'Registration successful!');
        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['error' => 'Registration failed. '.$e->getMessage()]);
        }
    }

    public function edit($id)
    {
        $registration = StudentRegistration::findOrFail($id);

        return view('students_registration.edit', compact('registration'));
    }

    public function update(Request $request, $id)
    {
        Log::info('Updating registration data');
        Log::info($request->all());

        try {
            $registration = StudentRegistration::findOrFail($id);
            $isStatusUpdate = $request->has('current_status') && $request->current_status != $registration->current_status;

            if ($isStatusUpdate) {
                $this->handleStatusUpdate($request, $registration);

                return redirect()->route('students_registration.index')
                    ->with('success', 'Registration has been '.strtolower($request->current_status).' successfully');
            } else {
                $this->handleGeneralEdit($request, $registration, $id);

                return redirect()->route('students_registration.index')
                    ->with('success', 'Registration updated successfully');
            }
        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['error' => 'Update failed. '.$e->getMessage()]);
        }
    }

    public function destroy($id)
    {
        try {
            $registration = StudentRegistration::findOrFail($id);
            $registration->delete();

            return redirect()->route('students_registration.index')
                ->with('success', 'Registration deleted successfully');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Delete failed. '.$e->getMessage()]);
        }
    }

    private function handleStatusUpdate(Request $request, StudentRegistration $registration)
    {
        $data = ['Status' => $request->current_status];

        switch ($request->current_status) {
            case 'Approved':
                $data['approved_date'] = now();
                $data['rejected_date'] = null;

                $this->processApproval($registration, $request->current_status);
                break;

            case 'Rejected':
                $data['rejected_date'] = now();
                $data['approved_date'] = null;

                Student::where('Email', $registration->Email)
                    ->delete();
                break;

            default: // Pending
                $data['approved_date'] = null;
                $data['rejected_date'] = null;

                Student::where('Email', $registration->Email)
                    ->delete();
                break;
        }

        $registration->update($data);
    }

    private function processApproval(StudentRegistration $registration, string $newStatus)
    {
        try {
            $originalStatus = $registration->getOriginal('Status');

            if ($originalStatus !== 'Approved' && $newStatus === 'Approved') {
                $existingStudent = Student::where('RegistrationID', $registration->RegistrationID)->first();

                if (! $existingStudent) {
                    $plainPassword = Str::random(8);
                    $hashedPassword = Hash::make($plainPassword);

                    Student::create([
                        'RegistrationID' => $registration->RegistrationID,
                        'DOB' => $registration->DOB,
                        'Gender' => $registration->Gender,
                        'Address' => $registration->Address,
                        'ContactNo' => $registration->ContactNo,
                        'Email' => $registration->Email,
                        'StrandID' => $this->getStrandIDByName($registration->Strand),
                        'GradeLevel' => $registration->GradeLevel,
                        'SectionID' => null,
                        'password' => $hashedPassword,
                    ]);

                    Mail::to($registration->Email)->send(new ApprovalMail($registration));
                }
            }
        } catch (\Exception $e) {
            throw new \Exception('Email sending failed: '.$e->getMessage());
        }
    }

    private function handleGeneralEdit(Request $request, StudentRegistration $registration, $id)
    {
        $data = $request->validate([
            'FirstName' => 'required|string|max:50',
            'MiddleName' => 'nullable|string|max:50',
            'LastName' => 'required|string|max:50',
            'DOB' => 'required|date',
            'Gender' => 'required|string|in:Male,Female,Other',
            'Address' => 'required|string',
            'ContactNo' => 'required|string|max:15',
            'Email' => 'required|string|email|max:100|unique:student_registration,Email,'.$id.',RegistrationID',
            'GradeLevel' => 'required|string|in:Grade 11,Grade 12',
            'Strand' => 'required|string|in:STEM,ABM,HUMSS',
            'FatherFullName' => 'required|string|max:100',
            'MotherFullName' => 'required|string|max:100',
            'FatherContactNo' => 'required|string|max:15',
            'MotherContactNo' => 'required|string|max:15',
            'Form138' => 'nullable|file|max:10240',
            'current_status' => 'required|string|in:Pending,Approved,Rejected',
        ]);

        if ($request->hasFile('Form138')) {
            $file = $request->file('Form138');
            $fileName = time().'_'.$file->getClientOriginalName();
            $filePath = $file->storeAs('form138', $fileName, 'public');
            $data['Form138'] = $filePath;
        }

        $registration->update($data);
    }

    private function getStrandIDByName($strandName)
    {
        $strand = \App\Models\Strand::where('StrandName', $strandName)->first();

        return $strand ? $strand->StrandID : null;
    }
}
