<?php

namespace App\Http\Controllers;

use App\Exports\RegistrationsExport;
use App\Mail\ApprovalMail;
use App\Models\Barangay;
use App\Models\City;
use App\Models\Province;
use App\Models\SchoolYear;
use App\Models\Strand;
use App\Models\Student;
use App\Models\StudentRegistration;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpWord\PhpWord;

class RegistrationController extends Controller
{
    public function index(Request $request)
    {
        // Fetch all school years for the dropdown
        $schoolYears = SchoolYear::orderBy('start', 'asc')->get();

        // Get the current school year for default selection
        $currentSchoolYear = SchoolYear::where('is_current', true)->first();

        // Get selected school year from the request or use current
        $selectedSchoolYearId = $request->input('school_year_id', $currentSchoolYear?->id);

        // Start the query
        $query = StudentRegistration::query();

        // Filter by Registration ID search
        if ($request->filled('search')) {
            $query->where('RegistrationID', 'LIKE', '%'.$request->input('search').'%');
        }

        // Filter by School Year
        if ($selectedSchoolYearId) {
            $query->where('school_year_id', $selectedSchoolYearId);
        }

        // Get paginated results
        $registrations = $query->orderBy('created_at', 'desc')->paginate(5);

        return view('students_registration.index', compact(
            'registrations',
            'schoolYears',
            'selectedSchoolYearId'
        ));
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
        $provinces = Province::all();
        $cities = City::where('province_code', $registration->province_code)->get();
        $barangays = Barangay::where('city_code', $registration->city_code)->get();

        $clusters = Strand::all()->groupBy('cluster');

        return view('students_registration.edit', compact(
            'registration',
            'provinces',
            'cities',
            'barangays',
            'clusters'
        ));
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
                // handleGeneralEdit will now call $validator->validate() and throw ValidationException on failures
                $this->handleGeneralEdit($request, $registration);

                if (Auth::guard('students')->check()) {
                    return redirect()->route('student.enrollment-status')->with('success', 'Information updated successfully!');
                }

                if (Auth::guard('web')->check()) {
                    return redirect()->route('students_registration.index')->with('success', 'Student info updated successfully!');
                }

                return redirect('/')->with('error', 'Session expired. Please log in again.');
            }
        } catch (\Exception $e) {
            // Let Laravel handle validation exceptions so redirects / JSON validation responses remain intact
            if ($e instanceof \Illuminate\Validation\ValidationException) {
                throw $e;
            }

            return redirect()->back()->withInput()->with('error', 'Update failed. '.$e->getMessage());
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

    // note: fix success message showing even though it failed
    private function handleGeneralEdit(Request $request, StudentRegistration $registration)
    {
        $nameRegex = '/^[A-Za-zÑñ\s\'\-]+$/';
        $phoneRegex = '/^(09|\+639)\d{9}$/';
        $rules = [
            'LRN' => [
                'sometimes',
                'required',
                'regex:/^[1-6]\d{5}(1[2-9]|[2-9]\d)\d{4}$/',
                Rule::unique('student_registration', 'LRN')
                    ->ignore($registration->getKey(), $registration->getKeyName()),
            ],
            'DOB' => ['required', 'date'],
            'Gender' => ['required', 'in:Male,Female,Other'],

            'FirstName' => ['required', 'string', "regex:$nameRegex"],
            'MiddleName' => ['nullable', 'string', "regex:$nameRegex"],
            'LastName' => ['required', 'string', "regex:$nameRegex"],

            'GradeLevel' => ['required', 'string', 'in:Grade 11,Grade 12'],
            'semester' => ['required', 'in:1st Semester,2nd Semester'],
            'Strand' => ['required', 'exists:strands,StrandID'],
            'ContactNo' => ['required', 'string', "regex:$phoneRegex"],
            'Email' => ['sometimes',
                'required',
                'email',
                Rule::unique('student_registration', 'Email')
                    ->ignore($registration->getKey(), $registration->getKeyName()),
            ],

            'father_first_name' => ['nullable', 'string', "regex:$nameRegex"],
            'father_middle_name' => ['nullable', 'string', "regex:$nameRegex"],
            'father_last_name' => ['nullable', 'string', "regex:$nameRegex"],
            'FatherContactNo' => ['nullable', 'string', "regex:$phoneRegex"],

            'mother_first_name' => ['nullable', 'string', "regex:$nameRegex"],
            'mother_middle_name' => ['nullable', 'string', "regex:$nameRegex"],
            'mother_last_name' => ['nullable', 'string', "regex:$nameRegex"],
            'MotherContactNo' => ['nullable', 'string', "regex:$phoneRegex"],

            'guardian_first_name' => ['nullable', 'string', "regex:$nameRegex"],
            'guardian_middle_name' => ['nullable', 'string', "regex:$nameRegex"],
            'guardian_last_name' => ['nullable', 'string', "regex:$nameRegex"],
            'GuardianContactNo' => ['nullable', 'string', "regex:$phoneRegex"],
            'guardian_relation' => ['nullable', 'string', 'in:Grandparent,Aunt,Uncle,Sibling,Relative,Other'],

            'province_code' => ['required', 'string', 'size:4', 'exists:provinces,province_code'],
            'city_code' => ['required', 'string', 'size:6', 'exists:cities,city_code'],
            'brgy_code' => ['required', 'string', 'size:9', 'exists:barangays,brgy_code'],

            'LastGradeLevel' => ['nullable', 'string', 'in:Grade 10,Grade 11'],
            'last_sy_attended_start' => ['nullable', 'digits:4'],
            'last_sy_attended_end' => ['nullable', 'digits:4'],
            'last_school_attended' => ['nullable', 'string', 'exists:schools,beis_id'],

            'Form138' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png'],
            'PSA' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png'],
        ];

        $messages = [
            'LRN.unique' => 'The provided LRN is already registered.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        $validator->after(function ($validator) use ($request) {
            $contactFields = [
                'father' => 'FatherContactNo',
                'mother' => 'MotherContactNo',
                'guardian' => 'GuardianContactNo',
            ];
            $hasCompleteParentOrGuardian = false;
            foreach ($contactFields as $type => $contactField) {
                if (
                    $request->filled("{$type}_first_name") &&
                    $request->filled("{$type}_last_name") &&
                    $request->filled($contactField)
                ) {
                    $hasCompleteParentOrGuardian = true;
                    break;
                }
            }
            if (! $hasCompleteParentOrGuardian) {
                $validator->errors()->add(
                    'parent_or_guardian',
                    'You must provide first name, last name, and contact number for at least one parent or guardian.'
                );
            }

            // Require guardian_relation if any guardian field is filled
            $guardianFields = ['guardian_first_name', 'guardian_middle_name', 'guardian_last_name', 'GuardianContactNo'];
            $anyGuardianFieldFilled = collect($guardianFields)->some(fn ($field) => $request->filled($field));
            if ($anyGuardianFieldFilled && ! $request->filled('guardian_relation')) {
                $validator->errors()->add(
                    'guardian_relation',
                    'Please select the guardian relation when providing guardian information.'
                );
            }

            $fields = ['LastGradeLevel', 'last_sy_attended_start', 'last_sy_attended_end', 'last_school_attended'];
            $filledCount = collect($fields)->filter(fn ($field) => $request->filled($field))->count();
            if ($filledCount > 0 && $filledCount < count($fields)) {
                $validator->errors()->add(
                    'last_school_info',
                    'Returning Learners: All fields must be filled or left completely empty.'
                );
            }

            if ($request->filled('last_sy_attended_start') && $request->filled('last_sy_attended_end')) {
                if ((int) $request->last_sy_attended_end !== (int) $request->last_sy_attended_start + 1) {
                    $validator->errors()->add(
                        'last_sy_attended_end',
                        'Returning Learners: The school years must be one year apart.'
                    );
                }
            }
        });

        $validator->validate();

        // --- Prepare and update registration data ---
        $data = $request->except(['Form138', 'PSA']);
        if ($request->hasFile('Form138')) {
            $data['Form138'] = $request->file('Form138')->store('form138', 'public');
        }
        if ($request->hasFile('PSA')) {
            $data['PSA'] = $request->file('PSA')->store('psa', 'public');
        }

        $data['is_4ps'] = $request->has('is_4ps') ? 1 : 0;
        $registration->update($data);

        // --- Update associated student record if exists ---
        $student = $registration->student;
        if ($student) {
            $student->update([
                'DOB' => $registration->DOB,
                'Gender' => $registration->Gender,
                'ContactNo' => $registration->ContactNo,
                'StrandID' => $registration->Strand,
                'GradeLevel' => $registration->GradeLevel,
            ]);
        }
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
        try {
            $originalStatus = $registration->getOriginal('current_status');

            if ($originalStatus !== 'Approved' && $newStatus === 'Approved') {
                $existingStudent = Student::where('Email', $registration->Email)->first();
                if (! $existingStudent) {
                    $plainPassword = Str::random(8);
                    $hashedPassword = Hash::make($plainPassword);

                    Student::create([
                        'RegistrationID' => $registration->RegistrationID,
                        'DOB' => $registration->DOB,
                        'Gender' => $registration->Gender,
                        'ContactNo' => $registration->ContactNo,
                        'Email' => $registration->Email,
                        'StrandID' => $registration->Strand,
                        'GradeLevel' => $registration->GradeLevel,
                        'SectionID' => null,
                        'password' => $hashedPassword,
                    ]);

                    Mail::to($registration->Email)->send(new ApprovalMail($registration, $plainPassword));
                } else {
                    $existingStudent->update([
                        'RegistrationID' => $registration->RegistrationID,
                        'GradeLevel' => $registration->GradeLevel,
                        'StrandID' => $registration->Strand,
                        'SectionID' => null,
                    ]);

                    Log::info("Student ID {$existingStudent->id} promoted to {$registration->GradeLevel}");
                }

            }
        } catch (\Exception $e) {
            throw new \Exception('Email sending failed: '.$e->getMessage());
        }
    }
}
