<?php

namespace App\Http\Controllers;

use App\Mail\EnrollmentConfirmation;
use App\Models\Province;
use App\Models\SchoolYear;
use App\Models\Strand;
use App\Models\StudentRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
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
        $syears = SchoolYear::orderBy('start')->get();
        $provinces = Province::orderBy('province_name')->get();
        $strands = Strand::all();

        return view('public_student.student_register', compact('syears', 'provinces', 'strands'));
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

    public function store(Request $request)
    {
        $nameRegex = '/^[A-Za-zÑñ\s\'\-]+$/';
        $phoneRegex = '/^(09|\+639)\d{9}$/';
        $rules = [
            'LRN' => ['required', 'regex:/^[1-6]\d{5}(1[2-9]|[2-9]\d)\d{4}$/'],
            'DOB' => ['required', 'date'],
            'Gender' => ['required', 'in:Male,Female,Other'],

            'FirstName' => ['required', 'string', "regex:$nameRegex"],
            'MiddleName' => ['nullable', 'string', "regex:$nameRegex"],
            'LastName' => ['required', 'string', "regex:$nameRegex"],

            'GradeLevel' => ['required', 'string', 'in:Grade 11,Grade 12'],
            'semester' => ['required', 'in:1st Semester,2nd Semester'],
            'Strand' => ['required', 'exists:strands,StrandID'],
            'ContactNo' => ['required', 'string', "regex:$phoneRegex"],
            'Email' => ['required', 'email'],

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
            'LRN.regex' => 'The LRN must be a valid 12-digit Learner Reference Number in the correct format.',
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

        if ($validator->fails()) {
            return $request->expectsJson()
                ? response()->json(['status' => 'error', 'errors' => $validator->errors()], 422)
                : redirect()->back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();
        try {
            $data = $request->except(['Form138', 'PSA']);

            // Handle Form138 upload
            if ($request->hasFile('Form138')) {
                $file = $request->file('Form138');
                $uniqueName = Str::uuid()->toString().'.'.$file->getClientOriginalExtension();
                $path = $file->storeAs('form138', $uniqueName); // default disk is S3
                if (! $path || ! Storage::exists($path)) {
                    throw new \Exception('Failed to upload Form138.');
                }
                $data['Form138'] = $path;
            }

            // Handle PSA upload
            if ($request->hasFile('PSA')) {
                $file = $request->file('PSA');
                $uniqueName = Str::uuid()->toString().'.'.$file->getClientOriginalExtension();
                $path = $file->storeAs('psa', $uniqueName); // default disk is S3
                if (! $path || ! Storage::exists($path)) {
                    throw new \Exception('Failed to upload PSA.');
                }
                $data['PSA'] = $path;
            }

            $data['is_4ps'] = $request->has('is_4ps') ? 1 : 0;
            $data['application_date'] = now();
            $data['current_status'] = 'Pending';

            $student = StudentRegistration::create($data);

            DB::commit();

            try {
                $missing = [];
                if (! $student->Form138) {
                    $missing[] = 'Form 138 not uploaded';
                }
                if (! $student->PSA) {
                    $missing[] = 'PSA not uploaded';
                }
                Mail::to($student->Email)->send(new EnrollmentConfirmation($student, $missing));
            } catch (\Exception $e) {
                Log::error('Mail failed: '.$e->getMessage());
            }

            return redirect()->back()->with('success', 'Registration submitted successfully!')->withInput();

        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Student registration failed: '.$e->getMessage());

            return redirect()->back()->with('error', '❌ Registration failed. Please try again.')->withInput();
        }

        return redirect()->back()->with('success', 'Registration submitted successfully!')->withInput();
    }
}
