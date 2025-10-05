<?php

namespace App\Http\Controllers;

use App\Exports\RegistrationsExport;
use App\Mail\ApprovalMail;
use App\Models\Strand;
use App\Models\Student;
use App\Models\StudentRegistration;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpWord\PhpWord;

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

    // ✅ Save new registration
    public function store(Request $request)
    {
        try {
            $data = $request->validate([
                // Names only letters
                'FirstName' => ['required', 'string', 'max:50', 'regex:/^[A-Za-z\s\-]+$/'],
                'MiddleName' => ['nullable', 'string', 'max:50', 'regex:/^[A-Za-z\s\-]+$/'],
                'LastName' => ['required', 'string', 'max:50', 'regex:/^[A-Za-z\s\-]+$/'],

                // Date & Gender
                'DOB' => 'required|date',
                'Gender' => 'required|string|in:Male,Female,Other',
                'Address' => 'required|string',

                // PH numbers only
                'ContactNo' => ['required', 'regex:/^(09\d{9}|\+639\d{9})$/'],
                'Email' => 'required|string|email|max:100|unique:student_registration,Email',

                // Academic
                'Strand' => 'required|string|in:Techpro Clusters,Academic Clusters',
                'GradeLevel' => 'required|string|in:Grade 11,Grade 12',

                // Parents
                'FatherFullName' => ['required', 'string', 'max:100', 'regex:/^[A-Za-z\s\-]+$/'],
                'MotherFullName' => ['required', 'string', 'max:100', 'regex:/^[A-Za-z\s\-]+$/'],
                'FatherContactNo' => ['required', 'regex:/^(09\d{9}|\+639\d{9})$/'],
                'MotherContactNo' => ['required', 'regex:/^(09\d{9}|\+639\d{9})$/'],

                // Files
                'Form138' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
                'PSA' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            ]);

            if ($request->hasFile('Form138')) {
                $filePath = $request->file('Form138')->store('form138', 'public');
                $data['Form138'] = $filePath;
            } else {
                $data['Form138'] = null;
            }

            if ($request->hasFile('PSA')) {
                $filePath = $request->file('PSA')->store('psa', 'public');
                $data['PSA'] = $filePath;
            } else {
                $data['PSA'] = null;
            }

            // default status
            $data['current_status'] = 'Pending';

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

        // validate thing, then just update.
        // if it updates teh status:
        // approved -> make new account n shi, make mail
        // pending -> delete the account?
        // rejected -> delete the accoutn?

        try {
            $registration = StudentRegistration::findOrFail($id);
            $isStatusUpdate = $request->has('current_status') && $request->current_status != $registration->current_status;

            if ($isStatusUpdate) {
                $this->handleStatusUpdate($request, $registration);

                return redirect()->route('students_registration.index')
                    ->with('success', 'Registration has been '.strtolower($request->current_status).' successfully');
            } else {
                $this->handleGeneralEdit($request, $registration);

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

    // ✅ Excel export
    public function exportExcel()
    {
        return Excel::download(new RegistrationsExport, 'student_registrations.xlsx');
    }

    // ✅ PDF export
    public function exportPDF()
    {
        $registrations = StudentRegistration::all();
        $pdf = Pdf::loadView('students_registration.report_pdf', compact('registrations'));

        return $pdf->download('student_registrations.pdf');
    }

    // ✅ Word export
    public function exportDoc()
    {
        $registrations = StudentRegistration::all();

        $phpWord = new PhpWord;
        $section = $phpWord->addSection();
        $section->addText('Student Registration Report', ['bold' => true, 'size' => 16]);

        foreach ($registrations as $reg) {
            $section->addText("ID: {$reg->RegistrationID}");
            $section->addText("Name: {$reg->FirstName} {$reg->LastName}");
            $section->addText("Strand: {$reg->Strand}, Grade: {$reg->GradeLevel}");
            $section->addText("Status: {$reg->current_status}");
            $section->addTextBreak(1);
        }

        $fileName = 'student_registrations.docx';
        $tempFile = tempnam(sys_get_temp_dir(), $fileName);
        $phpWord->save($tempFile, 'Word2007');

        return response()->download($tempFile, $fileName)->deleteFileAfterSend(true);
    }

    // private function getStrandIDByName($strandName)
    // {
    //     $strand = Strand::where('StrandName', $strandName)->first();
    //
    //     return $strand ? $strand->StrandID : null;
    // }

    private function handleGeneralEdit(Request $request, StudentRegistration $registration)
    {
        $data = $request->validate([
            // Names only letters
            'FirstName' => ['required', 'string', 'max:50', 'regex:/^[A-Za-z\s\-]+$/'],
            'MiddleName' => ['nullable', 'string', 'max:50', 'regex:/^[A-Za-z\s\-]+$/'],
            'LastName' => ['required', 'string', 'max:50', 'regex:/^[A-Za-z\s\-]+$/'],

            // Date & Gender
            'DOB' => 'required|date',
            'Gender' => 'required|string|in:Male,Female,Other',
            'Address' => 'required|string',

            // PH numbers only
            'ContactNo' => ['required', 'regex:/^(09\d{9}|\+639\d{9})$/'],
            'Email' => ['required', 'string', 'email', 'max:100', 'unique:student_registration,Email,'.$registration->RegistrationID.',RegistrationID'],

            // Academic
            'Strand' => 'required|exists:strands,StrandID',
            'GradeLevel' => 'required|string|in:Grade 11,Grade 12',

            // Parents
            'FatherFullName' => ['required', 'string', 'max:100', 'regex:/^[A-Za-z\s\-]+$/'],
            'MotherFullName' => ['required', 'string', 'max:100', 'regex:/^[A-Za-z\s\-]+$/'],
            'FatherContactNo' => ['required', 'regex:/^(09\d{9}|\+639\d{9})$/'],
            'MotherContactNo' => ['required', 'regex:/^(09\d{9}|\+639\d{9})$/'],

            // Files
            'Form138' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'PSA' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        if ($request->hasFile('Form138')) {
            $file = $request->file('Form138');
            $fileName = time().'_'.$file->getClientOriginalName();
            $filePath = $file->storeAs('form138', $fileName, 'public');
            $data['Form138'] = $filePath;
        }

        $registration->update($data);
    }

    private function handleStatusUpdate(Request $request, StudentRegistration $registration)
    {
        $newStatus = $request->current_status;
        $data = ['current_status' => $newStatus];

        switch ($newStatus) {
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
        Log::info('Processing Approval');
        try {
            $originalStatus = $registration->getOriginal('current_status');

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
                        'StrandID' => $registration->Strand,
                        'GradeLevel' => $registration->GradeLevel,
                        'SectionID' => null,
                        'password' => $hashedPassword,
                    ]);

                    Mail::to($registration->Email)->send(new ApprovalMail($registration, $plainPassword));
                }
            }
        } catch (\Exception $e) {
            throw new \Exception('Email sending failed: '.$e->getMessage());
        }
    }
}
