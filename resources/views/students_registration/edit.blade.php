<!DOCTYPE html>
<html lang="en" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Registration</title>

    <meta name="old-city" content="{{ $registration->city_code }}">
    <meta name="old-brgy" content="{{ $registration->brgy_code }}">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha2/dist/css/bootstrap.min.css">
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>

    <!-- FontAwesome -->
    <script src="https://kit.fontawesome.com/ae360af17e.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="icon" type="image/png" href="{{ asset('images/Um logo.png') }}">
    <link rel="stylesheet" href="{{ asset('css/enrollment-form.css') }}">
    <script src="{{ asset('js/cascadingAddress.js') }}" defer></script>
</head>

<body>
    <div class="wrapper">
        @include('layouts.sidebar')

        <div class="main">
            @include('layouts.navbar')

            <main class="content px-3 py-2">
                <div class="container-fluid">
                    <div class="mb-3">
                        <h4 class="mb-3 fw-bold">Edit Student Enrollment</h4>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="card border-0 form-card">
                        <div class="card-header">
                            <h5 class="card-title">Update Student Information</h5>
                        </div>
                        <div class="card-body">
                            <form method="POST"
                                action="{{ route('students_registration.update', $registration->RegistrationID) }}"
                                enctype="multipart/form-data" class="row g-3">
                                @csrf
                                @method('PUT')

                                <!-- ======================= -->
                                <!-- Student Information -->
                                <!-- ======================= -->
                                <h6 class="fw-bold mb-3">Student Information</h6>

                                <div class="col-md-4">
                                    <label>LRN</label>
                                    <input type="text" name="LRN" value="{{ $registration->LRN }}"
                                        class="form-control" placeholder="123456789012" maxlength="12" required
                                        pattern="^\d{12}$"
                                        oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,12)">
                                </div>

                                <div class="col-md-4">
                                    <label>Date of Birth</label>
                                    <input type="date" name="DOB" value="{{ $registration->DOB }}"
                                        class="form-control" required>
                                </div>

                                <div class="col-md-4">
                                    <label>Gender</label>
                                    <select name="Gender" class="form-select" required>
                                        <option value="">Select...</option>
                                        <option value="Male" {{ $registration->Gender == 'Male' ? 'selected' : '' }}>
                                            Male</option>
                                        <option value="Female"
                                            {{ $registration->Gender == 'Female' ? 'selected' : '' }}>Female</option>
                                        <option value="Other"
                                            {{ $registration->Gender == 'Other' ? 'selected' : '' }}>
                                            Other</option>
                                    </select>
                                </div>

                                <div class="col-md-4">
                                    <label>First Name</label>
                                    <input type="text" name="FirstName" value="{{ $registration->FirstName }}"
                                        class="form-control capitalize-name" required>
                                </div>

                                <div class="col-md-4">
                                    <label>Middle Name</label>
                                    <input type="text" name="MiddleName" value="{{ $registration->MiddleName }}"
                                        class="form-control capitalize-name">
                                </div>

                                <div class="col-md-4">
                                    <label>Last Name</label>
                                    <input type="text" name="LastName" value="{{ $registration->LastName }}"
                                        class="form-control capitalize-name" required>
                                </div>

                                <div class="col-md-4">
                                    <label>Grade Level</label>
                                    <select name="GradeLevel" class="form-select" required>
                                        <option value="Grade 11"
                                            {{ $registration->GradeLevel == 'Grade 11' ? 'selected' : '' }}>Grade 11
                                        </option>
                                        <option value="Grade 12"
                                            {{ $registration->GradeLevel == 'Grade 12' ? 'selected' : '' }}>Grade 12
                                        </option>
                                    </select>
                                </div>

                                <div class="col-md-4">
                                    <label>Semester</label>
                                    <select name="semester" class="form-select" required>
                                        <option value="">Select</option>
                                        <option value="1st Semester"
                                            {{ $registration->semester == '1st Semester' ? 'selected' : '' }}>1st
                                            Semester</option>
                                        <option value="2nd Semester"
                                            {{ $registration->semester == '2nd Semester' ? 'selected' : '' }}>2nd
                                            Semester</option>
                                    </select>
                                </div>

                                <div class="col-md-4">
                                    <label>Strand</label>
                                    <select name="Strand" class="form-select" required>
                                        <option value="">Select...</option>
                                        @foreach ($clusters as $clusterName => $clusterStrands)
                                            <optgroup label="{{ $clusterName }}">
                                                @foreach ($clusterStrands as $strand)
                                                    <option value="{{ $strand->StrandID }}"
                                                        {{ $registration->chosen_strand->StrandID == $strand->StrandID ? 'selected' : '' }}>
                                                        {{ $strand->Strand_Name }}
                                                    </option>
                                                @endforeach
                                            </optgroup>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-4">
                                    <label>Student Contact No.</label>
                                    <input type="text" name="ContactNo" value="{{ $registration->ContactNo }}"
                                        class="form-control" placeholder="09XXXXXXXXX" required>
                                </div>

                                <div class="col-md-4">
                                    <label>Email</label>
                                    <input type="email" name="Email" value="{{ $registration->Email }}"
                                        class="form-control" placeholder="name@phinmaed.com" required>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-check mt-4">
                                        <label class="form-check-label" for="is4Ps">Are you a 4Ps
                                            beneficiary?</label>
                                        <input class="form-check-input" type="checkbox" name="is_4ps"
                                            id="is4Ps" {{ $registration->is_4ps ? 'checked' : '' }}>
                                    </div>
                                </div>

                                <!-- ======================= -->
                                <!-- Parent / Guardian Information -->
                                <!-- ======================= -->
                                <h6 class="fw-bold mt-4 mb-3">Parent / Guardian Information</h6>

                                <div class="accordion" id="parentGuardianAccordion">

                                    <!-- Father Section -->
                                    <div class="accordion-item">
                                        <h2 class="accordion-header" id="headingFather">
                                            <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                                data-bs-target="#collapseFather" aria-expanded="true"
                                                aria-controls="collapseFather">
                                                Father's Information
                                            </button>
                                        </h2>
                                        <div id="collapseFather" class="accordion-collapse collapse show"
                                            aria-labelledby="headingFather" data-bs-parent="#parentGuardianAccordion">
                                            <div class="accordion-body row g-3">
                                                <div class="col-md-3">
                                                    <label>First Name</label>
                                                    <input type="text" name="father_first_name"
                                                        value="{{ $registration->father_first_name }}"
                                                        class="form-control capitalize-name">
                                                </div>
                                                <div class="col-md-3">
                                                    <label>Middle Name</label>
                                                    <input type="text" name="father_middle_name"
                                                        value="{{ $registration->father_middle_name }}"
                                                        class="form-control capitalize-name">
                                                </div>
                                                <div class="col-md-3">
                                                    <label>Last Name</label>
                                                    <input type="text" name="father_last_name"
                                                        value="{{ $registration->father_last_name }}"
                                                        class="form-control capitalize-name">
                                                </div>
                                                <div class="col-md-3">
                                                    <label>Contact No.</label>
                                                    <input type="text" name="FatherContactNo"
                                                        value="{{ $registration->FatherContactNo }}"
                                                        class="form-control" maxlength="11" pattern="^09\d{9}$"
                                                        oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,11)">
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
                                                Mother's Information
                                            </button>
                                        </h2>
                                        <div id="collapseMother" class="accordion-collapse collapse"
                                            aria-labelledby="headingMother" data-bs-parent="#parentGuardianAccordion">
                                            <div class="accordion-body row g-3">
                                                <div class="col-md-3">
                                                    <label>First Name</label>
                                                    <input type="text" name="mother_first_name"
                                                        value="{{ $registration->mother_first_name }}"
                                                        class="form-control capitalize-name">
                                                </div>
                                                <div class="col-md-3">
                                                    <label>Middle Name</label>
                                                    <input type="text" name="mother_middle_name"
                                                        value="{{ $registration->mother_middle_name }}"
                                                        class="form-control capitalize-name">
                                                </div>
                                                <div class="col-md-3">
                                                    <label>Last Name</label>
                                                    <input type="text" name="mother_last_name"
                                                        value="{{ $registration->mother_last_name }}"
                                                        class="form-control capitalize-name">
                                                </div>
                                                <div class="col-md-3">
                                                    <label>Contact No.</label>
                                                    <input type="text" name="MotherContactNo"
                                                        value="{{ $registration->MotherContactNo }}"
                                                        class="form-control" maxlength="11" pattern="^09\d{9}$"
                                                        oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,11)">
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
                                                Guardian's Information
                                            </button>
                                        </h2>
                                        <div id="collapseGuardian" class="accordion-collapse collapse"
                                            aria-labelledby="headingGuardian"
                                            data-bs-parent="#parentGuardianAccordion">
                                            <div class="accordion-body row g-3">
                                                <div class="col-md-4">
                                                    <label>First Name</label>
                                                    <input type="text" name="guardian_first_name"
                                                        value="{{ $registration->guardian_first_name }}"
                                                        class="form-control capitalize-name">
                                                </div>
                                                <div class="col-md-4">
                                                    <label>Middle Name</label>
                                                    <input type="text" name="guardian_middle_name"
                                                        value="{{ $registration->guardian_middle_name }}"
                                                        class="form-control capitalize-name">
                                                </div>
                                                <div class="col-md-4">
                                                    <label>Last Name</label>
                                                    <input type="text" name="guardian_last_name"
                                                        value="{{ $registration->guardian_last_name }}"
                                                        class="form-control capitalize-name">
                                                </div>
                                                <div class="col-md-4">
                                                    <label>Contact No.</label>
                                                    <input type="text" name="GuardianContactNo"
                                                        value="{{ $registration->GuardianContactNo }}"
                                                        class="form-control" maxlength="11" pattern="^09\d{9}$"
                                                        oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,11)">
                                                </div>
                                                <div class="col-md-4">
                                                    <label>Relation</label>
                                                    <select name="guardian_relation" class="form-select">
                                                        <option value="" disabled
                                                            {{ old('guardian_relation') ? '' : 'selected' }}>Select
                                                            relation
                                                        </option>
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
                                                        @foreach ($guardianRelations as $relation)
                                                            <option value="{{ $relation }}"
                                                                {{ $registration->guardian_relation == $relation ? 'selected' : '' }}>
                                                                {{ $relation }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- ======================= -->
                                <!-- Location -->
                                <!-- ======================= -->
                                <h6 class="fw-bold mt-4 mb-3">Location</h6>

                                <div class="col-md-4">
                                    <label>Province</label>
                                    <select name="province_code" id="province" class="form-select" required>
                                        <option value="">Select Province</option>
                                        @foreach ($provinces as $province)
                                            <option value="{{ $province->province_code }}"
                                                {{ $registration->province_code == $province->province_code ? 'selected' : '' }}>
                                                {{ $province->province_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-4">
                                    <label>City / Municipality</label>
                                    <select name="city_code" id="city" class="form-select" required>
                                        <option value="">Select City</option>
                                        @foreach ($cities as $city)
                                            <option value="{{ $city->city_code }}"
                                                {{ $registration->city_code == $city->city_code ? 'selected' : '' }}>
                                                {{ $city->city_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-4">
                                    <label>Barangay</label>
                                    <select name="brgy_code" id="barangay" class="form-select" required>
                                        <option value="">Select Barangay</option>
                                        @foreach ($barangays as $barangay)
                                            <option value="{{ $barangay->brgy_code }}"
                                                {{ $registration->brgy_code == $barangay->brgy_code ? 'selected' : '' }}>
                                                {{ $barangay->brgy_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- ======================= -->
                                <!-- Form 138 and Documents -->
                                <!-- ======================= -->
                                <h6 class="fw-bold mt-4 mb-3">Documents</h6>

                                <div class="col-md-6">
                                    <label>Form 138</label>
                                    @if ($registration->Form138)
                                        <div class="mb-2">
                                            <a href="{{ Storage::temporaryUrl($registration->Form138, now()->addMinutes(10)) }}"
                                                target="_blank" class="btn btn-sm btn-primary">
                                                <i class="fas fa-file-alt me-1"></i> View Current File
                                            </a>
                                        </div>
                                    @endif
                                    <input type="file" name="Form138" class="form-control"
                                        accept=".pdf,.jpg,.png,.jpeg">
                                    <small class="text-muted">Upload new file only if you want to replace the current
                                        one</small>
                                </div>

                                <div class="col-md-6">
                                    <label>PSA Birth Certificate</label>
                                    @if ($registration->PSA)
                                        <div class="mb-2">
                                            <a href="{{ Storage::temporaryUrl($registration->PSA, now()->addMinutes(10)) }}"
                                                target="_blank" class="btn btn-sm btn-primary">
                                                <i class="fas fa-file-alt me-1"></i> View Current File
                                            </a>
                                        </div>
                                    @endif
                                    <input type="file" name="PSA" class="form-control"
                                        accept=".pdf,.jpg,.png,.jpeg">
                                    <small class="text-muted">Upload new file only if you want to replace the current
                                        one</small>
                                </div>


                                <!-- ======================= -->
                                <!-- Status Section -->
                                <!-- ======================= -->
                                <h6 class="fw-bold mt-4 mb-3">Enrollment Status</h6>

                                <div class="col-md-4">
                                    <label>Status</label>
                                    <select name="current_status" class="form-select" required>
                                        <option value="Pending"
                                            {{ $registration->current_status == 'Pending' ? 'selected' : '' }}>Pending
                                        </option>
                                        <option value="Approved"
                                            {{ $registration->current_status == 'Approved' ? 'selected' : '' }}>
                                            Approved</option>
                                        <option value="Rejected"
                                            {{ $registration->current_status == 'Rejected' ? 'selected' : '' }}>
                                            Rejected</option>
                                    </select>
                                </div>

                                <div class="col-md-4">
                                    <label>Application Date</label>
                                    <input type="text" class="form-control"
                                        value="{{ $registration->application_date }}" readonly>
                                </div>

                                <div class="col-md-4">
                                    <label>Status Changed Date</label>
                                    <input type="text" class="form-control"
                                        value="{{ $registration->approved_date ?? $registration->rejected_date }}"
                                        readonly>
                                </div>

                                <!-- Submit Button -->
                                <div class="col-12 d-flex justify-content-end mt-3">
                                    <a href="{{ route('students_registration.index') }}"
                                        class="btn btn-secondary me-2">
                                        <i class="fa-solid fa-arrow-left me-2"></i> Back to List
                                    </a>
                                    <button type="submit" class="btn btn-success">
                                        <i class="fa-solid fa-save me-2"></i> Update Enrollment
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </main>

            <a href="#" class="theme-toggle">
                <i class="fa-regular fa-moon"></i>
                <i class="fa-regular fa-sun"></i>
            </a>

            <!-- Footer -->
            @include('layouts.footer')
            <!-- Footer -->
        </div>
    </div>

    <script src="{{ asset('js/script.js') }}"></script>
</body>

</html>
