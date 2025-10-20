<!-- Notes: -->
<!-- We should fill in the form's fields if the cell we clicked has those details. -->
<!-- If viewing from teacher's side, we automatically know the teacher id. -->
<!-- If viewing from the section side, we know SectionID. -->
<!-- Empty cell or not, we also know the day, start and end times. -->
<!-- We know the day and start time by where it is on the grid, and each class always lasts one hour. -->
<!-- The only things to fill are the teacher / section, subject, section and room. -->
<!-- We need to dynamically filter down the options as we enter details. -->
<!-- When viewing this modal, the URL is something like one of these: -->
<!--   http://localhost:8000/admin/schedule/section/4 -->
<!-- Above means the grid is showing the classes that will be taught in the section. -->
<!--   http://localhost:8000/admin/schedule/teacher/3 -->
<!-- Above means that we grid is showing the classes that will be taught by the teacher. -->

<div class="modal fade" id="scheduleModal" tabindex="-1" aria-labelledby="scheduleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form id="scheduleForm" method="POST" action="{{ route('schedule.store') }}">
                @csrf
                <input type="hidden" name="_method" value="POST">
                <input type="hidden" name="ScheduleID" id="ScheduleID">

                <div class="modal-header">
                    <h5 class="modal-title" id="scheduleModalLabel">Create Schedule</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col">
                            <label class="form-label">Day</label>
                            <input type="text" name="Day" id="modalDay" class="form-control" readonly>
                        </div>
                        <div class="col">
                            <label class="form-label">Start Time</label>
                            <input type="text" name="Start_Time" id="modalTime" class="form-control" readonly>
                        </div>
                        <div class="col">
                            <label class="form-label">End Time</label>
                            <input type="text" name="End_Time" id="modalTime" class="form-control" readonly>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Subject</label>
                        <select name="SubjectID" id="subjectSelect" class="form-select" required>
                            <option value="">Select Subject</option>
                            @foreach ($subjects as $subject)
                                <option value="{{ $subject->SubjectID }}">{{ $subject->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Teacher</label>
                        <select name="TeacherID" id="teacherSelect" class="form-select" required>
                            <option value="">Select Teacher</option>
                            @foreach ($teachers as $teacher)
                                <option value="{{ $teacher->TeacherID }}">{{ $teacher->LastName }},
                                    {{ $teacher->FirstName }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Section</label>
                        <select name="SectionID" id="sectionSelect" class="form-select" required>
                            <option value="">Select Section</option>
                            @foreach ($sections as $section)
                                <option value="{{ $section->SectionID }}">{{ $section->Section_Name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Room</label>
                        <select name="RoomID" id="roomSelect" class="form-select" required>
                            <option value="">Select Room</option>
                            @foreach ($rooms as $room)
                                <option value="{{ $room->RoomID }}">{{ $room->Room_Number }}</option>
                            @endforeach
                        </select>
                    </div>


                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
