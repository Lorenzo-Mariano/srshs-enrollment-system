<html lang="en" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Schedule</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha2/dist/css/bootstrap.min.css?v=2">
    <script src="https://kit.fontawesome.com/ae360af17e.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/student-schedule.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="icon" type="image/png" href="{{ asset('images/Um logo.png') }}">
</head>

<body>
    <div class="wrapper">
        @include('layouts.sidebar')
        <div class="main">
            @include('layouts.navbar')
            <main class="content">
                <div class="container-custom">
                    <div class="schedule-card">
                        <div class="schedule-card__header">
                            @php
                                $dayOrder = [
                                    'Monday',
                                    'Tuesday',
                                    'Wednesday',
                                    'Thursday',
                                    'Friday',
                                    'Saturday',
                                    'Sunday',
                                ];
                                $presentDays = $schedules->pluck('Day')->unique()->values()->all();
                                $days = collect($dayOrder)
                                    ->filter(function ($d) use ($presentDays) {
                                        return in_array($d, $presentDays);
                                    })
                                    ->values();
                            @endphp
                            <div>
                                <h5 class="schedule-card__title">Schedule Details</h5>
                                @if (isset($student->section->Section_Name))
                                    <small>Class schedule for section {{ $student->section->Section_Name }} </small>
                                @else
                                    <small>Section not yet assigned.</small>
                                @endif
                            </div>
                            <div class="ms-auto">
                                <label for="dayFilter" class="form-label visually-hidden">Filter by day</label>
                                <select id="dayFilter" class="form-select form-select-sm">
                                    <option value="All">All days</option>
                                    @foreach ($days as $day)
                                        <option value="{{ $day }}">{{ $day }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="schedule-card__body">
                            @if (session('success'))
                                <div class="msg">
                                    <div class="alert-success">
                                        {{ session('success') }}
                                    </div>
                                </div>
                            @endif

                            @if (count($schedules) == 0)
                                <div class="msg">
                                    <div class="alert-info">
                                        No schedules have been assigned yet.
                                    </div>
                                </div>
                            @else
                                <div class="table-wrap">
                                    <table class="schedule-table" role="table" aria-label="Schedule table">
                                        <thead>
                                            <tr>
                                                <th scope="col">Day</th>
                                                <th scope="col">Time</th>
                                                <th scope="col">Subject</th>
                                                <th scope="col">Teacher</th>
                                                <th scope="col">Room</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($schedules->sortBy(function ($s) use ($dayOrder) {
        $idx = array_search($s->Day, $dayOrder);
        $idx = $idx === false ? 999 : $idx;
        return sprintf('%03d %s', $idx, date('H:i', strtotime($s->Start_Time)));
    }) as $schedule)
                                                <tr data-day="{{ $schedule->Day }}"
                                                    data-start="{{ strtotime($schedule->Start_Time) }}">
                                                    <td>{{ $schedule->Day }}</td>
                                                    <td>
                                                        {{ date('h:i A', strtotime($schedule->Start_Time)) }} -
                                                        {{ date('h:i A', strtotime($schedule->End_Time)) }}
                                                    </td>
                                                    <td>
                                                        {{ $schedule->subject->name ?? 'N/A' }}
                                                        <small
                                                            class="muted">{{ $schedule->subject->description ?? '' }}</small>
                                                    </td>
                                                    <td>
                                                        @if ($schedule->teacher)
                                                            {{ $schedule->teacher->FirstName }}
                                                            {{ $schedule->teacher->LastName }}
                                                        @else
                                                            N/A
                                                        @endif
                                                    </td>
                                                    <td>{{ $schedule->room->Room_Number ?? 'N/A' }}</td>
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

            @include('layouts.footer')
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/script.js') }}"></script>
    <script src="{{ asset('js/student/schedule.js') }}"></script>
</body>

</html>
