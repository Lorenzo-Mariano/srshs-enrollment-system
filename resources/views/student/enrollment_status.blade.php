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
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <div class="row flex-grow-container">
                    <div class="col-12 d-flex flex-column h-100">

                        @if(!empty($registration))
                            {{-- Pending --}}
                            @if($registration->current_status === 'Pending')
                                <div class="card border-0 shadow-sm flex-grow-1">
                                    <div class="card-body text-center p-5">
                                        <i class="fa-solid fa-clock-rotate-left text-warning mb-3" style="font-size: 4rem;"></i>
                                        <h3 class="mb-3">Application Pending</h3>
                                        <p class="lead mb-4">Your enrollment application is currently under review.</p>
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
                                    <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
                                        <h5 class="card-title mb-0">Student Information</h5>
                                        <div>
                                        <span class="badge bg-success p-2 me-2" style="font-size: 13px; padding: 10px 14px;">
                                            <i class="fa-solid fa-check"></i> Enrolled - {{ date('Y') }}-{{ date('Y')+1 }}
                                        </span>
                                            {{-- ✅ Edit Info Button --}}
                                            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editInfoModal">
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
                                                            <i class="fa-solid fa-user me-2"></i>Personal Information
                                                        </h6>
                                                        <ul class="list-group list-group-flush bg-transparent">
                                                            <li class="list-group-item bg-transparent"><strong>Name:</strong> {{ $registration->FirstName }} {{ $registration->MiddleName }} {{ $registration->LastName }}</li>
                                                            <li class="list-group-item bg-transparent"><strong>Email:</strong> {{ $student->Email ?? 'N/A' }}</li>
                                                            <li class="list-group-item bg-transparent"><strong>Contact:</strong> {{ $student->ContactNo ?? 'N/A' }}</li>
                                                            <li class="list-group-item bg-transparent"><strong>Date of Birth:</strong> {{ $student->DOB ?? 'N/A' }}</li>
                                                            <li class="list-group-item bg-transparent"><strong>Gender:</strong> {{ $student->Gender ?? 'N/A' }}</li>
                                                            <li class="list-group-item bg-transparent"><strong>Address:</strong> {{ $student->Address ?? 'N/A' }}</li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>

                                            {{-- Academic Info --}}
                                            <div class="col-md-6">
                                                <div class="card h-100 border">
                                                    <div class="card-body">
                                                        <h6 class="card-title text-primary mb-3">
                                                            <i class="fa-solid fa-graduation-cap me-2"></i>Academic Information
                                                        </h6>
                                                        <ul class="list-group list-group-flush bg-transparent">
                                                            <li class="list-group-item bg-transparent"><strong>Student ID:</strong> {{ $student->StudentID ?? 'N/A' }}</li>
                                                            <li class="list-group-item bg-transparent"><strong>Grade Level:</strong> {{ $student->GradeLevel ?? 'N/A' }}</li>
                                                            <li class="list-group-item bg-transparent"><strong>Strand:</strong> {{ $student->strand->Strand_Name ?? 'N/A' }}</li>
                                                            <li class="list-group-item bg-transparent"><strong>Section:</strong> {{ $student->section->Section_Name ?? 'Not assigned' }}</li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>

                                            {{-- Parent Info --}}
                                            <div class="col-md-12">
                                                <div class="card border">
                                                    <div class="card-body">
                                                        <h6 class="card-title text-primary mb-3">
                                                            <i class="fa-solid fa-people-roof me-2"></i>Parent/Guardian Information
                                                        </h6>
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <ul class="list-group list-group-flush bg-transparent">
                                                                    <li class="list-group-item bg-transparent"><strong>Father's Name:</strong> {{ $registration->FatherFullName ?? 'N/A' }}</li>
                                                                    <li class="list-group-item bg-transparent"><strong>Father's Contact:</strong> {{ $registration->FatherContactNo ?? 'N/A' }}</li>
                                                                </ul>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <ul class="list-group list-group-flush bg-transparent">
                                                                    <li class="list-group-item bg-transparent"><strong>Mother's Name:</strong> {{ $registration->MotherFullName ?? 'N/A' }}</li>
                                                                    <li class="list-group-item bg-transparent"><strong>Mother's Contact:</strong> {{ $registration->MotherContactNo ?? 'N/A' }}</li>
                                                                </ul>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- ✅ Combined Edit Info Modal -->
                                <div class="modal fade" id="editInfoModal" tabindex="-1" aria-labelledby="editInfoModalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <form method="POST" action="{{ route('student.updateInfo', $registration->RegistrationID) }}">
                                                @csrf
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="editInfoModalLabel">
                                                        <i class="fa-solid fa-pen-to-square me-2"></i>Edit Student Information
                                                    </h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>

                                                <div class="modal-body">
                                                    <!-- Personal Information -->
                                                    <h6 class="text-primary mb-3">
                                                        <i class="fa-solid fa-user me-2"></i>Personal Information
                                                    </h6>
                                                    <div class="row g-3">
                                                        <div class="col-md-4">
                                                            <label class="form-label">First Name</label>
                                                            <input type="text" name="FirstName" value="{{ $registration->FirstName }}" class="form-control" required>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <label class="form-label">Middle Name</label>
                                                            <input type="text" name="MiddleName" value="{{ $registration->MiddleName }}" class="form-control">
                                                        </div>
                                                        <div class="col-md-4">
                                                            <label class="form-label">Last Name</label>
                                                            <input type="text" name="LastName" value="{{ $registration->LastName }}" class="form-control" required>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label">Email</label>
                                                            <input type="email" name="Email" value="{{ $student->Email }}" class="form-control" required>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label">Contact Number</label>
                                                            <input type="text" name="ContactNo" value="{{ $student->ContactNo }}" class="form-control" required>
                                                        </div>
                                                        <div class="col-md-12">
                                                            <label class="form-label">Address</label>
                                                            <input type="text" name="Address" value="{{ $student->Address }}" class="form-control">
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label">Date of Birth</label>
                                                            <input type="date" name="DOB" value="{{ $student->DOB }}" class="form-control">
                                                        </div>
                                                    </div>

                                                    <hr class="my-4">

                                                    <!-- Parent / Guardian Information -->
                                                    <h6 class="text-primary mb-3">
                                                        <i class="fa-solid fa-people-roof me-2"></i>Parent / Guardian Information
                                                    </h6>
                                                    <div class="row g-3">
                                                        <div class="col-md-6">
                                                            <label class="form-label">Father's Full Name</label>
                                                            <input type="text" name="FatherFullName" value="{{ $registration->FatherFullName }}" class="form-control">
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label">Father's Contact Number</label>
                                                            <input type="text" name="FatherContactNo" value="{{ $registration->FatherContactNo }}" class="form-control">
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label">Mother's Full Name</label>
                                                            <input type="text" name="MotherFullName" value="{{ $registration->MotherFullName }}" class="form-control">
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label">Mother's Contact Number</label>
                                                            <input type="text" name="MotherContactNo" value="{{ $registration->MotherContactNo }}" class="form-control">
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="modal-footer">
                                                    <button type="submit" class="btn btn-primary">
                                                        <i class="fa-solid fa-save me-1"></i>Save Changes
                                                    </button>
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
</body>
</html>
