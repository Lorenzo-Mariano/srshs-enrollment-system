@extends('layouts.app')

@section('title', $title ?? 'Schedule Details')

<style>
    .content .container-fluid {
        background-color: #fff;
    }

    .header h4 {
        font-size: 1.6rem;
        font-weight: 700;
    }

    .schedule-grid {
        width: 100%;
        border-collapse: collapse;
    }

    .schedule-grid th,
    .schedule-grid td {
        border: 1px solid #dee2e6;
        text-align: center;
        vertical-align: top;
        padding: 0.5rem;
        min-width: 120px;
        max-width: 180px;
        word-wrap: break-word;
    }

    .schedule-grid th {
        background-color: #f8f9fa;
        font-weight: 600;
    }

    .time-col {
        background-color: #f1f3f5;
        font-weight: 600;
        width: 80px;
    }

    .cell-content {
        font-size: 0.85rem;
        line-height: 1.2;
    }

    .table-responsive {
        overflow-x: auto;
        max-height: 75vh;
    }
</style>

@section('content')
    <div class="content container-fluid py-4 mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>{{ $title }}</h4>
            <a href="{{ route('schedule.index') }}" class="btn btn-outline-secondary">
                <i class="fa-solid fa-arrow-left me-1"></i> Back to Schedules
            </a>
        </div>

        @php
            $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];

            // Collect all unique start times across schedules
            $timeSlots = $schedules->pluck('Start_Time')->unique()->sort()->values();

            // Build a grid array: $grid[time][day] = array of schedule entries
            $grid = [];
            foreach ($timeSlots as $time) {
                foreach ($days as $day) {
                    $grid[$time][$day] = $schedules->filter(function ($s) use ($time, $day) {
                        return $s->Start_Time == $time && $s->Day == $day;
                    });
                }
            }
        @endphp

        <div class="table-responsive">
            <table class="schedule-grid">
                <thead>
                    <tr>
                        <th>Time</th>
                        @foreach ($days as $day)
                            <th>{{ $day }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($grid as $time => $daySchedules)
                        <tr>
                            <td class="time-col">{{ date('h:i A', strtotime($time)) }}</td>
                            @foreach ($days as $day)
                                <td>
                                    @foreach ($daySchedules[$day] as $entry)
                                        <div class="cell-content">
                                            <strong>{{ $entry->subject->name }}</strong><br>
                                            @if (isset($entry->section))
                                                <span>{{ $entry->section->Section_Name }}</span><br>
                                            @endif
                                            @if (isset($entry->teacher))
                                                <span>{{ $entry->teacher->LastName }}</span><br>
                                            @endif
                                            <span>Room: {{ $entry->room->Room_Number ?? '—' }}</span>
                                        </div>
                                        <hr style="margin: 0.2rem 0;">
                                    @endforeach
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
