<html lang="en" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Schedule</title>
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
                        <h4>My Class Schedule</h4>
                    </div>

                    <!-- Student Info Card -->
                    <div class="card mb-4 border-0">
                        <div class="card-body">
                            <h5 class="card-title">Student Information</h5>
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong>Name:</strong>
                                        {{ $student->registration->FirstName ?? 'N/A' }}
                                        {{ $student->registration->LastName ?? '' }}
                                    </p>
                                    <p><strong>ID Number:</strong> {{ $student->StudentID ?? 'N/A' }}</p>
                                    <p><strong>Grade Level:</strong> {{ $student->GradeLevel ?? 'N/A' }}</p>
                                    <p><strong>Section:</strong> {{ $student->section->Section_Name ?? 'Not assigned' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Table Element -->
                    <div class="card border-0">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Schedule Details</h5>
                        </div>

                        <div class="card-body">
                            @if(session('success'))
                                <div class="alert alert-success">
                                    {{ session('success') }}
                                </div>
                            @endif

                            @if(count($schedules) == 0)
                                <div class="alert alert-info">
                                    No schedules have been assigned yet.
                                </div>
                            @else
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>Day</th>
                                                <th>Time</th>
                                                <th>Subject</th>
                                                <th>Teacher</th>
                                                <th>Room</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($schedules as $schedule)
                                                <tr>
                                                    <td>{{ $schedule->DayOfWeek }}</td>
                                                    <td>{{ date('h:i A', strtotime($schedule->StartTime)) }} - {{ date('h:i A', strtotime($schedule->EndTime)) }}</td>
                                                    <td>
                                                        {{ $schedule->subject->name ?? 'N/A' }}
                                                        <small class="text-muted d-block">{{ $schedule->subject->description ?? '' }}</small>
                                                    </td>
                                                    <td>
                                                        @if($schedule->teacher)
                                                            {{ $schedule->teacher->first_name }} {{ $schedule->teacher->last_name }}
                                                        @else
                                                            N/A
                                                        @endif
                                                    </td>
                                                    <td>{{ $schedule->room->RoomNumber ?? 'N/A' }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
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
            <!-- Footer -->
            @include('layouts.footer')
            <!-- Footer -->
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/script.js') }}"></script>
</body>

</html>
