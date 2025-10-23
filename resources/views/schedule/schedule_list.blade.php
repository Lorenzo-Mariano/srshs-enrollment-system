<!DOCTYPE html>
<html lang="en" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Schedule List</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha2/dist/css/bootstrap.min.css?v=2">
    <script src="https://kit.fontawesome.com/ae360af17e.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="icon" type="image/png" href="{{ asset('images/Um logo.png') }}">
    <style>
        .card {
            min-height: 600px;
        }

        .card-body {
            height: 100%;
            overflow: unset;
        }

        .table-responsive {
            overflow-y: unset;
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
                    <div class="mb-3 mt-3">
                        <h4>Schedule List</h4>
                    </div>
                    <!-- White Container -->
                    <div class="card border-0 shadow-sm" style="min-height: calc(100vh - 220px);">
                        <!-- Header -->
                        <div class="card-header py-3">
                            <nav class="navbar bg-body-light">
                                <div class="container-fluid">
                                    <form class="d-flex justify-content-between align-items-center w-100" role="search"
                                        method="GET" action="{{ route('schedule.index') }}">
                                        <div class="d-flex flex-wrap gap-2 align-items-center">
                                            <div class="d-flex">
                                                <input class="form-control me-2" type="search" name="search"
                                                    placeholder="Search by Subject" aria-label="Search"
                                                    value="{{ request('search') }}">
                                                <button class="btn btn-outline-success" type="submit">
                                                    <i class="fa-solid fa-magnifying-glass"></i>
                                                </button>
                                            </div>
                                            <div class="d-flex align-items-center">
                                                <select name="day" class="form-select me-2"
                                                    onchange="this.form.submit()">
                                                    <option value="">All Days</option>
                                                    @foreach ($days as $day)
                                                        <option value="{{ $day }}"
                                                            {{ request('day') == $day ? 'selected' : '' }}>
                                                            {{ $day }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="d-flex align-items-center">
                                                <select name="teacher" class="form-select me-2"
                                                    onchange="this.form.submit()">
                                                    <option value="">All Teachers</option>
                                                    @foreach ($teachers as $teacher)
                                                        <option value="{{ $teacher->TeacherID }}"
                                                            {{ request('teacher') == $teacher->TeacherID ? 'selected' : '' }}>
                                                            {{ $teacher->LastName }}, {{ $teacher->FirstName }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="d-flex align-items-center">
                                                <select name="section" class="form-select me-2"
                                                    onchange="this.form.submit()">
                                                    <option value="">All Sections</option>
                                                    @foreach ($sections as $section)
                                                        <option value="{{ $section->SectionID }}"
                                                            {{ request('section') == $section->SectionID ? 'selected' : '' }}>
                                                            {{ $section->Section_Name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="d-flex align-items-center">
                                                <select name="room" class="form-select me-2"
                                                    onchange="this.form.submit()">
                                                    <option value="">All Rooms</option>
                                                    @foreach ($rooms as $room)
                                                        <option value="{{ $room->RoomID }}"
                                                            {{ request('room') == $room->RoomID ? 'selected' : '' }}>
                                                            {{ $room->Room_Number }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>


                                            <div class="d-flex align-items-center">
                                                <select name="school_year_id" id="school_year_id"
                                                    class="form-select me-2" onchange="this.form.submit()">
                                                    <option value="">All Years</option>
                                                    @foreach ($schoolYears as $sy)
                                                        <option value="{{ $sy->id }}"
                                                            {{ request('school_year_id') == $sy->id ? 'selected' : '' }}>
                                                            SY {{ $sy->start }} - {{ $sy->end }}
                                                            {{ $sy->is_current ? '(Current)' : '' }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                        </div>
                                        <a href="{{ route('schedule.create') }}" class="btn btn-info">
                                            <i class="fa-solid fa-plus"></i>Add Schedule
                                        </a>
                                    </form>
                                </div>
                            </nav>
                            @if (isset($schedules) && count($schedules) == 0)
                                <div class="alert alert-danger m-2" style="width: 170px">
                                    No results found.
                                </div>
                            @endif
                        </div>

                        <div class="card-body">
                            @if (session('success'))
                                <div class="alert alert-success">
                                    {{ session('success') }}
                                </div>
                            @endif

                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Schedule ID</th>
                                            <th>Room</th>
                                            <th>Teacher</th>
                                            <th>Subject</th>
                                            <th>Section</th>
                                            <th>Day</th>
                                            <th>Time</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($schedules as $schedule)
                                            <tr>
                                                <td>{{ $schedule->ScheduleID }}</td>
                                                <td>{{ $schedule->room->Room_Number }}</td>
                                                <td>{{ $schedule->teacher->FirstName }}
                                                    {{ $schedule->teacher->LastName }}</td>
                                                <td>{{ $schedule->subject->name }}</td>
                                                <td>{{ $schedule->section->Section_Name }}</td>
                                                <td>{{ $schedule->Day }}</td>
                                                <td>{{ date('h:i A', strtotime($schedule->Start_Time)) }} -
                                                    {{ date('h:i A', strtotime($schedule->End_Time)) }}</td>
                                                <td>
                                                    <a href="{{ route('schedule.edit', $schedule->ScheduleID) }}"
                                                        class="btn btn-outline-primary btn-sm">
                                                        <i class="fa-solid fa-pen"></i> Edit
                                                    </a>
                                                    <form
                                                        action="{{ route('schedule.destroy', $schedule->ScheduleID) }}"
                                                        method="POST" style="display:inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="button" class="btn btn-outline-danger btn-sm"
                                                            onclick="showDeleteConfirmation({{ $schedule->ScheduleID }})">
                                                            <i class="fa-regular fa-trash-can"></i> Delete
                                                        </button>

                                                        <div class="toast position-fixed top-0 start-50 translate-middle-x"
                                                            style="z-index: 1000;"
                                                            id="deleteToast{{ $schedule->ScheduleID }}" role="alert"
                                                            aria-live="assertive" aria-atomic="true">
                                                            <div class="toast-body">
                                                                Are you sure you want to delete this Schedule?
                                                                <div class="mt-2 pt-2 border-top">
                                                                    <button type="submit"
                                                                        class="btn btn-danger btn-sm">Delete</button>
                                                                    <button type="button"
                                                                        class="btn btn-secondary btn-sm"
                                                                        data-bs-dismiss="toast">Cancel</button>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <script>
                                                            function showDeleteConfirmation(id) {
                                                                const toast = new bootstrap.Toast(document.getElementById('deleteToast' + id));
                                                                toast.show();
                                                            }
                                                        </script>

                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </main>

            <div class="d-flex justify-content-center mt-4">
                {{ $schedules->appends(request()->only(['search', 'day', 'teacher', 'room', 'section']))->links() }}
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
