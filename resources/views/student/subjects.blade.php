<html lang="en" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Subjects</title>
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
                <div class="container-fluid">
                    <div class="mb-3">
                        <h4>My Subjects</h4>
                        <!-- <p>Current Semester: <span class="badge bg-primary">{{ $currentSemester }}</span></p> -->
                    </div>
                    <div class="row">
                    </div>
                    <!-- Table Element -->
                    <div class="card border-0">
                        <div class="card-header">
                            <nav class="navbar bg-body-light">
                                <div class="container-fluid">
                                    <div class="d-flex justify-content-between align-items-center w-100">
                                        <h6>
                                            {{ optional($student->registration)->FirstName ?? '' }}
                                            {{ optional($student->registration)->LastName ?? '' }}
                                            - {{ $student->GradeLevel ?? '' }}
                                        </h6>
                                        <h6>Strand: {{ optional($student->strand)->Strand_Name ?? 'N/A' }}</h6>
                                    </div>
                                </div>
                            </nav>
                        </div>

                        <div class="card-body">
                            @if(session('success'))
                                <div class="alert alert-success">
                                    {{ session('success') }}
                                </div>
                            @endif

                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Subject ID</th>
                                            <th>Subject</th>
                                            <th>Description</th>
                                            <th>Semester</th>
                                            <th>School Year</th>
                                            <th>Grade Level</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if(isset($subjects) && count($subjects) > 0)
                                            @foreach($subjects as $subject)
                                                <tr>
                                                    <td>{{ $subject->SubjectID }}</td>
                                                    <td>{{ $subject->name }}</td>
                                                    <td>{{ $subject->description }}</td>
                                                    <td>{{ $subject->Semester }}</td>
                                                    <td>{{ $subject->School_Year }}</td>
                                                    <td>{{ $subject->Grade_Level }}</td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="6" class="text-center">No subjects found for the current semester.</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/script.js') }}"></script>
</body>

</html>
