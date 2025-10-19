@extends('layouts.app')

@section('title', 'Schedules Overview')

<style>
    .header {
        background-color: #fff;
    }

    .header h4 {
        font-size: 1.6rem;
        /* bigger main title */
        font-weight: 700;
    }

    .header h5 {
        font-size: 1.3rem;
        /* slightly larger subheading */
        font-weight: 600;
    }

    table th {
        background-color: #f8f9fa;
        font-weight: 600;
    }

    table td,
    table th {
        vertical-align: middle;
    }
</style>

@section('content')
    <div class="header container-fluid py-4 mt-6">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4>Schedules Overview</h4>

            <div class="btn-group">
                <a href="{{ route('schedule.index') }}" class="btn btn-outline-secondary">All Schedules</a>
                <button class="btn btn-primary" id="viewByTeachersBtn">View by Teachers</button>
                <button class="btn btn-primary" id="viewBySectionsBtn">View by Sections</button>
            </div>
        </div>

        {{-- Teachers Table --}}
        <div id="teacherList" class="mt-3">
            <h5 class="mb-3">Teachers</h5>
            <div class="table-responsive" style="max-height: 65vh; overflow-y: auto;">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Specialization</th>
                            <th>Email</th>
                            <th>Contact</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($teachers as $index => $teacher)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $teacher->LastName }}, {{ $teacher->FirstName }}</td>
                                <td>{{ $teacher->specialization }}</td>
                                <td>{{ $teacher->Email ?? '—' }}</td>
                                <td>{{ $teacher->Contact_Number ?? '—' }}</td>
                                <td>
                                    <a href="{{ route('schedule.teacher', $teacher->TeacherID) }}"
                                        class="btn btn-sm btn-outline-primary">
                                        <i class="fa-solid fa-calendar-days me-1"></i> View Schedule
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">No teachers found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Sections Table --}}
        <div id="sectionList" class="mt-3 d-none">
            <h5 class="mb-3">Sections</h5>
            <div class="table-responsive" style="max-height: 65vh; overflow-y: auto;">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Section Name</th>
                            <th>Strand</th>
                            <th>Adviser</th>
                            <th>Enrolled Students</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($sections as $index => $section)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $section->Section_Name }}</td>
                                <td>{{ $section->strand->Strand_Name ?? 'No Strand' }}</td>
                                <td>{{ $section->adviser->LastName ?? '—' }}, {{ $section->adviser->FirstName ?? '' }}
                                </td>
                                <td>{{ $section->students_count ?? '—' }}</td>
                                <td>
                                    <a href="{{ route('schedule.section', $section->SectionID) }}"
                                        class="btn btn-sm btn-outline-primary">
                                        <i class="fa-solid fa-calendar-days me-1"></i> View Schedule
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">No sections found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>


        <script>
            const teachersBtn = document.getElementById('viewByTeachersBtn');
            const sectionsBtn = document.getElementById('viewBySectionsBtn');
            const teacherList = document.getElementById('teacherList');
            const sectionList = document.getElementById('sectionList');

            teachersBtn.addEventListener('click', () => {
                teacherList.classList.remove('d-none');
                sectionList.classList.add('d-none');
            });

            sectionsBtn.addEventListener('click', () => {
                sectionList.classList.remove('d-none');
                teacherList.classList.add('d-none');
            });
        </script>
    @endsection
