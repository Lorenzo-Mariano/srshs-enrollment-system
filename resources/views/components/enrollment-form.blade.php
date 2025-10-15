@props(['strands', 'provinces', 'action'])

@php
    $today = \Carbon\Carbon::today();
    $minDOB = $today->copy()->subYears(20)->format('Y-m-d');
    $maxDOB = $today->copy()->subYears(14)->format('Y-m-d');
    $guardianRelations = ['Grandparent', 'Aunt', 'Uncle', 'Sibling', 'Relative', 'Other'];
@endphp

<div class="card form-card">
    <div class="card-header">
        <span>Senior High School Enrollment Form</span><br>
        <span class="small">
            Required Fields *
        </span>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="row g-3">
            @csrf

            <!-- Error Alerts -->
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- ======================= -->
            <!-- Student Information -->
            <!-- ======================= -->
            <h6 class="fw-bold mb-3">Student Information</h6>

            <div class="col-md-4">
                <label>LRN *</label>
                <input type="text" name="LRN" value="{{ old('LRN') }}" class="form-control"
                    placeholder="123456789012" maxlength="12" required pattern="^\d{12}$"
                    oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,12)">
            </div>

            <div class="col-md-4">
                <label>Date of Birth *</label>
                <input type="date" name="DOB" value="{{ old('DOB') }}" class="form-control"
                    min="{{ $minDOB }}" max="{{ $maxDOB }}" required>
            </div>

            <div class="col-md-4">
                <label>Gender *</label>
                <select name="Gender" class="form-select" required>
                    <option value="">Select...</option>
                    <option value="Male" {{ old('Gender') == 'Male' ? 'selected' : '' }}>Male</option>
                    <option value="Female" {{ old('Gender') == 'Female' ? 'selected' : '' }}>Female</option>
                    <option value="Other" {{ old('Gender') == 'Other' ? 'selected' : '' }}>Other</option>
                </select>
            </div>

            <div class="col-md-4">
                <label>First Name *</label>
                <input type="text" name="FirstName" value="{{ old('FirstName') }}"
                    class="form-control capitalize-name" required>
            </div>

            <div class="col-md-4">
                <label>Middle Name</label>
                <input type="text" name="MiddleName" value="{{ old('MiddleName') }}"
                    class="form-control capitalize-name">
            </div>

            <div class="col-md-4">
                <label>Last Name *</label>
                <input type="text" name="LastName" value="{{ old('LastName') }}"
                    class="form-control capitalize-name" required>
            </div>

            <div class="col-md-4">
                <label>Grade Level *</label>
                <input type="text" name="GradeLevel" class="form-control" value="Grade 11" readonly>
            </div>

            <div class="col-md-4">
                <label>Semester *</label>
                <select name="semester" class="form-select" required>
                    <option value="">Select</option>
                    <option value="1st Semester" {{ old('semester') == '1st Semester' ? 'selected' : '' }}>1st
                        Semester</option>
                    <option value="2nd Semester" {{ old('semester') == '2nd Semester' ? 'selected' : '' }}>2nd
                        Semester</option>
                </select>
            </div>

            <div class="col-md-4">
                <label>Strand *</label>
                <select name="Strand" class="form-select" required>
                    <option value="">Select...</option>
                    @php $clusters = $strands->groupBy('cluster'); @endphp
                    @foreach ($clusters as $clusterName => $clusterStrands)
                        <optgroup label="{{ $clusterName }}">
                            @foreach ($clusterStrands as $strand)
                                <option value="{{ $strand->StrandID }}"
                                    {{ old('Strand') == $strand->StrandID ? 'selected' : '' }}>
                                    {{ $strand->Strand_Name }}
                                </option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4">
                <label>Student Contact No. *</label>
                <input type="text" name="ContactNo" value="{{ old('ContactNo') }}" class="form-control"
                    id="ContactNo" placeholder="09XXXXXXXXX" required>
                <div class="invalid-feedback" id="contactError"></div>
            </div>

            <div class="col-md-4">
                <label>Email *</label>
                <input type="email" name="Email" value="{{ old('Email') }}" class="form-control" id="Email"
                    placeholder="name@phinmaed.com" required>
                <div class="invalid-feedback" id="emailError"></div>
            </div>

            <div class="col-md-4">
                <div class="form-check mt-4">
                    <label class="form-check-label" for="is4Ps">Are you a 4Ps beneficiary?</label>
                    <input class="form-check-input" type="checkbox" name="is_4ps" id="is4Ps"
                        {{ old('is_4ps') ? 'checked' : '' }}>
                </div>
            </div>

            <!-- ======================= -->
            <!-- Parent / Guardian Information -->
            <!-- ======================= -->
            <h6 class="fw-bold mt-4">Parent / Guardian Information</h6>

            <div class="accordion" id="parentGuardianAccordion">
                <p class="text-muted small">
                    <em>Please fill in the first name, last name and contact number of at least one parent or
                        your guardian</em>
                </p>

                <!-- Father Section -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingFather">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseFather" aria-expanded="true" aria-controls="collapseFather">
                            Father’s Information
                        </button>
                    </h2>
                    <div id="collapseFather" class="accordion-collapse collapse show" aria-labelledby="headingFather"
                        data-bs-parent="#parentGuardianAccordion">
                        <div class="accordion-body row g-3">
                            <div class="col-md-3">
                                <label>First Name</label>
                                <input type="text" name="father_first_name"
                                    value="{{ old('father_first_name') }}" class="form-control capitalize-name">
                            </div>
                            <div class="col-md-3">
                                <label>Middle Name</label>
                                <input type="text" name="father_middle_name"
                                    value="{{ old('father_middle_name') }}" class="form-control capitalize-name">
                            </div>
                            <div class="col-md-3">
                                <label>Last Name</label>
                                <input type="text" name="father_last_name" value="{{ old('father_last_name') }}"
                                    class="form-control capitalize-name">
                            </div>
                            <div class="col-md-3">
                                <label>Contact No.</label>
                                <input type="text" name="FatherContactNo" value="{{ old('FatherContactNo') }}"
                                    class="form-control" maxlength="11" pattern="^09\d{9}$"
                                    oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,11)">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Mother Section -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingMother">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseMother" aria-expanded="false" aria-controls="collapseMother">
                            Mother’s Information
                        </button>
                    </h2>
                    <div id="collapseMother" class="accordion-collapse collapse" aria-labelledby="headingMother"
                        data-bs-parent="#parentGuardianAccordion">
                        <div class="accordion-body row g-3">
                            <div class="col-md-3">
                                <label>First Name</label>
                                <input type="text" name="mother_first_name"
                                    value="{{ old('mother_first_name') }}" class="form-control capitalize-name">
                            </div>
                            <div class="col-md-3">
                                <label>Middle Name</label>
                                <input type="text" name="mother_middle_name"
                                    value="{{ old('mother_middle_name') }}" class="form-control capitalize-name">
                            </div>
                            <div class="col-md-3">
                                <label>Last Name</label>
                                <input type="text" name="mother_last_name" value="{{ old('mother_last_name') }}"
                                    class="form-control capitalize-name">
                            </div>
                            <div class="col-md-3">
                                <label>Contact No.</label>
                                <input type="text" name="MotherContactNo" value="{{ old('MotherContactNo') }}"
                                    class="form-control" maxlength="11" pattern="^09\d{9}$"
                                    oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,11)">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Guardian Section -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingGuardian">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseGuardian" aria-expanded="false"
                            aria-controls="collapseGuardian">
                            Guardian’s Information
                        </button>
                    </h2>
                    <div id="collapseGuardian" class="accordion-collapse collapse" aria-labelledby="headingGuardian"
                        data-bs-parent="#parentGuardianAccordion">
                        <div class="accordion-body row g-3">
                            <div class="col-md-4">
                                <label>First Name</label>
                                <input type="text" name="guardian_first_name"
                                    value="{{ old('guardian_first_name') }}" class="form-control capitalize-name">
                            </div>
                            <div class="col-md-4">
                                <label>Middle Name</label>
                                <input type="text" name="guardian_middle_name"
                                    value="{{ old('guardian_middle_name') }}" class="form-control capitalize-name">
                            </div>
                            <div class="col-md-4">
                                <label>Last Name</label>
                                <input type="text" name="guardian_last_name"
                                    value="{{ old('guardian_last_name') }}" class="form-control capitalize-name">
                            </div>
                            <div class="col-md-4">
                                <label>Contact No.</label>
                                <input type="text" name="GuardianContactNo"
                                    value="{{ old('GuardianContactNo') }}" class="form-control" maxlength="11"
                                    pattern="^09\d{9}$"
                                    oninput="this.value=this.value.replace(/[^0-9]/g,'').slice(0,11)">
                            </div>
                            <div class="col-md-4">
                                <label>Relation</label>
                                <select name="guardian_relation" class="form-select">
                                    <option value="" disabled {{ old('guardian_relation') ? '' : 'selected' }}>
                                        Select relation
                                    </option>
                                    @foreach ($guardianRelations as $relation)
                                        <option value="{{ $relation }}"
                                            {{ old('guardian_relation') == $relation ? 'selected' : '' }}>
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
                <label>Province *</label>
                <select name="province_code" id="province" class="form-select" required
                    data-old="{{ old('province_code') }}">
                    <option value="">Select Province</option>
                    @foreach ($provinces as $province)
                        <option value="{{ strval($province->province_code) }}"
                            {{ old('province_code') === strval($province->province_code) ? 'selected' : '' }}>
                            {{ $province->province_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4">
                <label>City / Municipality *</label>
                <select name="city_code" id="city" class="form-select" required disabled
                    data-old="{{ old('city_code') }}">
                    <option value="">Select City</option>
                </select>
            </div>

            <div class="col-md-4">
                <label>Barangay *</label>
                <select name="brgy_code" id="barangay" class="form-select" required disabled
                    data-old="{{ old('brgy_code') }}">
                    <option value="">Select Barangay</option>
                </select>
            </div>

            <div class="col-md-4">
                <label>House Number</label>
                <input type="text" name="house_num" value="{{ old('house_num') }}" class="form-control"
                    placeholder="e.g., 123, Blk 5 Lot 7">
            </div>

            <div class="col-md-8">
                <label>Street / Purok</label>
                <input type="text" name="street" value="{{ old('street') }}" class="form-control"
                    placeholder="e.g., Main Street, San Roque">
            </div>

            <!-- ======================= -->
            <!-- Returning Learner (Accordion Only) -->
            <!-- ======================= -->
            <div class="col-12 optional-section mt-4">
                <div class="accordion" id="returningLearnerAccordion">
                    <div class="accordion-item border rounded">
                        <h2 class="accordion-header" id="headingReturning">
                            <button class="accordion-button {{ old('is_returning_learner') ? '' : 'collapsed' }}"
                                type="button" data-bs-toggle="collapse" data-bs-target="#collapseReturning"
                                aria-expanded="{{ old('is_returning_learner') ? 'true' : 'false' }}"
                                aria-controls="collapseReturning">
                                Returning Learner Information (Optional)
                            </button>
                        </h2>

                        <div id="collapseReturning"
                            class="accordion-collapse collapse {{ old('is_returning_learner') ? 'show' : '' }}"
                            aria-labelledby="headingReturning" data-bs-parent="#returningLearnerAccordion">

                            <div class="accordion-body">
                                <p class="text-muted small mb-3">
                                    <em>If you are a returning learner, please fill in all the details below.
                                        Otherwise, you may skip this section.</em>
                                </p>

                                <div id="returningFields">
                                    <div class="row g-3">
                                        <div class="col-md-4">
                                            <label>Last Grade Level</label>
                                            <select name="LastGradeLevel" class="form-select">
                                                <option value="">Select</option>
                                                <option value="Grade 10"
                                                    {{ old('LastGradeLevel') == 'Grade 10' ? 'selected' : '' }}>
                                                    10
                                                </option>
                                                <option value="Grade 11"
                                                    {{ old('LastGradeLevel') == 'Grade 11' ? 'selected' : '' }}>
                                                    11
                                                </option>
                                            </select>
                                        </div>

                                        <div class="col-md-4">
                                            <label>School Year Start</label>
                                            <input type="number" name="last_sy_attended_start" class="form-control"
                                                value="{{ old('last_sy_attended_start') }}">
                                        </div>

                                        <div class="col-md-4">
                                            <label>School Year End</label>
                                            <input type="number" name="last_sy_attended_end" class="form-control"
                                                value="{{ old('last_sy_attended_end') }}">
                                        </div>

                                        <div class="col-md-12 position-relative">
                                            <label>Last School Attended</label>

                                            <input type="text" id="schoolSearch" class="form-control"
                                                placeholder="Start typing to search for your school..."
                                                autocomplete="off" value="{{ old('last_school_name') }}">
                                            <input type="hidden" name="last_school_attended" id="lastSchoolAttended"
                                                value="{{ old('last_school_attended') }}">

                                            <div id="schoolResults"
                                                class="list-group position-absolute w-100 shadow-sm"
                                                style="max-height: 200px; overflow-y: auto; display: none; z-index: 1000;">
                                            </div>

                                            <small class="text-muted">Start typing your school name. Select from the
                                                list.</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ======================= -->
            <!-- Optional Uploads -->
            <!-- ======================= -->
            <div class="col-12 optional-section">
                <h6 class="fw-bold mb-3">Optional to Upload</h6>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label>Upload Form 138</label>
                        <input type="file" name="Form138" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label>Upload PSA Birth Certificate</label>
                        <input type="file" name="PSA" class="form-control">
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="col-12 d-flex justify-content-end mt-3">
                <button type="submit" class="btn btn-success"><i class="fa-solid fa-paper-plane me-2"></i>
                    Submit Enrollment
                </button>
            </div>
        </form>
    </div>
</div>
