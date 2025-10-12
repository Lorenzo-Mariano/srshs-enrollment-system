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
</head>

<body>
    <div class="wrapper">
        @include('layouts.sidebar')
        <div class="main">
            @include('layouts.navbar')

            <main class="content px-3 py-2">
                <div class="container-fluid content-wrapper">
                    <div class="mb-3">
                        <h4>Enrollment Status</h4>
                    </div>

                    {{-- Flash messages --}}
                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if (session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <div class="row flex-grow-container">
                        <div class="col-12 d-flex flex-column h-100">

                            @if (!empty($registration))
                                {{-- Pending --}}
                                @if ($registration->current_status === 'Pending')
                                    <div class="card border-0 shadow-sm flex-grow-1">
                                        <div class="card-body text-center p-5">
                                            <i class="fa-solid fa-clock-rotate-left text-warning mb-3"
                                                style="font-size: 4rem;"></i>
                                            <h3 class="mb-3">Application Pending</h3>
                                            <p class="lead mb-4">Your enrollment application is currently under review.
                                            </p>
                                            <div class="d-flex justify-content-center align-items-center mb-4">
                                                <span class="badge bg-warning p-2 me-3">
                                                    <i class="fa-solid fa-clock"></i> Pending Approval
                                                </span>
                                                <p class="mb-0">
                                                    Submitted on
                                                    {{ $registration->application_date ? date('F j, Y', strtotime($registration->application_date)) : 'N/A' }}
                                                </p>
                                            </div>
                                            <div class="alert alert-info">
                                                <i class="fa-solid fa-info-circle me-2"></i>
                                                You will be notified via email once status changes.
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Approved --}}
                                @elseif($registration->current_status === 'Approved')
                                    <div class="card border shadow-sm">
                                        <div
                                            class="card-header bg-transparent d-flex justify-content-between align-items-center">
                                            <h5 class="card-title mb-0">Student Information</h5>
                                            <div>
                                                {{-- Status badge --}}
                                                @php
                                                    $statusColor =
                                                        [
                                                            'Approved' => 'success',
                                                            'Pending' => 'warning text-dark',
                                                            'Rejected' => 'danger',
                                                        ][$registration->current_status] ?? 'secondary';
                                                @endphp

                                                <span class="badge bg-{{ $statusColor }} p-2 me-2"
                                                    style="font-size: 13px;">
                                                    <i class="fa-solid fa-check"></i>
                                                    {{ $registration->current_status }} -
                                                    {{ date('Y') }}-{{ date('Y') + 1 }}
                                                </span>

                                                {{-- 4Ps Badge --}}
                                                @if ($registration->is_4ps)
                                                    <span class="badge bg-warning text-dark p-2 me-2"
                                                        style="font-size: 13px;">
                                                        4Ps Beneficiary
                                                    </span>
                                                @endif

                                                {{-- Edit Info Button --}}
                                                <button class="btn btn-primary btn-sm" data-bs-toggle="modal"
                                                    data-bs-target="#editInfoModal">
                                                    <i class="fa-solid fa-pen-to-square me-1"></i>Edit Info
                                                </button>
                                            </div>
                                        </div>

                                        <div class="card-body">
                                            <div class="row g-4">
                                                {{-- Personal Info --}}
                                                <div class="col-md-6">
                                                    <div class="card h-100 border">
                                                        <div class="card-body">
                                                            <h6 class="card-title text-primary mb-3">
                                                                <i class="fa-solid fa-user me-2"></i>Personal
                                                                Information
                                                            </h6>
                                                            <ul class="list-group list-group-flush bg-transparent">
                                                                <li class="list-group-item bg-transparent">
                                                                    <strong>LRN:</strong> {{ $registration->LRN }}
                                                                </li>
                                                                <li class="list-group-item bg-transparent">
                                                                    <strong>Name:</strong>
                                                                    {{ $registration->FirstName }}
                                                                    {{ $registration->MiddleName }}
                                                                    {{ $registration->LastName }}
                                                                </li>
                                                                <li class="list-group-item bg-transparent"><strong>Date
                                                                        of Birth:</strong> {{ $registration->DOB }}
                                                                </li>
                                                                <li class="list-group-item bg-transparent">
                                                                    <strong>Gender:</strong>
                                                                    {{ $registration->Gender }}
                                                                </li>
                                                                <li class="list-group-item bg-transparent">
                                                                    <strong>Contact:</strong>
                                                                    {{ $registration->ContactNo }}
                                                                </li>
                                                                <li class="list-group-item bg-transparent">
                                                                    <strong>Email:</strong> {{ $registration->Email }}
                                                                </li>
                                                                <li class="list-group-item bg-transparent">
                                                                    <strong>Address:</strong>
                                                                    {{ $registration->fullAddress() }}
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>

                                                {{-- Academic Info --}}
                                                <div class="col-md-6">
                                                    <div class="card h-100 border">
                                                        <div class="card-body">
                                                            <h6 class="card-title text-primary mb-3">
                                                                <i class="fa-solid fa-graduation-cap me-2"></i>Academic
                                                                Information
                                                            </h6>
                                                            <ul class="list-group list-group-flush bg-transparent">
                                                                <li class="list-group-item bg-transparent"><strong>Grade
                                                                        Level:</strong> {{ $registration->GradeLevel }}
                                                                </li>
                                                                <li class="list-group-item bg-transparent">
                                                                    <strong>Semester:</strong>
                                                                    {{ $registration->semester }}
                                                                </li>
                                                                <li class="list-group-item bg-transparent">
                                                                    <strong>Strand:</strong>
                                                                    {{ $registration->chosen_strand->Strand_Name ?? 'N/A' }}
                                                                </li>
                                                                <li class="list-group-item bg-transparent"><strong>Last
                                                                        Grade Level:</strong>
                                                                    {{ $registration->LastGradeLevel ?? 'N/A' }}</li>
                                                                <li class="list-group-item bg-transparent">
                                                                    <strong>Last School Year Attended:</strong>
                                                                    @if ($registration->last_sy_attended_start && $registration->last_sy_attended_end)
                                                                        {{ $registration->last_sy_attended_start }} -
                                                                        {{ $registration->last_sy_attended_end }}
                                                                    @else
                                                                        N/A
                                                                    @endif
                                                                </li>
                                                                <li class="list-group-item bg-transparent">
                                                                    <strong>Last School Attended:</strong>
                                                                    {{ $registration->last_school->school_name ?? 'N/A' }}
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>

                                                {{-- Parent / Guardian Info --}}
                                                <div class="col-md-12">
                                                    <div class="card border">
                                                        <div class="card-body">
                                                            <h6 class="card-title text-primary mb-3">
                                                                <i
                                                                    class="fa-solid fa-people-roof me-2"></i>Parent/Guardian
                                                                Information
                                                            </h6>
                                                            <div class="row">
                                                                <div class="col-md-4">
                                                                    <ul
                                                                        class="list-group list-group-flush bg-transparent">
                                                                        <li class="list-group-item bg-transparent">
                                                                            <strong>Father's Name:</strong>
                                                                            {{ $registration->fatherFullName() ?: 'N/A' }}
                                                                        </li>
                                                                        <li class="list-group-item bg-transparent">
                                                                            <strong>Contact:</strong>
                                                                            {{ $registration->FatherContactNo ?? 'N/A' }}
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <ul
                                                                        class="list-group list-group-flush bg-transparent">
                                                                        <li class="list-group-item bg-transparent">
                                                                            <strong>Mother's Name:</strong>
                                                                            {{ $registration->motherFullName() ?: 'N/A' }}
                                                                        </li>
                                                                        <li class="list-group-item bg-transparent">
                                                                            <strong>Contact:</strong>
                                                                            {{ $registration->MotherContactNo ?? 'N/A' }}
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <ul
                                                                        class="list-group list-group-flush bg-transparent">
                                                                        <li class="list-group-item bg-transparent">
                                                                            <strong>Guardian's Name:</strong>
                                                                            {{ $registration->guardianFullName() ?: 'N/A' }}
                                                                        </li>
                                                                        <li class="list-group-item bg-transparent">
                                                                            <strong>Contact:</strong>
                                                                            {{ $registration->GuardianContactNo ?? 'N/A' }}
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Combined Edit Info Modal (replaces the previous one) -->
                                    <div class="modal fade" id="editInfoModal" tabindex="-1"
                                        aria-labelledby="editInfoModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content p-2">
                                                <form method="POST"
                                                    action="{{ route('student.update.form', $registration->RegistrationID) }}"
                                                    enctype="multipart/form-data" class="row g-3">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="editInfoModalLabel">
                                                            <i class="fa-solid fa-pen-to-square me-2"></i>Edit Student
                                                            Information
                                                        </h5>
                                                        <button type="button" class="btn-close"
                                                            data-bs-dismiss="modal"></button>
                                                    </div>

                                                    <div class="modal-body">
                                                        <!-- Student Info -->
                                                        <h6 class="text-primary mb-3"><i
                                                                class="fa-solid fa-user me-2"></i>Student Information
                                                        </h6>

                                                        <div class="row g-3">
                                                            <div class="col-md-4">
                                                                <label for="LRN_edit" class="form-label">LRN</label>
                                                                <input id="LRN_edit" name="LRN" type="text"
                                                                    class="form-control"
                                                                    value="{{ old('LRN', $registration->LRN) }}"
                                                                    maxlength="12" pattern="^\d{12}$"
                                                                    oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,12)"
                                                                    required readonly>
                                                                @error('LRN')
                                                                    <div class="text-danger small">{{ $message }}
                                                                    </div>
                                                                @enderror
                                                            </div>

                                                            <div class="col-md-4">
                                                                <label for="DOB_edit" class="form-label">Date of
                                                                    Birth</label>
                                                                <input id="DOB_edit" name="DOB" type="date"
                                                                    class="form-control"
                                                                    value="{{ old('DOB', optional($registration)->DOB) }}"
                                                                    required>
                                                                @error('DOB')
                                                                    <div class="text-danger small">{{ $message }}
                                                                    </div>
                                                                @enderror
                                                            </div>

                                                            <div class="col-md-4">
                                                                <label for="Gender_edit"
                                                                    class="form-label">Gender</label>
                                                                <select id="Gender_edit" name="Gender"
                                                                    class="form-select" required>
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
                                                                @error('Gender')
                                                                    <div class="text-danger small">{{ $message }}
                                                                    </div>
                                                                @enderror
                                                            </div>

                                                            <div class="col-md-4">
                                                                <label for="FirstName_edit" class="form-label">First
                                                                    Name</label>
                                                                <input id="FirstName_edit" name="FirstName"
                                                                    type="text"
                                                                    class="form-control capitalize-name"
                                                                    value="{{ old('FirstName', $registration->FirstName) }}"
                                                                    required>
                                                                @error('FirstName')
                                                                    <div class="text-danger small">{{ $message }}
                                                                    </div>
                                                                @enderror
                                                            </div>

                                                            <div class="col-md-4">
                                                                <label for="MiddleName_edit" class="form-label">Middle
                                                                    Name</label>
                                                                <input id="MiddleName_edit" name="MiddleName"
                                                                    type="text"
                                                                    class="form-control capitalize-name"
                                                                    value="{{ old('MiddleName', $registration->MiddleName) }}">
                                                                @error('MiddleName')
                                                                    <div class="text-danger small">{{ $message }}
                                                                    </div>
                                                                @enderror
                                                            </div>

                                                            <div class="col-md-4">
                                                                <label for="LastName_edit" class="form-label">Last
                                                                    Name</label>
                                                                <input id="LastName_edit" name="LastName"
                                                                    type="text"
                                                                    class="form-control capitalize-name"
                                                                    value="{{ old('LastName', $registration->LastName) }}"
                                                                    required>
                                                                @error('LastName')
                                                                    <div class="text-danger small">{{ $message }}
                                                                    </div>
                                                                @enderror
                                                            </div>

                                                            <div class="col-md-4">
                                                                <label for="GradeLevel_edit" class="form-label">Grade
                                                                    Level</label>
                                                                <input id="GradeLevel_edit" name="GradeLevel"
                                                                    type="text" class="form-control"
                                                                    value="{{ old('GradeLevel', $registration->GradeLevel) }}"
                                                                    readonly>
                                                            </div>

                                                            <div class="col-md-4">
                                                                <label for="semester_edit"
                                                                    class="form-label">Semester</label>
                                                                <select id="semester_edit" name="semester"
                                                                    class="form-select" required>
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
                                                                <label for="Strand_edit"
                                                                    class="form-label">Strand</label>
                                                                <select id="Strand_edit" name="Strand"
                                                                    class="form-select" required>
                                                                    <option value="">Select...</option>
                                                                    @php $clustersForModal = ($strands ?? App\Models\Strand::all())->groupBy('cluster'); @endphp
                                                                    @foreach ($clustersForModal as $clusterName => $clusterStrands)
                                                                        <optgroup label="{{ $clusterName }}">
                                                                            @foreach ($clusterStrands as $strand)
                                                                                <option
                                                                                    value="{{ $strand->StrandID }}"
                                                                                    {{ (string) old('Strand', $registration->Strand) === (string) $strand->StrandID ? 'selected' : '' }}>
                                                                                    {{ $strand->Strand_Name }}
                                                                                </option>
                                                                            @endforeach
                                                                        </optgroup>
                                                                    @endforeach
                                                                </select>
                                                                @error('Strand')
                                                                    <div class="text-danger small">{{ $message }}
                                                                    </div>
                                                                @enderror
                                                            </div>

                                                            <div class="col-md-4">
                                                                <label for="ContactNo_edit" class="form-label">Contact
                                                                    No.</label>
                                                                <input id="ContactNo_edit" name="ContactNo"
                                                                    type="text" class="form-control"
                                                                    value="{{ old('ContactNo', $registration->ContactNo ?? ($student->ContactNo ?? '')) }}"
                                                                    placeholder="09XXXXXXXXX" required>
                                                                @error('ContactNo')
                                                                    <div class="text-danger small">{{ $message }}
                                                                    </div>
                                                                @enderror
                                                            </div>

                                                            <div class="col-md-4">
                                                                <label for="Email_edit"
                                                                    class="form-label">Email</label>
                                                                <input id="Email_edit" name="Email" type="email"
                                                                    class="form-control"
                                                                    value="{{ old('Email', $registration->Email ?? ($student->Email ?? '')) }}"
                                                                    required readonly>
                                                                @error('Email')
                                                                    <div class="text-danger small">{{ $message }}
                                                                    </div>
                                                                @enderror
                                                            </div>

                                                            <div class="col-md-4 d-flex align-items-center">
                                                                <div class="form-check mt-2">
                                                                    <input id="is4Ps_edit" name="is_4ps"
                                                                        type="checkbox" class="form-check-input"
                                                                        {{ old('is_4ps', $registration->is_4ps) ? 'checked' : '' }}>
                                                                    <label for="is4Ps_edit"
                                                                        class="form-check-label ms-2">Beneficiary of
                                                                        4Ps?</label>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <hr class="my-3">

                                                        <!-- Parent / Guardian -->
                                                        <h6 class="text-primary mb-3"><i
                                                                class="fa-solid fa-people-roof me-2"></i>Parent /
                                                            Guardian Information</h6>

                                                        <div class="row g-3">
                                                            {{-- Father --}}
                                                            <div class="col-md-3">
                                                                <label for="father_first_name_edit"
                                                                    class="form-label">Father First Name</label>
                                                                <input id="father_first_name_edit"
                                                                    name="father_first_name" type="text"
                                                                    class="form-control capitalize-name"
                                                                    value="{{ old('father_first_name', $registration->father_first_name) }}">
                                                            </div>
                                                            <div class="col-md-3">
                                                                <label for="father_middle_name_edit"
                                                                    class="form-label">Father Middle Name</label>
                                                                <input id="father_middle_name_edit"
                                                                    name="father_middle_name" type="text"
                                                                    class="form-control capitalize-name"
                                                                    value="{{ old('father_middle_name', $registration->father_middle_name) }}">
                                                            </div>
                                                            <div class="col-md-3">
                                                                <label for="father_last_name_edit"
                                                                    class="form-label">Father Last Name</label>
                                                                <input id="father_last_name_edit"
                                                                    name="father_last_name" type="text"
                                                                    class="form-control capitalize-name"
                                                                    value="{{ old('father_last_name', $registration->father_last_name) }}">
                                                            </div>
                                                            <div class="col-md-3">
                                                                <label for="FatherContactNo_edit"
                                                                    class="form-label">Father Contact No.</label>
                                                                <input id="FatherContactNo_edit"
                                                                    name="FatherContactNo" type="text"
                                                                    class="form-control"
                                                                    value="{{ old('FatherContactNo', $registration->FatherContactNo) }}"
                                                                    maxlength="11"
                                                                    oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,11)">
                                                            </div>

                                                            {{-- Mother --}}
                                                            <div class="col-md-3">
                                                                <label for="mother_first_name_edit"
                                                                    class="form-label">Mother First Name</label>
                                                                <input id="mother_first_name_edit"
                                                                    name="mother_first_name" type="text"
                                                                    class="form-control capitalize-name"
                                                                    value="{{ old('mother_first_name', $registration->mother_first_name) }}">
                                                            </div>
                                                            <div class="col-md-3">
                                                                <label for="mother_middle_name_edit"
                                                                    class="form-label">Mother Middle Name</label>
                                                                <input id="mother_middle_name_edit"
                                                                    name="mother_middle_name" type="text"
                                                                    class="form-control capitalize-name"
                                                                    value="{{ old('mother_middle_name', $registration->mother_middle_name) }}">
                                                            </div>
                                                            <div class="col-md-3">
                                                                <label for="mother_last_name_edit"
                                                                    class="form-label">Mother Last Name</label>
                                                                <input id="mother_last_name_edit"
                                                                    name="mother_last_name" type="text"
                                                                    class="form-control capitalize-name"
                                                                    value="{{ old('mother_last_name', $registration->mother_last_name) }}">
                                                            </div>
                                                            <div class="col-md-3">
                                                                <label for="MotherContactNo_edit"
                                                                    class="form-label">Mother Contact No.</label>
                                                                <input id="MotherContactNo_edit"
                                                                    name="MotherContactNo" type="text"
                                                                    class="form-control"
                                                                    value="{{ old('MotherContactNo', $registration->MotherContactNo) }}"
                                                                    maxlength="11"
                                                                    oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,11)">
                                                            </div>

                                                            {{-- Guardian --}}
                                                            <div class="col-md-3">
                                                                <label for="guardian_first_name_edit"
                                                                    class="form-label">Guardian First Name</label>
                                                                <input id="guardian_first_name_edit"
                                                                    name="guardian_first_name" type="text"
                                                                    class="form-control capitalize-name"
                                                                    value="{{ old('guardian_first_name', $registration->guardian_first_name) }}">
                                                            </div>
                                                            <div class="col-md-3">
                                                                <label for="guardian_middle_name_edit"
                                                                    class="form-label">Guardian Middle Name</label>
                                                                <input id="guardian_middle_name_edit"
                                                                    name="guardian_middle_name" type="text"
                                                                    class="form-control capitalize-name"
                                                                    value="{{ old('guardian_middle_name', $registration->guardian_middle_name) }}">
                                                            </div>
                                                            <div class="col-md-3">
                                                                <label for="guardian_last_name_edit"
                                                                    class="form-label">Guardian Last Name</label>
                                                                <input id="guardian_last_name_edit"
                                                                    name="guardian_last_name" type="text"
                                                                    class="form-control capitalize-name"
                                                                    value="{{ old('guardian_last_name', $registration->guardian_last_name) }}">
                                                            </div>
                                                            <div class="col-md-3">
                                                                <label for="GuardianContactNo_edit"
                                                                    class="form-label">Guardian Contact No.</label>
                                                                <input id="GuardianContactNo_edit"
                                                                    name="GuardianContactNo" type="text"
                                                                    class="form-control"
                                                                    value="{{ old('GuardianContactNo', $registration->GuardianContactNo) }}"
                                                                    maxlength="11"
                                                                    oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,11)">
                                                            </div>
                                                        </div>

                                                        <hr class="my-3">

                                                        <!-- Location -->
                                                        <h6 class="text-primary mb-3"><i
                                                                class="fa-solid fa-map-location-dot me-2"></i>Location
                                                        </h6>

                                                        <div class="row g-3">
                                                            <div class="col-md-4">
                                                                <label for="province_edit"
                                                                    class="form-label">Province</label>
                                                                <select id="province_edit" name="province_code"
                                                                    class="form-select" required
                                                                    data-old="{{ old('province_code', $registration->province_code) }}">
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
                                                                <label for="city_edit" class="form-label">City /
                                                                    Municipality</label>
                                                                <select id="city_edit" name="city_code"
                                                                    class="form-select" required
                                                                    data-old="{{ old('city_code', $registration->city_code) }}"
                                                                    disabled>
                                                                    <option value="">Select City</option>
                                                                </select>
                                                            </div>

                                                            <div class="col-md-4">
                                                                <label for="brgy_edit"
                                                                    class="form-label">Barangay</label>
                                                                <select id="brgy_edit" name="brgy_code"
                                                                    class="form-select" required
                                                                    data-old="{{ old('brgy_code', $registration->brgy_code) }}"
                                                                    disabled>
                                                                    <option value="">Select Barangay</option>
                                                                </select>
                                                            </div>

                                                            <div class="col-md-4">
                                                                <label for="house_num_edit" class="form-label">House
                                                                    Number</label>
                                                                <input id="house_num_edit" name="house_num"
                                                                    type="text" class="form-control"
                                                                    value="{{ old('house_num', $registration->house_num) }}">
                                                            </div>

                                                            <div class="col-md-8">
                                                                <label for="street_edit"
                                                                    class="form-label">Street</label>
                                                                <input id="street_edit" name="street" type="text"
                                                                    class="form-control"
                                                                    value="{{ old('street', $registration->street) }}">
                                                            </div>
                                                        </div>

                                                        <hr class="my-3">

                                                        <!-- Returning learner block (optional) -->
                                                        <h6 class="text-primary mb-3"><i
                                                                class="fa-solid fa-arrow-rotate-left me-2"></i>Returning
                                                            Learner (optional)</h6>
                                                        <div class="row g-3">
                                                            <div class="col-md-3">
                                                                <label for="LastGradeLevel_edit"
                                                                    class="form-label">Last Grade Level</label>
                                                                <select id="LastGradeLevel_edit" name="LastGradeLevel"
                                                                    class="form-select">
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
                                                                <label for="last_sy_attended_start_edit"
                                                                    class="form-label">School Year Start</label>
                                                                <input id="last_sy_attended_start_edit"
                                                                    name="last_sy_attended_start" type="number"
                                                                    class="form-control"
                                                                    value="{{ old('last_sy_attended_start', $registration->last_sy_attended_start) }}">
                                                            </div>

                                                            <div class="col-md-3">
                                                                <label for="last_sy_attended_end_edit"
                                                                    class="form-label">School Year End</label>
                                                                <input id="last_sy_attended_end_edit"
                                                                    name="last_sy_attended_end" type="number"
                                                                    class="form-control"
                                                                    value="{{ old('last_sy_attended_end', $registration->last_sy_attended_end) }}">
                                                            </div>

                                                            <div class="col-md-3">
                                                                <label for="last_school_attended_edit"
                                                                    class="form-label">Last School (BEIS ID)</label>
                                                                <input id="last_school_attended_edit"
                                                                    name="last_school_attended" type="text"
                                                                    class="form-control"
                                                                    value="{{ old('last_school_attended', $registration->last_school_attended) }}">
                                                                <small class="text-muted">If known. Use BEIS ID or
                                                                    leave blank.</small>
                                                            </div>
                                                        </div>

                                                    </div> <!-- modal-body -->

                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary"
                                                            data-bs-dismiss="modal">Cancel</button>
                                                        <button type="submit" class="btn btn-primary"><i
                                                                class="fa-solid fa-save me-1"></i>Save Changes</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Rejected --}}
                                @elseif($registration->current_status === 'Rejected')
                                    <div class="alert alert-danger text-center">
                                        <i class="fa-solid fa-circle-xmark me-2"></i>
                                        Your enrollment was rejected. Please contact the registrar.
                                    </div>
                                @endif
                            @else
                                <div class="alert alert-info text-center">
                                    <i class="fa-solid fa-info-circle me-2"></i>
                                    No enrollment application found yet.
                                </div>
                            @endif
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/script.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const modalEl = document.getElementById('editInfoModal');
            const province = document.getElementById('province_edit');
            const city = document.getElementById('city_edit');
            const brgy = document.getElementById('brgy_edit');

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

            function populateSelect(selectEl, items, valueKey, labelKey, oldValue) {
                resetSelect(selectEl, `Select ${labelKey}`, false);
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

            async function loadCities(provinceCode, oldCity, oldBrgy) {
                resetSelect(city, 'Loading...', true);
                resetSelect(brgy, 'Select Barangay', true);
                if (!provinceCode) return;

                try {
                    const data = await fetchJson(`/cities/${provinceCode}`);
                    populateSelect(city, data, 'city_code', 'city_name', oldCity);

                    // If old city is set, also load barangays for it
                    if (oldCity) {
                        await loadBarangays(oldCity, oldBrgy);
                    }
                } catch (err) {
                    console.error(err);
                    resetSelect(city, 'Failed to load cities');
                }
            }

            async function loadBarangays(cityCode, oldBrgy) {
                resetSelect(brgy, 'Loading...', true);
                if (!cityCode) return;

                try {
                    const data = await fetchJson(`/barangays/${cityCode}`);
                    populateSelect(brgy, data, 'brgy_code', 'brgy_name', oldBrgy);
                } catch (err) {
                    console.error(err);
                    resetSelect(brgy, 'Failed to load barangays');
                }
            }

            // Use 'shown.bs.modal' so content is ready before populating
            modalEl.addEventListener('shown.bs.modal', function() {
                const oldProvince = province.dataset.old || province.value || '';
                const oldCity = city.dataset.old ||
                    '{{ old('city_code', $registration->city_code ?? '') }}';
                const oldBrgy = brgy.dataset.old ||
                    '{{ old('brgy_code', $registration->brgy_code ?? '') }}';

                if (oldProvince) {
                    // Province select is already set by Blade, just load dependent data
                    loadCities(oldProvince, oldCity, oldBrgy);
                } else {
                    resetSelect(city, 'Select City');
                    resetSelect(brgy, 'Select Barangay');
                }
            });

            city.addEventListener('change', function() {
                const cityCode = city.value;
                const oldBrgy = brgy.dataset.old ||
                    '{{ old('brgy_code', $registration->brgy_code ?? '') }}';
                loadBarangays(cityCode, oldBrgy);
            });
        });
    </script>

</body>

</html>
