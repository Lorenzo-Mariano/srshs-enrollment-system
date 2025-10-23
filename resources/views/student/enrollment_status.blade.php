<!DOCTYPE html>
<html lang="en" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enrollment Status</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha2/dist/css/bootstrap.min.css?v=2">
    <script src="https://kit.fontawesome.com/ae360af17e.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="icon" type="image/png" href="{{ asset('images/Um logo.png') }}">
    <style>
        .container-fluid,
        .flex-grow-container,
        .card {
            height: 100%;
        }

        .card-body {
            max-height: 100%;
            overflow: unset;
        }

        /* Visually indicate readonly/disabled fields */
        .readonly-field {
            background-color: #f5f7fa !important;
            border-color: #e6eaef !important;
            color: #495057 !important;
            box-shadow: none !important;
        }

        select.readonly-field {
            /* make disabled selects look similar to readonly inputs */
            background-color: #eef1f5 !important;
        }

        .form-control[readonly]::placeholder,
        .readonly-field::placeholder {
            color: #6c757d !important;
            opacity: 1 !important;
        }

        .form-check-input[disabled]+.form-check-label {
            opacity: 0.85;
        }
    </style>
</head>

<body>
    <div class="wrapper">
        @include('layouts.sidebar')
        <div class="main">
            @include('layouts.navbar')

            <main class="content px-3 py-2">
                <div class="container-fluid content-wrapper">
                    {{-- Flash messages --}}
                    @if (session('success'))
                        <div class="alert alert-success mt-3">{{ session('success') }}</div>
                    @endif
                    @if (session('error'))
                        <div class="alert alert-danger mt-3">{{ session('error') }}</div>
                    @endif

                    <div class="row flex-grow-container">
                        <div class="col-12 d-flex flex-column h-100">
                            {{-- Always show the form (readonly by default). Keep approval status and edit button --}}
                            <div class="card border mt-3 shadow-sm">
                                <div
                                    class="card-header bg-transparent d-flex justify-content-between align-items-center">
                                    <h5 class="card-title mb-0">Student Information</h5>
                                    <div>
                                        @php
                                            $statusColor =
                                                [
                                                    'Approved' => 'success',
                                                    'Pending' => 'warning text-dark',
                                                    'Rejected' => 'danger',
                                                ][$registration->current_status] ?? 'secondary';
                                        @endphp

                                        @if (!$alreadyEnrolledG12)
                                            <button class="btn btn-success btn-sm" data-bs-toggle="modal"
                                                data-bs-target="#enrollG12Modal">
                                                <i class="fa-solid fa-arrow-up me-1"></i>Enroll for G12
                                            </button>
                                        @endif

                                        <span class="badge bg-{{ $statusColor }} p-2 me-2" style="font-size: 13px;">
                                            <i class="fa-solid fa-check"></i>
                                            {{ $registration->current_status }} -
                                            {{ date('Y') }}-{{ date('Y') + 1 }}
                                        </span>

                                        @if ($registration->is_4ps)
                                            <span class="badge bg-warning text-dark p-2 me-2" style="font-size: 13px;">
                                                4Ps Beneficiary
                                            </span>
                                        @endif

                                        <button id="editBtn" class="btn btn-primary btn-sm">
                                            <i class="fa-solid fa-pen-to-square me-1"></i>Edit Info
                                        </button>
                                        <button id="saveBtn" class="btn btn-success btn-sm d-none" form="editForm"
                                            type="submit">
                                            <i class="fa-solid fa-save me-1"></i>Save
                                        </button>
                                        <button id="cancelBtn" class="btn btn-secondary btn-sm d-none" type="button">
                                            Cancel
                                        </button>
                                    </div>
                                </div>

                                <div class="card-body">
                                    <form id="editForm" method="POST"
                                        action="{{ route('student.update.form', $registration->RegistrationID) }}"
                                        enctype="multipart/form-data" class="row g-3">
                                        @csrf
                                        @method('PUT')

                                        @if ($errors->any())
                                            <div class="alert alert-danger">
                                                <ul class="mb-0">
                                                    @foreach ($errors->all() as $error)
                                                        <li>{{ $error }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif

                                        {{-- Student Information (visually similar to modal) --}}
                                        <h6 class="text-primary mb-3"><i class="fa-solid fa-user me-2"></i>Student
                                            Information</h6>

                                        <div class="row g-3">
                                            <div class="col-md-4">
                                                <label for="LRN_edit" class="form-label">LRN</label>
                                                <input id="LRN_edit" name="LRN" type="text" class="form-control"
                                                    value="{{ old('LRN', $registration->LRN) }}" maxlength="12"
                                                    pattern="^\d{12}$"
                                                    oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,12)"
                                                    required readonly>
                                            </div>

                                            <div class="col-md-4">
                                                <label for="DOB_edit" class="form-label">Date of Birth</label>
                                                <input id="DOB_edit" name="DOB" type="date" class="form-control"
                                                    value="{{ old('DOB', optional($registration)->DOB) }}" required
                                                    readonly>
                                            </div>

                                            <div class="col-md-4">
                                                <label for="Gender_edit" class="form-label">Gender</label>
                                                <select id="Gender_edit" name="Gender" class="form-select" required
                                                    disabled>
                                                    <option value="">Select...</option>
                                                    <option value="Male"
                                                        {{ old('Gender', $registration->Gender) === 'Male' ? 'selected' : '' }}>
                                                        Male</option>
                                                    <option value="Female"
                                                        {{ old('Gender', $registration->Gender) === 'Female' ? 'selected' : '' }}>
                                                        Female</option>
                                                    <option value="Other"
                                                        {{ old('Gender', $registration->Gender) === 'Other' ? 'selected' : '' }}>
                                                        Other</option>
                                                </select>
                                            </div>

                                            <div class="col-md-4">
                                                <label for="FirstName_edit" class="form-label">First Name</label>
                                                <input id="FirstName_edit" name="FirstName" type="text"
                                                    class="form-control capitalize-name"
                                                    value="{{ old('FirstName', $registration->FirstName) }}" required
                                                    readonly>
                                            </div>

                                            <div class="col-md-4">
                                                <label for="MiddleName_edit" class="form-label">Middle Name</label>
                                                <input id="MiddleName_edit" name="MiddleName" type="text"
                                                    class="form-control capitalize-name"
                                                    value="{{ old('MiddleName', $registration->MiddleName) }}"
                                                    readonly>
                                            </div>

                                            <div class="col-md-4">
                                                <label for="LastName_edit" class="form-label">Last Name</label>
                                                <input id="LastName_edit" name="LastName" type="text"
                                                    class="form-control capitalize-name"
                                                    value="{{ old('LastName', $registration->LastName) }}" required
                                                    readonly>
                                            </div>

                                            <div class="col-md-4">
                                                <label for="GradeLevel_edit" class="form-label">Grade Level</label>
                                                <input id="GradeLevel_edit" name="GradeLevel" type="text"
                                                    class="form-control"
                                                    value="{{ old('GradeLevel', $registration->GradeLevel) }}"
                                                    readonly>
                                            </div>

                                            <div class="col-md-4">
                                                <label for="semester_edit" class="form-label">Semester</label>
                                                <select id="semester_edit" name="semester" class="form-select"
                                                    required disabled>
                                                    <option value="">Select</option>
                                                    <option value="1st Semester"
                                                        {{ old('semester', $registration->semester) === '1st Semester' ? 'selected' : '' }}>
                                                        1st Semester</option>
                                                    <option value="2nd Semester"
                                                        {{ old('semester', $registration->semester) === '2nd Semester' ? 'selected' : '' }}>
                                                        2nd Semester</option>
                                                </select>
                                            </div>

                                            <div class="col-md-4">
                                                <label for="Strand_edit" class="form-label">Strand</label>
                                                <select id="Strand_edit" name="Strand" class="form-select" required
                                                    disabled>
                                                    <option value="">Select...</option>
                                                    @php $clustersForModal = ($strands ?? App\Models\Strand::all())->groupBy('cluster'); @endphp
                                                    @foreach ($clustersForModal as $clusterName => $clusterStrands)
                                                        <optgroup label="{{ $clusterName }}">
                                                            @foreach ($clusterStrands as $strand)
                                                                <option value="{{ $strand->StrandID }}"
                                                                    {{ (string) old('Strand', $registration->Strand) === (string) $strand->StrandID ? 'selected' : '' }}>
                                                                    {{ $strand->Strand_Name }}
                                                                </option>
                                                            @endforeach
                                                        </optgroup>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="col-md-4">
                                                <label for="ContactNo_edit" class="form-label">Contact No.</label>
                                                <input id="ContactNo_edit" name="ContactNo" type="text"
                                                    class="form-control"
                                                    value="{{ old('ContactNo', $registration->ContactNo ?? ($student->ContactNo ?? '')) }}"
                                                    placeholder="09XXXXXXXXX" required readonly>
                                            </div>

                                            <div class="col-md-4">
                                                <label for="Email_edit" class="form-label">Email</label>
                                                <input id="Email_edit" name="Email" type="email"
                                                    class="form-control"
                                                    value="{{ old('Email', $registration->Email ?? ($student->Email ?? '')) }}"
                                                    required readonly>
                                            </div>

                                            <div class="col-md-4 d-flex align-items-center">
                                                <div class="form-check mt-2">
                                                    <input id="is4Ps_edit" name="is_4ps" type="checkbox"
                                                        class="form-check-input"
                                                        {{ old('is_4ps', $registration->is_4ps) ? 'checked' : '' }}
                                                        disabled>
                                                    <label for="is4Ps_edit" class="form-check-label ms-2">Beneficiary
                                                        of 4Ps?</label>
                                                </div>
                                            </div>
                                        </div>

                                        <hr class="my-3">

                                        {{-- Parent / Guardian --}}
                                        <h6 class="text-primary mb-3"><i
                                                class="fa-solid fa-people-roof me-2"></i>Parent / Guardian Information
                                        </h6>

                                        @php
                                            $guardianRelations = [
                                                'Grandparent',
                                                'Aunt',
                                                'Uncle',
                                                'Sibling',
                                                'Relative',
                                                'Other',
                                            ];
                                        @endphp

                                        <div class="accordion" id="parentGuardianAccordion">
                                            <p class="text-muted small">
                                                <em>Please fill in the first name, last name and contact number of at
                                                    least one parent or your guardian</em>
                                            </p>

                                            <!-- Father Section -->
                                            <div class="accordion-item">
                                                <h2 class="accordion-header" id="headingFather">
                                                    <button class="accordion-button" type="button"
                                                        data-bs-toggle="collapse" data-bs-target="#collapseFather"
                                                        aria-expanded="true" aria-controls="collapseFather">
                                                        Father’s Information
                                                    </button>
                                                </h2>
                                                <div id="collapseFather" class="accordion-collapse collapse show"
                                                    aria-labelledby="headingFather"
                                                    data-bs-parent="#parentGuardianAccordion">
                                                    <div class="accordion-body row g-3">
                                                        <div class="col-md-3">
                                                            <label for="father_first_name_edit"
                                                                class="form-label">First Name</label>
                                                            <input id="father_first_name_edit"
                                                                name="father_first_name" type="text"
                                                                class="form-control capitalize-name"
                                                                value="{{ old('father_first_name', $registration->father_first_name) }}"
                                                                readonly>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label for="father_middle_name_edit"
                                                                class="form-label">Middle Name</label>
                                                            <input id="father_middle_name_edit"
                                                                name="father_middle_name" type="text"
                                                                class="form-control capitalize-name"
                                                                value="{{ old('father_middle_name', $registration->father_middle_name) }}"
                                                                readonly>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label for="father_last_name_edit" class="form-label">Last
                                                                Name</label>
                                                            <input id="father_last_name_edit" name="father_last_name"
                                                                type="text" class="form-control capitalize-name"
                                                                value="{{ old('father_last_name', $registration->father_last_name) }}"
                                                                readonly>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label for="FatherContactNo_edit"
                                                                class="form-label">Contact No.</label>
                                                            <input id="FatherContactNo_edit" name="FatherContactNo"
                                                                type="text" class="form-control"
                                                                value="{{ old('FatherContactNo', $registration->FatherContactNo) }}"
                                                                maxlength="11"
                                                                oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,11)"
                                                                readonly>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Mother Section -->
                                            <div class="accordion-item">
                                                <h2 class="accordion-header" id="headingMother">
                                                    <button class="accordion-button collapsed" type="button"
                                                        data-bs-toggle="collapse" data-bs-target="#collapseMother"
                                                        aria-expanded="false" aria-controls="collapseMother">
                                                        Mother’s Information
                                                    </button>
                                                </h2>
                                                <div id="collapseMother" class="accordion-collapse collapse"
                                                    aria-labelledby="headingMother"
                                                    data-bs-parent="#parentGuardianAccordion">
                                                    <div class="accordion-body row g-3">
                                                        <div class="col-md-3">
                                                            <label for="mother_first_name_edit"
                                                                class="form-label">First Name</label>
                                                            <input id="mother_first_name_edit"
                                                                name="mother_first_name" type="text"
                                                                class="form-control capitalize-name"
                                                                value="{{ old('mother_first_name', $registration->mother_first_name) }}"
                                                                readonly>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label for="mother_middle_name_edit"
                                                                class="form-label">Middle Name</label>
                                                            <input id="mother_middle_name_edit"
                                                                name="mother_middle_name" type="text"
                                                                class="form-control capitalize-name"
                                                                value="{{ old('mother_middle_name', $registration->mother_middle_name) }}"
                                                                readonly>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label for="mother_last_name_edit" class="form-label">Last
                                                                Name</label>
                                                            <input id="mother_last_name_edit" name="mother_last_name"
                                                                type="text" class="form-control capitalize-name"
                                                                value="{{ old('mother_last_name', $registration->mother_last_name) }}"
                                                                readonly>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <label for="MotherContactNo_edit"
                                                                class="form-label">Contact No.</label>
                                                            <input id="MotherContactNo_edit" name="MotherContactNo"
                                                                type="text" class="form-control"
                                                                value="{{ old('MotherContactNo', $registration->MotherContactNo) }}"
                                                                maxlength="11"
                                                                oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,11)"
                                                                readonly>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Guardian Section -->
                                            <div class="accordion-item">
                                                <h2 class="accordion-header" id="headingGuardian">
                                                    <button class="accordion-button collapsed" type="button"
                                                        data-bs-toggle="collapse" data-bs-target="#collapseGuardian"
                                                        aria-expanded="false" aria-controls="collapseGuardian">
                                                        Guardian’s Information
                                                    </button>
                                                </h2>
                                                <div id="collapseGuardian" class="accordion-collapse collapse"
                                                    aria-labelledby="headingGuardian"
                                                    data-bs-parent="#parentGuardianAccordion">
                                                    <div class="accordion-body row g-3">
                                                        <div class="col-md-4">
                                                            <label for="guardian_first_name_edit"
                                                                class="form-label">First Name</label>
                                                            <input id="guardian_first_name_edit"
                                                                name="guardian_first_name" type="text"
                                                                class="form-control capitalize-name"
                                                                value="{{ old('guardian_first_name', $registration->guardian_first_name) }}"
                                                                readonly>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <label for="guardian_middle_name_edit"
                                                                class="form-label">Middle Name</label>
                                                            <input id="guardian_middle_name_edit"
                                                                name="guardian_middle_name" type="text"
                                                                class="form-control capitalize-name"
                                                                value="{{ old('guardian_middle_name', $registration->guardian_middle_name) }}"
                                                                readonly>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <label for="guardian_last_name_edit"
                                                                class="form-label">Last Name</label>
                                                            <input id="guardian_last_name_edit"
                                                                name="guardian_last_name" type="text"
                                                                class="form-control capitalize-name"
                                                                value="{{ old('guardian_last_name', $registration->guardian_last_name) }}"
                                                                readonly>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <label for="GuardianContactNo_edit"
                                                                class="form-label">Contact No.</label>
                                                            <input id="GuardianContactNo_edit"
                                                                name="GuardianContactNo" type="text"
                                                                class="form-control"
                                                                value="{{ old('GuardianContactNo', $registration->GuardianContactNo) }}"
                                                                maxlength="11"
                                                                oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,11)"
                                                                readonly>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <label class="form-label">Relation</label>
                                                            <select name="guardian_relation" class="form-select"
                                                                disabled>
                                                                <option value="" disabled
                                                                    {{ old('guardian_relation') ? '' : 'selected' }}>
                                                                    Select relation</option>
                                                                @foreach ($guardianRelations as $relation)
                                                                    <option value="{{ $relation }}"
                                                                        {{ old('guardian_relation', $registration->guardian_relation) == $relation ? 'selected' : '' }}>
                                                                        {{ $relation }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <hr class="my-3">

                                        {{-- Location --}}
                                        <h6 class="text-primary mb-3"><i
                                                class="fa-solid fa-map-location-dot me-2"></i>Location</h6>
                                        <div class="row g-3">
                                            <div class="col-md-4">
                                                <label for="province_edit" class="form-label">Province</label>
                                                <select id="province_edit" name="province_code" class="form-select"
                                                    required
                                                    data-old="{{ old('province_code', $registration->province_code) }}"
                                                    disabled>
                                                    <option value="">Select Province</option>
                                                    @foreach ($provinces as $province)
                                                        <option value="{{ $province->province_code }}"
                                                            {{ (string) old('province_code', $registration->province_code) === $province->province_code ? 'selected' : '' }}>
                                                            {{ $province->province_name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="col-md-4">
                                                <label for="city_edit" class="form-label">City / Municipality</label>
                                                <select id="city_edit" name="city_code" class="form-select" required
                                                    data-old="{{ old('city_code', $registration->city_code) }}"
                                                    disabled>
                                                    <option value="">Select City</option>
                                                </select>
                                            </div>

                                            <div class="col-md-4">
                                                <label for="brgy_edit" class="form-label">Barangay</label>
                                                <select id="brgy_edit" name="brgy_code" class="form-select" required
                                                    data-old="{{ old('brgy_code', $registration->brgy_code) }}"
                                                    disabled>
                                                    <option value="">Select Barangay</option>
                                                </select>
                                            </div>

                                            <div class="col-md-4">
                                                <label for="house_num_edit" class="form-label">House Number</label>
                                                <input id="house_num_edit" name="house_num" type="text"
                                                    class="form-control"
                                                    value="{{ old('house_num', $registration->house_num) }}" readonly>
                                            </div>

                                            <div class="col-md-8">
                                                <label for="street_edit" class="form-label">Street</label>
                                                <input id="street_edit" name="street" type="text"
                                                    class="form-control"
                                                    value="{{ old('street', $registration->street) }}" readonly>
                                            </div>
                                        </div>

                                        <hr class="my-3">

                                        {{-- Returning learner --}}
                                        <h6 class="text-primary mb-3"><i
                                                class="fa-solid fa-arrow-rotate-left me-2"></i>Returning Learner Info
                                            (optional)</h6>
                                        <div class="row g-3">
                                            <div class="col-md-3">
                                                <label for="LastGradeLevel_edit" class="form-label">Last Grade
                                                    Level</label>
                                                <select id="LastGradeLevel_edit" name="LastGradeLevel"
                                                    class="form-select" disabled>
                                                    <option value="">Select</option>
                                                    <option value="Grade 10"
                                                        {{ old('LastGradeLevel', $registration->LastGradeLevel) === 'Grade 10' ? 'selected' : '' }}>
                                                        Grade 10</option>
                                                    <option value="Grade 11"
                                                        {{ old('LastGradeLevel', $registration->LastGradeLevel) === 'Grade 11' ? 'selected' : '' }}>
                                                        Grade 11</option>
                                                </select>
                                            </div>

                                            <div class="col-md-3">
                                                <label for="last_sy_attended_start_edit" class="form-label">School
                                                    Year Start</label>
                                                <input id="last_sy_attended_start_edit" name="last_sy_attended_start"
                                                    type="number" class="form-control"
                                                    value="{{ old('last_sy_attended_start', $registration->last_sy_attended_start) }}"
                                                    readonly>
                                            </div>

                                            <div class="col-md-3">
                                                <label for="last_sy_attended_end_edit" class="form-label">School Year
                                                    End</label>
                                                <input id="last_sy_attended_end_edit" name="last_sy_attended_end"
                                                    type="number" class="form-control"
                                                    value="{{ old('last_sy_attended_end', $registration->last_sy_attended_end) }}"
                                                    readonly>
                                            </div>

                                            <div class="col-md-3">
                                                <label for="last_school_attended_edit" class="form-label">Last School
                                                    (BEIS ID)</label>
                                                <input id="last_school_attended_edit" name="last_school_attended"
                                                    type="text" class="form-control"
                                                    value="{{ old('last_school_attended', $registration->last_school_attended) }}"
                                                    readonly>
                                                <small class="text-muted">If known. Use BEIS ID or leave blank.</small>
                                            </div>
                                        </div>

                                    </form>
                                </div>
                            </div>

                            {{-- Show message if registration is not present but still keep the form (defensive) --}}
                            @unless (!isset($registration))
                                {{-- nothing --}}
                            @endunless

                        </div>
                    </div>
                </div>
            </main>

            <a href="#" class="theme-toggle">
                <i class="fa-regular fa-moon"></i>
                <i class="fa-regular fa-sun"></i>
            </a>

            @include('layouts.footer')
        </div>
    </div>

    <div class="modal fade" id="enrollG12Modal" tabindex="-1" aria-labelledby="enrollG12ModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-sm">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title" id="enrollG12ModalLabel">
                        Enroll for Grade 12
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <form method="POST" action="{{ route('student.get-promoted', $registration->RegistrationID) }}">
                    @csrf
                    <div class="modal-body">
                        <p>Would you like to enroll for <strong>Grade 12</strong>?</p>

                        <div class="mb-3">
                            <label for="school_year_id" class="form-label fw-semibold">Select School Year</label>
                            <select id="school_year_id" name="school_year_id" class="form-select" required>
                                <option value="">-- Choose School Year --</option>
                                @foreach ($schoolYears as $sy)
                                    @if ($registration->school_year_id != $sy->id)
                                        <option value="{{ $sy->id }}">
                                            SY {{ $sy->start }} - {{ $sy->end }}
                                            {{ $sy->is_current ? '(Current)' : '' }}
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                        </div>

                        {{-- Pass student ID (hidden) --}}
                        <input type="hidden" name="student_id" value="{{ $registration->student_id }}">
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            Cancel
                        </button>
                        <button type="submit" class="btn btn-info text-white">
                            <i class="fa-solid fa-check me-1"></i>Confirm Enrollment
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/script.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const editBtn = document.getElementById('editBtn');
            const saveBtn = document.getElementById('saveBtn');
            const cancelBtn = document.getElementById('cancelBtn');
            const form = document.getElementById('editForm');

            const province = document.getElementById('province_edit');
            const city = document.getElementById('city_edit');
            const brgy = document.getElementById('brgy_edit');

            // Save original form state to allow reset on cancel
            const originalFormHTML = form.innerHTML;

            let isEditing = false;

            function setReadOnly(state) {
                form.querySelectorAll('input, textarea').forEach(el => {
                    // keep LRN and Email readonly even while editing as before
                    if (el.id === 'LRN_edit' || el.id === 'Email_edit') {
                        el.readOnly = true;
                        el.classList.add('readonly-field');
                    } else {
                        el.readOnly = state;
                        if (state) {
                            el.classList.add('readonly-field');
                        } else {
                            el.classList.remove('readonly-field');
                        }
                    }
                });

                // selects and checkboxes
                form.querySelectorAll('select, .form-check-input').forEach(el => {
                    el.disabled = state;
                    if (state) {
                        el.classList.add('readonly-field');
                    } else {
                        el.classList.remove('readonly-field');
                    }
                });
            }

            // initialize readonly state
            setReadOnly(true);

            // Fetch helpers
            async function fetchJson(url) {
                const res = await fetch(url, {
                    headers: {
                        'Accept': 'application/json'
                    }
                });
                if (!res.ok) throw new Error('Network error');
                return await res.json();
            }

            function resetSelect(selectEl, placeholder = 'Select', disabled = true) {
                selectEl.innerHTML = `<option value="">${placeholder}</option>`;
                selectEl.disabled = disabled;
            }

            function populateSelect(selectEl, items, valueKey, labelKey, oldValue, keepDisabled = true) {
                resetSelect(selectEl, `Select ${labelKey}`, keepDisabled);
                if (!Array.isArray(items) || !items.length) return;
                const oldStr = oldValue ? String(oldValue) : '';
                items.forEach(item => {
                    const opt = document.createElement('option');
                    opt.value = String(item[valueKey]);
                    opt.textContent = item[labelKey];
                    if (oldStr && oldStr === String(item[valueKey])) opt.selected = true;
                    selectEl.appendChild(opt);
                });
            }

            async function loadCities(provinceCode, oldCity, oldBrgy, enable = false) {
                resetSelect(city, 'Loading...', true);
                resetSelect(brgy, 'Select Barangay', true);
                if (!provinceCode) return;
                try {
                    const data = await fetchJson(`/cities/${provinceCode}`);
                    populateSelect(city, data, 'city_code', 'city_name', oldCity, !enable);
                    if (oldCity) {
                        await loadBarangays(oldCity, oldBrgy, enable);
                    }
                } catch (err) {
                    console.error(err);
                    resetSelect(city, 'Failed to load cities');
                }
            }

            async function loadBarangays(cityCode, oldBrgy, enable = false) {
                resetSelect(brgy, 'Loading...', true);
                if (!cityCode) return;
                try {
                    const data = await fetchJson(`/barangays/${cityCode}`);
                    populateSelect(brgy, data, 'brgy_code', 'brgy_name', oldBrgy, !enable);
                } catch (err) {
                    console.error(err);
                    resetSelect(brgy, 'Failed to load barangays');
                }
            }

            // Preload dependent selects for display (they remain disabled until edit)
            (function preloadLocation() {
                const oldProvince = province.dataset.old || province.value || '';
                const oldCity = city.dataset.old || '{{ old('city_code', $registration->city_code ?? '') }}';
                const oldBrgy = brgy.dataset.old || '{{ old('brgy_code', $registration->brgy_code ?? '') }}';
                if (oldProvince) {
                    loadCities(oldProvince, oldCity, oldBrgy, false);
                } else {
                    resetSelect(city, 'Select City');
                    resetSelect(brgy, 'Select Barangay');
                }
            })();

            // Handle change while editing
            province.addEventListener('change', function() {
                const provinceCode = province.value;
                loadCities(provinceCode, null, null, isEditing);
            });

            city.addEventListener('change', function() {
                const cityCode = city.value;
                loadBarangays(cityCode, null, isEditing);
            });

            editBtn.addEventListener('click', function() {
                isEditing = true;
                setReadOnly(false);
                // Keep LRN and Email readonly as originally expected
                document.getElementById('LRN_edit').readOnly = true;
                document.getElementById('Email_edit').readOnly = true;

                // enable selects based on loaded options
                province.disabled = false;
                // If city/brgy not loaded yet, load them and enable
                const oldCity = city.dataset.old ||
                    '{{ old('city_code', $registration->city_code ?? '') }}';
                const oldBrgy = brgy.dataset.old ||
                    '{{ old('brgy_code', $registration->brgy_code ?? '') }}';
                const provVal = province.value || province.dataset.old || '';
                if (provVal) {
                    loadCities(provVal, oldCity, oldBrgy, true);
                } else {
                    city.disabled = false;
                    brgy.disabled = false;
                }

                editBtn.classList.add('d-none');
                saveBtn.classList.remove('d-none');
                cancelBtn.classList.remove('d-none');
            });

            cancelBtn.addEventListener('click', function() {
                // reset form by reloading page to keep server-side state and validation messages simple
                window.location.reload();
            });

            // When form submitted, it will use the existing action/method (PUT)
            // No extra JS needed for save; Save is a submit button within the form
        });
    </script>

</body>

</html>
