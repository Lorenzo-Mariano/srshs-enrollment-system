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
    <!-- Sidebar -->
    @include('layouts.sidebar')
    <!-- Sidebar -->

    <div class="main">
        <!-- Navbar -->
        @include('layouts.navbar')
        <!-- Navbar -->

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

                        {{-- If registration exists --}}
                        @if(!empty($registration))
                            {{-- Pending --}}
                            @if($registration->current_status === 'Pending')
                                <div class="card border-0 shadow-sm flex-grow-1">
                                    <div class="card-body text-center p-5">
                                        <div class="mb-4">
                                            <i class="fa-solid fa-clock-rotate-left text-warning" style="font-size: 4rem;"></i>
                                        </div>
                                        <h3 class="mb-3">Application Pending</h3>
                                        <p class="lead mb-4">Your enrollment application is currently under review.</p>
                                        <div class="d-flex justify-content-center align-items-center mb-4">
                                            <div class="me-3">
                                                <span class="badge bg-warning p-2">
                                                    <i class="fa-solid fa-clock"></i> Pending Approval
                                                </span>
                                            </div>
                                            <p class="mb-0">
                                                Application submitted on 
                                                {{ $registration->application_date ? date('F j, Y', strtotime($registration->application_date)) : 'N/A' }}
                                            </p>
                                        </div>
                                        <div class="alert alert-info">
                                            <i class="fa-solid fa-info-circle me-2"></i>
                                            You will be notified via email when your application status changes.
                                        </div>
                                    </div>
                                </div>

                            {{-- Approved --}}
                            @elseif($registration->current_status === 'Approved')
                                <div class="card border shadow-sm">
                                    <div class="card-header bg-transparent">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <h5 class="card-title mb-0">Student Information</h5>
                                            <span class="badge bg-success p-2">
                                                <i class="fa-solid fa-check"></i> Enrolled - {{ date('Y') }}-{{ date('Y')+1 }}
                                            </span>
                                        </div>
                                    </div>

                                    <div class="card-body">
                                        <div class="row g-4">
                                            {{-- Personal Information --}}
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

                                            {{-- Academic Information --}}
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

                                            {{-- Parent/Guardian Info --}}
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

                            {{-- Rejected --}}
                            @elseif($registration->current_status === 'Rejected')
                                <div class="alert alert-danger text-center">
                                    <i class="fa-solid fa-circle-xmark me-2"></i>
                                    Your enrollment application was rejected. Please contact the registrar.
                                </div>
                            @endif

                        @else
                            {{-- No registration found --}}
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
