document.addEventListener("DOMContentLoaded", () => {
    const dayInput = document.querySelector('select[name="Day"]');
    const startTimeInput = document.querySelector('input[name="Start_Time"]');
    const sectionSelect = document.querySelector('select[name="SectionID"]');
    const subjectSelect = document.querySelector('select[name="SubjectID"]');
    const teacherSelect = document.querySelector('select[name="TeacherID"]');
    const roomSelect = document.querySelector('select[name="RoomID"]');

    // Initially disable dependent selects
    [subjectSelect, teacherSelect, roomSelect].forEach(
        (sel) => (sel.disabled = true),
    );

    // Helper: fetch and populate subjects when section changes
    sectionSelect.addEventListener("change", async () => {
        const sectionId = sectionSelect.value;
        subjectSelect.innerHTML = `<option value="">Select a Subject</option>`;
        teacherSelect.innerHTML = `<option value="">Select a Teacher</option>`;
        roomSelect.innerHTML = `<option value="">Select a Room</option>`;
        [teacherSelect, roomSelect].forEach((sel) => (sel.disabled = true));

        if (!sectionId) {
            subjectSelect.disabled = true;
            return;
        }

        subjectSelect.disabled = false;

        const res = await fetch(
            `/admin/schedule/filter?type=subjects&section_id=${sectionId}`,
        );
        const subjects = await res.json();

        subjects.forEach((sub) => {
            subjectSelect.insertAdjacentHTML(
                "beforeend",
                `<option value="${sub.SubjectID}">${sub.name}</option>`,
            );
        });
    });

    // Helper: fetch and populate teachers & rooms based on subject, day, start time
    const updateOptions = async () => {
        const subjectId = subjectSelect.value;
        const day = dayInput.value;
        const startTime = startTimeInput.value;

        teacherSelect.innerHTML = `<option value="">Select a Teacher</option>`;
        roomSelect.innerHTML = `<option value="">Select a Room</option>`;

        if (!subjectId || !day || !startTime) {
            [teacherSelect, roomSelect].forEach((sel) => (sel.disabled = true));
            return;
        }

        const res = await fetch(
            `/admin/schedule/filter?type=options&subject_id=${subjectId}&day=${day}&start_time=${startTime}`,
        );
        const data = await res.json();

        // Populate teachers
        data.teachers.forEach((t) => {
            teacherSelect.insertAdjacentHTML(
                "beforeend",
                `<option value="${t.TeacherID}">${t.FirstName} ${t.LastName}</option>`,
            );
        });

        // Populate rooms
        data.rooms.forEach((r) => {
            roomSelect.insertAdjacentHTML(
                "beforeend",
                `<option value="${r.RoomID}">${r.Room_Number}</option>`,
            );
        });

        [teacherSelect, roomSelect].forEach((sel) => (sel.disabled = false));
    };

    // Attach the same update logic to subject, day, and start time changes
    [subjectSelect, dayInput, startTimeInput].forEach((el) => {
        el.addEventListener("change", updateOptions);
    });
});
