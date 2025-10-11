<!DOCTYPE html>
<html lang="en" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student List</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha2/dist/css/bootstrap.min.css?v=2">
    <script src="https://kit.fontawesome.com/ae360af17e.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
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
                        <h4>Students List</h4>
                    </div>
                    <div class="row">
                    </div>
                    <!-- Table Element -->
                    <div class="card border-0">
                        <div class="card-header">
                            <h5 class="card-title">
                            </h5>
                            <h6 class="card-subtitle text-muted">
                                <nav class="navbar bg-body-light">
                                    <div class="container-fluid">
                                        <form class="d-flex justify-content-between align-items-center w-100"
                                            role="search" method="GET" action="{{ route('students.index') }}">
                                            <div class="d-flex">
                                                <input class="form-control me-2" type="search" name="search"
                                                    placeholder="Search by Student ID" aria-label="Search"
                                                    value="{{ request('search') }}">
                                                <button class="btn btn-outline-success" type="submit">
                                                    <i class="fa-solid fa-magnifying-glass"></i>
                                                </button>
                                            </div>
                                            <a href="{{ route('students.create') }}" class="btn btn-info">
                                                <i class="fa-solid fa-plus"></i>Add Student
                                            </a>
                                        </form>
                                    </div>
                                </nav>
                                @if (isset($students) && count($students) == 0)
                                    <div class="alert alert-danger m-2" style="width: 170px">
                                        No results found.
                                    </div>
                                @endif
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Student ID</th>
                                            <th>Student Name</th>
                                            <th>Contact No</th>
                                            <th>Grade Level</th>
                                            <th>Strand</th>
                                            <th>Section</th>
                                            <th>Details</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($students as $student)
                                            <tr>
                                                <td>{{ $student->StudentID }}</td>
                                                <td>
                                                    {{ $student->registration->FirstName }}
                                                    {{ $student->registration->MiddleName }}
                                                    {{ $student->registration->LastName }}
                                                </td>
                                                <td>{{ $student->ContactNo }}</td>
                                                <td>{{ $student->GradeLevel }}</td>
                                                <td>{{ $student->strand->Strand_Name }}</td>
                                                <td>{{ $student->section ? $student->section->Section_Name : 'None' }}
                                                </td>
                                                <td>
                                                    <button type="button" class="btn btn-info btn-sm"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#detailsModal{{ $student->StudentID }}">
                                                        <i class="fa-solid fa-eye"></i> View Details
                                                    </button>
                                                </td>
                                                <td>
                                                    <a href="{{ route('students.edit', $student->StudentID) }}"
                                                        class="btn btn-outline-primary btn-sm">
                                                        <i class="fa-solid fa-edit"></i> Edit
                                                    </a>

                                                    <form action="{{ route('students.destroy', $student->StudentID) }}"
                                                        method="POST" style="display:inline;"
                                                        onsubmit="return confirm('Are you sure you want to delete this student?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-outline-danger btn-sm">
                                                            <i class="fa-regular fa-trash-can"></i> Delete
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>

                                            <!-- Details Modal -->
                                            <div class="modal fade" id="detailsModal{{ $student->StudentID }}"
                                                tabindex="-1"
                                                aria-labelledby="detailsModalLabel{{ $student->StudentID }}"
                                                aria-hidden="true">
                                                <div class="modal-dialog modal-lg">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title"
                                                                id="detailsModalLabel{{ $student->StudentID }}">
                                                                Student Details -
                                                                {{ $student->registration->FirstName }}
                                                                {{ $student->registration->LastName }}
                                                            </h5>
                                                            <button type="button" class="btn-close"
                                                                data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>

                                                        <div class="modal-body">
                                                            <form>
                                                                <div class="row">
                                                                    <!-- Personal Information -->
                                                                    <div class="col-md-6">
                                                                        <h6 class="fw-bold mb-3">Personal Information
                                                                        </h6>
                                                                        <div class="mb-3">
                                                                            <label class="form-label">Student ID</label>
                                                                            <input type="text" class="form-control"
                                                                                value="{{ $student->StudentID }}"
                                                                                readonly>
                                                                        </div>
                                                                        <div class="mb-3">
                                                                            <label class="form-label">Full Name</label>
                                                                            <input type="text" class="form-control"
                                                                                value="{{ $student->registration->FirstName }} {{ $student->registration->MiddleName }} {{ $student->registration->LastName }}"
                                                                                readonly>
                                                                        </div>
                                                                        <div class="mb-3">
                                                                            <label class="form-label">Date of
                                                                                Birth</label>
                                                                            <input type="text" class="form-control"
                                                                                value="{{ $student->DOB }}" readonly>
                                                                        </div>
                                                                        <div class="mb-3">
                                                                            <label class="form-label">Gender</label>
                                                                            <input type="text" class="form-control"
                                                                                value="{{ $student->Gender }}"
                                                                                readonly>
                                                                        </div>
                                                                        <div class="mb-3">
                                                                            <label class="form-label">Address</label>
                                                                            <textarea class="form-control" rows="2" readonly>{{ $student->Address }}</textarea>
                                                                        </div>
                                                                        <div class="mb-3">
                                                                            <label class="form-label">Contact
                                                                                No.</label>
                                                                            <input type="text" class="form-control"
                                                                                value="{{ $student->ContactNo }}"
                                                                                readonly>
                                                                        </div>
                                                                        <div class="mb-3">
                                                                            <label class="form-label">Email</label>
                                                                            <input type="text" class="form-control"
                                                                                value="{{ $student->Email }}"
                                                                                readonly>
                                                                        </div>
                                                                    </div>

                                                                    <!-- Academic Information -->
                                                                    <div class="col-md-6">
                                                                        <h6 class="fw-bold mb-3">Academic Information
                                                                        </h6>
                                                                        <div class="mb-3">
                                                                            <label class="form-label">Grade
                                                                                Level</label>
                                                                            <input type="text" class="form-control"
                                                                                value="{{ $student->GradeLevel }}"
                                                                                readonly>
                                                                        </div>
                                                                        <div class="mb-3">
                                                                            <label class="form-label">Strand</label>
                                                                            <input type="text" class="form-control"
                                                                                value="{{ $student->strand->Strand_Name }}"
                                                                                readonly>
                                                                        </div>
                                                                        <div class="mb-3">
                                                                            <label class="form-label">Section</label>
                                                                            <input type="text" class="form-control"
                                                                                value="{{ $student->section ? $student->section->Section_Name : 'None' }}"
                                                                                readonly>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </div>

                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary"
                                                                data-bs-dismiss="modal">Close</button>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </main>

            <div class="d-flex justify-content-center mt-4">
                {{ $students->appends(['search' => request('search')])->links() }}
            </div>

            <a href="#" class="theme-toggle">
                <i class="fa-regular fa-moon"></i>
                <i class="fa-regular fa-sun"></i>
            </a>
            <!-- Footer -->
            @include('layouts.footer')
            <!-- Footer -->
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/script.js') }}"></script>
</body>

</html>
