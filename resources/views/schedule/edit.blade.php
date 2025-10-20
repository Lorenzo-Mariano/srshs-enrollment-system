<!DOCTYPE html>
<html lang="en" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Schedule</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha2/dist/css/bootstrap.min.css">
    <script src="https://kit.fontawesome.com/ae360af17e.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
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
                        <h4>Edit Schedule</h4>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="card border-0 form-card">
                        <div class="card-header">
                            <h5 class="card-title">Update Schedule Information</h5>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('schedule.update', $schedule->ScheduleID) }}" method="POST"
                                class="row g-3">
                                @csrf
                                @method('PUT')

                                <!-- Day -->
                                <div class="col-md-4">
                                    <label class="form-label" for="Day">Day</label>
                                    <select name="Day" class="form-select" required>
                                        <option value="">Select a Day</option>
                                        @foreach (['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'] as $day)
                                            <option value="{{ $day }}"
                                                {{ old('Day', $schedule->Day) == $day ? 'selected' : '' }}>
                                                {{ $day }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Start Time -->
                                <div class="col-md-4">
                                    <label class="form-label" for="Start_Time">Start Time</label>
                                    <input type="time" name="Start_Time" class="form-control"
                                        value="{{ old('Start_Time', date('H:i', strtotime($schedule->Start_Time))) }}"
                                        required>
                                </div>

                                <!-- End Time -->
                                <div class="col-md-4">
                                    <label class="form-label" for="End_Time">End Time</label>
                                    <input type="time" name="End_Time" class="form-control"
                                        value="{{ old('End_Time', date('H:i', strtotime($schedule->End_Time))) }}"
                                        required>
                                </div>

                                <!-- Section -->
                                <div class="col-md-4">
                                    <label class="form-label" for="SectionID">Section</label>
                                    <select class="form-select" name="SectionID" required>
                                        <option value="">Select a Section</option>
                                        @foreach ($sections as $section)
                                            <option value="{{ $section->SectionID }}"
                                                {{ old('SectionID', $schedule->SectionID) == $section->SectionID ? 'selected' : '' }}>
                                                {{ $section->Section_Name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Subject -->
                                <div class="col-md-4">
                                    <label class="form-label" for="SubjectID">Subject</label>
                                    <select class="form-select" name="SubjectID" required
                                        data-selected="{{ old('SubjectID', $schedule->SubjectID) }}">
                                        <option value="">Select a Subject</option>
                                        @foreach ($subjects as $subject)
                                            <option value="{{ $subject->SubjectID }}"
                                                {{ old('SubjectID', $schedule->SubjectID) == $subject->SubjectID ? 'selected' : '' }}>
                                                {{ $subject->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Teacher -->
                                <div class="col-md-4">
                                    <label class="form-label" for="TeacherID">Teacher</label>
                                    <select class="form-select" name="TeacherID" required
                                        data-selected="{{ old('TeacherID', $schedule->TeacherID) }}">
                                        <option value="">Select a Teacher</option>
                                        @foreach ($teachers as $teacher)
                                            <option value="{{ $teacher->TeacherID }}"
                                                {{ old('TeacherID', $schedule->TeacherID) == $teacher->TeacherID ? 'selected' : '' }}>
                                                {{ $teacher->FirstName }} {{ $teacher->LastName }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Room -->
                                <div class="col-md-4">
                                    <label class="form-label" for="RoomID">Room</label>
                                    <select class="form-select" name="RoomID" required
                                        data-selected="{{ old('RoomID', $schedule->RoomID) }}">
                                        <option value="">Select a Room</option>
                                        @foreach ($rooms as $room)
                                            <option value="{{ $room->RoomID }}"
                                                {{ old('RoomID', $schedule->RoomID) == $room->RoomID ? 'selected' : '' }}>
                                                {{ $room->Room_Number }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-12">
                                    <button type="submit" class="btn btn-outline-success">Update Schedule</button>
                                    <a href="{{ route('schedule.index') }}"
                                        class="btn btn-outline-secondary">Cancel</a>
                                </div>
                            </form>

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

    <script src="{{ asset('js/schedule.js') }}"></script>
</body>

</html>
