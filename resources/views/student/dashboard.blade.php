<!DOCTYPE html>
<html lang="en" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SRSHS Student Dashboard</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <!-- Font Awesome -->
    <script src="https://kit.fontawesome.com/ae360af17e.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="icon" href="{{ asset('images/logos/logos.png') }}" type="image/png">
</head>

<body>
    <div class="wrapper">
        @include('layouts.sidebar')

        <div class="main">
            @include('layouts.navbar')

            <main class="content px-3 py-4">
                <div class="container-fluid">
                    <div class="mb-4">
                        <h3 class="fw-bold">Student Dashboard</h3>
                    </div>

                    <div class="row mt-3">
                        <div class="col-md-4">
                            <div class="card shadow-sm border-0 h-100"
                                onclick="window.location='{{ route('student.enrollment-status') }}'">
                                <div class="card-body text-center">
                                    <i class="fa-solid fa-clipboard-check fa-2x text-primary mb-2"></i>
                                    <h5 class="card-title fw-bold">Enrollment Status</h5>
                                    <p class="h5 text-muted">{{ $student->registration->current_status ?? 'No submission' }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="card shadow-sm border-0 h-100" style="cursor:pointer"
                                 onclick="window.location='{{ route('student.subjects') }}'">
                                <div class="card-body text-center">
                                    <i class="fa-solid fa-book fa-2x text-success mb-2"></i>
                                    <h5 class="card-title fw-bold">My Subjects</h5>
                                    <p class="text-muted">Click to view your subjects</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="card shadow-sm border-0 h-100" style="cursor:pointer"
                                 onclick="window.location='{{ route('student.schedule') }}'">
                                <div class="card-body text-center">
                                    <i class="bi bi-calendar-check fa-2x text-info mb-2"></i>
                                    <h5 class="card-title fw-bold">My Schedule</h5>
                                    <p class="text-muted">Click to view your schedule</p>
                                </div>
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
        </div>
    </div>

    <!-- Bootstrap & Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>
