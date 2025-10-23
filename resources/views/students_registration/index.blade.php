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
        .table td,
        .table th {
            padding: 1rem 1rem;
            vertical-align: middle;
        }

        /* Card body scrollable hanggang dulo ng page */
        .card-body {
            height: calc(100vh - 250px);
            /* adjust mo kung may footer/navbar */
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
            margin-top: auto;
            /* itulak pababa */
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
                    <div class="mt-3 mb-3">
                        <h4>Students Enrollment Request</h4>
                        @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif
                    </div>

                    <!-- Table Card -->
                    <div class="card border-0">
                        <div class="card-header">
                            <h6 class="card-subtitle text-muted">
                                <nav class="navbar bg-body-light">
                                    <div class="container-fluid">
                                        <form class="d-flex justify-content-between align-items-center w-100"
                                            role="search" method="GET"
                                            action="{{ route('students_registration.index') }}">

                                            {{-- Left side: Search bar --}}
                                            <div class="d-flex align-items-center gap-2">
                                                <input class="form-control me-2" type="search" name="search"
                                                    placeholder="Search by Registration ID" aria-label="Search"
                                                    value="{{ request('search') }}">
                                                <button class="btn btn-outline-success" type="submit">
                                                    <i class="fa-solid fa-magnifying-glass"></i>
                                                </button>
                                            </div>

                                            {{-- Right side: School Year filter + buttons --}}
                                            <div class="d-flex align-items-center gap-3">

                                                {{-- School Year Filter --}}
                                                <div class="d-flex align-items-center gap-2">
                                                    <select id="school_year_id" name="school_year_id"
                                                        class="form-select form-select-sm w-auto"
                                                        onchange="this.form.submit()">
                                                        <option value="">- School Year -</option>
                                                        @foreach ($schoolYears as $sy)
                                                            <option value="{{ $sy->id }}"
                                                                {{ $sy->id == $selectedSchoolYearId ? 'selected' : '' }}>
                                                                SY {{ $sy->start }} - {{ $sy->end }}
                                                                {{ $sy->is_current ? '(Current)' : '' }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                {{-- Add New --}}
                                                <a href="{{ route('students_registration.create') }}"
                                                    class="btn btn-info">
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
                                                            <a class="dropdown-item"
                                                                href="{{ route('students_registration.export.excel') }}">
                                                                <i class="fa-solid fa-file-excel text-success"></i>
                                                                Excel
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a class="dropdown-item"
                                                                href="{{ route('students_registration.export.pdf') }}">
                                                                <i class="fa-solid fa-file-pdf text-danger"></i> PDF
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a class="dropdown-item"
                                                                href="{{ route('students_registration.export.doc') }}">
                                                                <i class="fa-solid fa-file-word text-primary"></i> Word
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </nav>

                                @if (isset($registrations) && count($registrations) == 0)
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
                                            @foreach ($registrations as $registration)
                                                <tr>
                                                    <td>{{ $registration->RegistrationID }}</td>
                                                    <td>{{ $registration->FirstName }}
                                                        {{ $registration->MiddleName }}
                                                        {{ $registration->LastName }}</td>
                                                    <td>{{ $registration->chosen_strand->Strand_Name }}</td>
                                                    <td>{{ $registration->GradeLevel }}</td>
                                                    <td>
                                                        <button type="button" class="btn btn-info btn-sm text-dark"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#detailsModal{{ $registration->RegistrationID }}">
                                                            <i class="fa-solid fa-eye"></i> View Details
                                                        </button>
                                                    </td>
                                                    <td>
                                                        <a href="{{ route('students_registration.edit', $registration->RegistrationID) }}"
                                                            class="btn btn-outline-primary btn-sm">
                                                            <i class="fa-solid fa-edit"></i> Edit
                                                        </a>

                                                        <form
                                                            action="{{ route('students_registration.destroy', $registration->RegistrationID) }}"
                                                            method="POST" class="d-inline"
                                                            onsubmit="return confirm('Are you sure you want to delete this registration?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit"
                                                                class="btn btn-outline-danger btn-sm">
                                                                <i class="fa-regular fa-trash-can"></i>
                                                                Delete
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>

                                                <!-- Details Modal -->
                                                <div class="modal fade"
                                                    id="detailsModal{{ $registration->RegistrationID }}" tabindex="-1"
                                                    aria-labelledby="detailsModalLabel{{ $registration->RegistrationID }}"
                                                    aria-hidden="true">
                                                    <div class="modal-dialog modal-lg">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title"
                                                                    id="detailsModalLabel{{ $registration->RegistrationID }}">
                                                                    Student Details -
                                                                    {{ $registration->FirstName }}
                                                                    {{ $registration->LastName }}
                                                                </h5>
                                                                <button type="button" class="btn-close"
                                                                    data-bs-dismiss="modal"
                                                                    aria-label="Close"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <form>
                                                                    <!-- Personal Information -->
                                                                    <h6 class="mb-3">Personal Information</h6>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mb-3">
                                                                            <label class="form-label">Date of
                                                                                Birth</label>
                                                                            <input type="text" class="form-control"
                                                                                value="{{ $registration->DOB }}"
                                                                                readonly>
                                                                        </div>
                                                                        <div class="col-md-6 mb-3">
                                                                            <label class="form-label">Gender</label>
                                                                            <input type="text" class="form-control"
                                                                                value="{{ $registration->Gender }}"
                                                                                readonly>
                                                                        </div>
                                                                    </div>
                                                                    <div class="mb-3">
                                                                        <label class="form-label">Address</label>
                                                                        <textarea class="form-control" readonly>{{ $registration->fullAddress() }}</textarea>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mb-3">
                                                                            <label class="form-label">Contact
                                                                                No.</label>
                                                                            <input type="text" class="form-control"
                                                                                value="{{ $registration->ContactNo }}"
                                                                                readonly>
                                                                        </div>
                                                                        <div class="col-md-6 mb-3">
                                                                            <label class="form-label">Email</label>
                                                                            <input type="text" class="form-control"
                                                                                value="{{ $registration->Email }}"
                                                                                readonly>
                                                                        </div>
                                                                    </div>

                                                                    <!-- Parent Information -->
                                                                    <h6 class="mb-3 mt-4">Parent Information</h6>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mb-3">
                                                                            <label class="form-label">Father's
                                                                                Name</label>
                                                                            <input type="text" class="form-control"
                                                                                value="{{ $registration->fatherFullName() }}"
                                                                                readonly>
                                                                        </div>
                                                                        <div class="col-md-6 mb-3">
                                                                            <label class="form-label">Father's
                                                                                Contact</label>
                                                                            <input type="text" class="form-control"
                                                                                value="{{ $registration->FatherContactNo }}"
                                                                                readonly>
                                                                        </div>
                                                                        <div class="col-md-6 mb-3">
                                                                            <label class="form-label">Mother's
                                                                                Name</label>
                                                                            <input type="text" class="form-control"
                                                                                value="{{ $registration->motherFullName() }}"
                                                                                readonly>
                                                                        </div>
                                                                        <div class="col-md-6 mb-3">
                                                                            <label class="form-label">Mother's
                                                                                Contact</label>
                                                                            <input type="text" class="form-control"
                                                                                value="{{ $registration->MotherContactNo }}"
                                                                                readonly>
                                                                        </div>
                                                                    </div>

                                                                    <!-- Academic Information -->
                                                                    <h6 class="mb-3 mt-4">Academic Information</h6>
                                                                    <div class="row">
                                                                        <div class="col-md-6 mb-3">
                                                                            <label class="form-label">Strand</label>
                                                                            <input type="text" class="form-control"
                                                                                value="{{ $registration->chosen_strand->Strand_Name }}"
                                                                                readonly>
                                                                        </div>
                                                                        <div class="col-md-6 mb-3">
                                                                            <label class="form-label">Grade
                                                                                Level</label>
                                                                            <input type="text" class="form-control"
                                                                                value="{{ $registration->GradeLevel }}"
                                                                                readonly>
                                                                        </div>
                                                                    </div>

                                                                    <!-- Application Status -->
                                                                    <h6 class="mb-3 mt-4">Application Status</h6>
                                                                    <div class="row">
                                                                        <div class="col-md-4 mb-3">
                                                                            <label class="form-label">Status</label>
                                                                            <input type="text" class="form-control"
                                                                                value="{{ $registration->current_status }}"
                                                                                readonly>
                                                                        </div>
                                                                        <div class="col-md-4 mb-3">
                                                                            <label class="form-label">Application
                                                                                Date</label>
                                                                            <input type="text" class="form-control"
                                                                                value="{{ $registration->application_date }}"
                                                                                readonly>
                                                                        </div>
                                                                        <div class="col-md-4 mb-3">
                                                                            <label class="form-label">Approved
                                                                                Date</label>
                                                                            <input type="text" class="form-control"
                                                                                value="{{ $registration->approved_date }}"
                                                                                readonly>
                                                                        </div>
                                                                    </div>

                                                                    <!-- Uploaded Files -->
                                                                    @if ($registration->Form138)
                                                                        <h6 class="mb-3 mt-4">Form 138</h6>
                                                                        <img src="{{ Storage::temporaryUrl($registration->Form138, now()->addMinutes(10)) }}"
                                                                            class="img-fluid mb-3" alt="Form 138">
                                                                    @endif
                                                                    @if ($registration->PSA)
                                                                        <h6 class="mb-3 mt-4">PSA</h6>
                                                                        <img src="{{ Storage::temporaryUrl($registration->PSA, now()->addMinutes(10)) }}"
                                                                            class="img-fluid mb-3" alt="PSA">
                                                                    @endif
                                                                </form>
                                                            </div>

                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary"
                                                                    data-bs-dismiss="modal">Close</button>

                                                                @if ($registration->current_status !== 'Approved')
                                                                    <form
                                                                        action="{{ route('students_registration.update', $registration->RegistrationID) }}"
                                                                        method="POST" class="d-inline">
                                                                        @csrf
                                                                        @method('PUT')
                                                                        <input type="hidden" name="current_status"
                                                                            value="Approved">
                                                                        <button type="submit"
                                                                            class="btn btn-success">
                                                                            <i class="fa-solid fa-check"></i>
                                                                            Approve
                                                                        </button>
                                                                    </form>

                                                                    <form
                                                                        action="{{ route('students_registration.update', $registration->RegistrationID) }}"
                                                                        method="POST" class="d-inline">
                                                                        @csrf
                                                                        @method('PUT')
                                                                        <input type="hidden" name="current_status"
                                                                            value="Rejected">
                                                                        <button type="submit" class="btn btn-danger">
                                                                            <i class="fa-solid fa-xmark"></i>
                                                                            Reject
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
