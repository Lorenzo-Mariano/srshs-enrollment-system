<!DOCTYPE html>
<html lang="en" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration List</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha2/dist/css/bootstrap.min.css?v=2">

    <!-- Font Awesome -->
    <script src="https://kit.fontawesome.com/ae360af17e.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
        <style>
        /* Para mas mahaba at readable rows */
        .table td, .table th {
            padding: 1rem 1rem;
            vertical-align: middle;
        }

        /* Card body scrollable hanggang dulo ng page */
        .card-body {
            height: calc(100vh - 250px); /* adjust mo kung may footer/navbar */
            overflow-y: auto;
        }

        /* Sticky header ng table */
        .table thead th {
            position: sticky;
            top: 0;
            z-index: 2;
            background: #f8f9fa;
        }
        /* siguraduhin na flex layout yung card */
        .card {
            display: flex;
            flex-direction: column;
        }
        .card-body {
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        .table-wrapper {
            margin-top: auto; /* itulak pababa */
        }
    </style>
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
                <div class="container-fluid">
                    <div class="mb-3">
                        <h4>Students Enrollment Request</h4>
                    </div>

                    <!-- Table Card -->
                    <!-- White Container -->
                    <div class="card border-0 shadow-sm" style="min-height: calc(100vh - 120px);">
                        <!-- Header -->
                        <div class="card-header py-3">
                            <nav class="navbar bg-body-light">
                                <div class="container-fluid">
                                        <form class="d-flex justify-content-between align-items-center w-100" 
                                              role="search" method="GET" action="{{ route('students_registration.index') }}">
                                            
                                            <div class="d-flex">
                                                <input class="form-control me-2" type="search" name="search" 
                                                       placeholder="Search by ID or Name" 
                                                       aria-label="Search" value="{{ request('search') }}">
                                                <button class="btn btn-outline-success" type="submit">
                                                    <i class="fa-solid fa-magnifying-glass"></i>
                                                </button>
                                            </div>                          
                                                <div class="d-flex gap-2">
                                                    {{-- Add New --}}
                                                    <a href="{{ route('students_registration.create') }}" class="btn btn-info">
                                                        <i class="fa-solid fa-plus"></i> 
                                                    </a>

                                                    {{-- Export Dropdown --}}
                                                    <div class="btn-group">
                                                        <button type="button" class="btn btn-success dropdown-toggle" 
                                                                data-bs-toggle="dropdown" aria-expanded="false" 
                                                                style="background-color:#28a745; border-color:#28a745;">
                                                            <i class="fa-solid fa-download"></i>
                                                        </button>
                                                        <ul class="dropdown-menu">
                                                            <li>
                                                                <a class="dropdown-item" href="{{ route('students_registration.export.excel') }}">
                                                                    <i class="fa-solid fa-file-excel text-success"></i> Excel
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a class="dropdown-item" href="{{ route('students_registration.export.pdf') }}">
                                                                    <i class="fa-solid fa-file-pdf text-danger"></i> PDF
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a class="dropdown-item" href="{{ route('students_registration.export.doc') }}">
                                                                    <i class="fa-solid fa-file-word text-primary"></i> Word
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                        </form>
                                    </div>
                                </nav>

                                @if(isset($registrations) && count($registrations) == 0)
                                    <div class="alert alert-danger m-2" style="width: 170px">
                                        No results found.
                                    </div>
                                @endif
                            </h6>
                        </div>

                            <!-- Flex container para sa table lang -->
                            <div class="d-flex flex-column" style="height: 100%;">
                                <div class="mt-auto">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle text-center">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Student Full Name</th>
                                        <th>Strand</th>
                                        <th>Grade Level</th>
                                        <th>Details</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($registrations as $registration)
                                        <tr>
                                            <td>{{ $registration->RegistrationID }}</td>
                                            <td>{{ $registration->FirstName }} {{ $registration->MiddleName }} {{ $registration->LastName }}</td>
                                            <td>{{ $registration->Strand }}</td>
                                            <td>{{ $registration->GradeLevel }}</td>
                                            <td>
                                                <button type="button" class="btn btn-info btn-sm text-dark" 
                                                        data-bs-toggle="modal" data-bs-target="#detailsModal{{ $registration->RegistrationID }}">
                                                    <i class="fa-solid fa-eye"></i> View Details
                                                </button>
                                            </td>
                                            <td>
                                                <a href="{{ route('students_registration.edit', $registration->RegistrationID) }}" 
                                                   class="btn btn-outline-primary btn-sm">
                                                    <i class="fa-solid fa-edit"></i> Edit
                                                </a>

                                                <form action="{{ route('students_registration.destroy', $registration->RegistrationID) }}" 
                                                      method="POST" class="d-inline" 
                                                      onsubmit="return confirm('Are you sure you want to delete this registration?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-outline-danger btn-sm">
                                                        <i class="fa-regular fa-trash-can"></i> Delete
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>

                                        <!-- Details Modal -->
                                        <div class="modal fade" id="detailsModal{{ $registration->RegistrationID }}" tabindex="-1" 
                                             aria-labelledby="detailsModalLabel{{ $registration->RegistrationID }}" aria-hidden="true">
                                            <div class="modal-dialog modal-lg">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="detailsModalLabel{{ $registration->RegistrationID }}">
                                                            Student Details - {{ $registration->FirstName }} {{ $registration->LastName }}
                                                        </h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <h6>Personal Information</h6>
                                                                <p><strong>Date of Birth:</strong> {{ $registration->DOB }}</p>
                                                                <p><strong>Gender:</strong> {{ $registration->Gender }}</p>
                                                                <p><strong>Address:</strong> {{ $registration->Address }}</p>
                                                                <p><strong>Contact No:</strong> {{ $registration->ContactNo }}</p>
                                                                <p><strong>Email:</strong> {{ $registration->Email }}</p>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <h6>Parent Information</h6>
                                                                <p><strong>Father's Name:</strong> {{ $registration->FatherFullName }}</p>
                                                                <p><strong>Father's Contact:</strong> {{ $registration->FatherContactNo }}</p>
                                                                <p><strong>Mother's Name:</strong> {{ $registration->MotherFullName }}</p>
                                                                <p><strong>Mother's Contact:</strong> {{ $registration->MotherContactNo }}</p>
                                                            </div>
                                                        </div>

                                                        <div class="row mt-3">
                                                            <div class="col-md-6">
                                                                <h6>Academic Information</h6>
                                                                <p><strong>Strand:</strong> {{ $registration->Strand }}</p>
                                                                <p><strong>Grade Level:</strong> {{ $registration->GradeLevel }}</p>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <h6>Application Status</h6>
                                                                <p><strong>Status:</strong> {{ $registration->current_status }}</p>
                                                                <p><strong>Application Date:</strong> {{ $registration->application_date }}</p>
                                                                <p><strong>Approved Date:</strong> {{ $registration->approved_date }}</p>
                                                                <p><strong>Rejected Date:</strong> {{ $registration->rejected_date }}</p>
                                                            </div>
                                                        </div>

                                                        @if($registration->Form138 || $registration->PSA)
                                                        <div class="row mt-4">
                                                            <div class="col-12">
                                                                @if($registration->Form138)
                                                                    <h6 class="fw-bold">Form 138</h6>
                                                                    <hr class="mt-1 mb-3">
                                                                    <img src="{{ asset('storage/' . $registration->Form138) }}" 
                                                                        class="img-fluid border rounded p-2 mb-4" 
                                                                        alt="Form 138">
                                                                @endif

                                                                @if($registration->PSA)
                                                                    <h6 class="fw-bold">PSA Birth Certificate</h6>
                                                                    <hr class="mt-1 mb-3">
                                                                    <img src="{{ asset('storage/' . $registration->PSA) }}" 
                                                                        class="img-fluid border rounded p-2" 
                                                                        alt="PSA">
                                                                @endif
                                                            </div>
                                                        </div>
                                                    @endif
                                                    </div>

                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>

                                                        @if($registration->current_status !== 'Approved')
                                                            <form action="{{ route('students_registration.update', $registration->RegistrationID) }}" 
                                                                  method="POST" class="d-inline">
                                                                @csrf
                                                                @method('PUT')
                                                                <input type="hidden" name="current_status" value="Approved">
                                                                <button type="submit" class="btn btn-success">
                                                                    <i class="fa-solid fa-check"></i> Approve
                                                                </button>
                                                            </form>

                                                            <form action="{{ route('students_registration.update', $registration->RegistrationID) }}" 
                                                                  method="POST" class="d-inline">
                                                                @csrf
                                                                @method('PUT')
                                                                <input type="hidden" name="current_status" value="Rejected">
                                                                <button type="submit" class="btn btn-danger">
                                                                    <i class="fa-solid fa-xmark"></i> Reject
                                                                </button>
                                                            </form>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-center mt-4">
                        {{ $registrations->appends(['search' => request('search')])->links() }}
                    </div>
                </div>
            </main>

            <!-- Theme Toggle -->
            <a href="#" class="theme-toggle">
                <i class="fa-regular fa-moon"></i>
                <i class="fa-regular fa-sun"></i>
            </a>

            <!-- Footer -->
            @include('layouts.footer')
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>
