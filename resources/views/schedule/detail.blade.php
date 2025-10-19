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

    .cell-content,
    .empty-cell {
        cursor: pointer;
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
                                <td class="schedule-cell" data-day="{{ $day }}" data-time="{{ $time }}">
                                    @if ($daySchedules[$day]->isNotEmpty())
                                        @foreach ($daySchedules[$day] as $entry)
                                            <div class="cell-content" data-id="{{ $entry->ScheduleID }}"
                                                data-subjectid="{{ $entry->SubjectID }}"
                                                data-teacherid="{{ $entry->TeacherID }}"
                                                data-sectionid="{{ $entry->SectionID }}" data-roomid="{{ $entry->RoomID }}"
                                                style="cursor: pointer;">
                                                <strong>{{ $entry->subject->name }}</strong><br>
                                                <span>{{ $entry->section->Section_Name ?? '' }}</span><br>
                                                <span>{{ $entry->teacher->LastName ?? '' }}</span><br>
                                                <span>Room: {{ $entry->room->Room_Number ?? '—' }}</span>
                                            </div>


                                            <hr style="margin: 0.2rem 0;">
                                        @endforeach
                                    @else
                                        <div class="empty-cell text-muted" style="cursor: pointer;">
                                            + Add
                                        </div>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
<x-schedule-modal />

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const scheduleModal = new bootstrap.Modal(document.getElementById('scheduleModal'));
            const modalLabel = document.getElementById('scheduleModalLabel');
            const modalDay = document.getElementById('modalDay');
            const modalTime = document.getElementById('modalTime');
            const scheduleIdInput = document.getElementById('ScheduleID');

            document.querySelectorAll('.schedule-cell').forEach(cell => {
                cell.addEventListener('click', function() {
                    const day = this.dataset.day;
                    const time = this.dataset.time;
                    const entry = this.querySelector('.cell-content');

                    // Set title
                    modalLabel.textContent = 'Schedule Details';

                    // Fill known info
                    modalDay.value = day;
                    modalTime.value = time;

                    // If the cell has a schedule entry, fill form fields
                    if (entry) {
                        scheduleIdInput.value = entry.dataset.id || '';
                        document.getElementById('subjectSelect').value = entry.dataset.subjectid ||
                            '';
                        document.getElementById('teacherSelect').value = entry.dataset.teacherid ||
                            '';
                        document.getElementById('sectionSelect').value = entry.dataset.sectionid ||
                            '';
                        document.getElementById('roomSelect').value = entry.dataset.roomid || '';
                    } else {
                        // Clear if empty cell
                        scheduleIdInput.value = '';
                        document.getElementById('scheduleForm').reset();
                    }

                    scheduleModal.show();
                });
            });
        });
    </script>
@endpush
