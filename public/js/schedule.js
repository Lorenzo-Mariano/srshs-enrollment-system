// document.addEventListener("DOMContentLoaded", () => {
//     const dayInput = document.querySelector('select[name="Day"]');
//     const startTimeInput = document.querySelector('input[name="Start_Time"]');
//     const sectionSelect = document.querySelector('select[name="SectionID"]');
//     const subjectSelect = document.querySelector('select[name="SubjectID"]');
//     const teacherSelect = document.querySelector('select[name="TeacherID"]');
//     const roomSelect = document.querySelector('select[name="RoomID"]');
//
//     if (
//         !sectionSelect ||
//         !subjectSelect ||
//         !teacherSelect ||
//         !roomSelect ||
//         !dayInput ||
//         !startTimeInput
//     )
//         return;
//
//     // Initially disable dependent selects
//     [subjectSelect, teacherSelect, roomSelect].forEach(
//         (sel) => (sel.disabled = true),
//     );
//
//     // Helper: fetch and populate subjects when section changes
//     sectionSelect.addEventListener("change", async () => {
//         const sectionId = sectionSelect.value;
//         const selectedSubject = subjectSelect.dataset.selected || "";
//         subjectSelect.innerHTML = `<option value="">Select a Subject</option>`;
//         teacherSelect.innerHTML = `<option value="">Select a Teacher</option>`;
//         roomSelect.innerHTML = `<option value="">Select a Room</option>`;
//         [teacherSelect, roomSelect].forEach((sel) => (sel.disabled = true));
//
//         if (!sectionId) {
//             subjectSelect.disabled = true;
//             return;
//         }
//
//         subjectSelect.disabled = false;
//
//         try {
//             const res = await fetch(
//                 `/admin/schedule/filter?type=subjects&section_id=${sectionId}`,
//             );
//             const subjects = await res.json();
//
//             subjects.forEach((sub) => {
//                 const isSelected =
//                     String(sub.SubjectID) === String(selectedSubject)
//                         ? "selected"
//                         : "";
//                 subjectSelect.insertAdjacentHTML(
//                     "beforeend",
//                     `<option value="${sub.SubjectID}" ${isSelected}>${sub.name}</option>`,
//                 );
//             });
//
//             // Populate teachers & rooms for current selection
//             updateOptions();
//         } catch (e) {
//             console.error("Failed to load subjects", e);
//         }
//     });
//
//     // Helper: fetch and populate teachers & rooms based on subject, day, start time
//     const updateOptions = async () => {
//         const subjectId = subjectSelect.value;
//         const day = dayInput.value;
//         const startTime = startTimeInput.value;
//         const selectedTeacher = teacherSelect.dataset.selected || "";
//         const selectedRoom = roomSelect.dataset.selected || "";
//
//         teacherSelect.innerHTML = `<option value="">Select a Teacher</option>`;
//         roomSelect.innerHTML = `<option value="">Select a Room</option>`;
//
//         if (!subjectId || !day || !startTime) {
//             [teacherSelect, roomSelect].forEach((sel) => (sel.disabled = true));
//             return;
//         }
//
//         try {
//             const res = await fetch(
//                 `/admin/schedule/filter?type=options&subject_id=${subjectId}&day=${day}&start_time=${startTime}&current_teacher_id=${selectedTeacher}`,
//             );
//             const data = await res.json();
//
//             // Populate teachers with maxed-out indication
//             data.teachers.forEach((t) => {
//                 const selectedAttr = t.selected ? "selected" : "";
//                 const disabledAttr = t.is_maxed ? "disabled" : "";
//                 const label =
//                     t.FirstName +
//                     " " +
//                     t.LastName +
//                     (t.is_maxed ? " (Maxed Out)" : "");
//                 teacherSelect.insertAdjacentHTML(
//                     "beforeend",
//                     `<option value="${t.TeacherID}" ${selectedAttr} ${disabledAttr}>${label}</option>`,
//                 );
//             });
//
//             // Populate rooms with occupied indication
//             data.rooms.forEach((r) => {
//                 const selectedAttr = r.selected ? "selected" : "";
//                 const disabledAttr = r.is_occupied ? "disabled" : "";
//                 const label =
//                     r.Room_Number + (r.is_occupied ? " (Occupied)" : "");
//                 roomSelect.insertAdjacentHTML(
//                     "beforeend",
//                     `<option value="${r.RoomID}" ${selectedAttr} ${disabledAttr}>${label}</option>`,
//                 );
//             });
//
//             [teacherSelect, roomSelect].forEach(
//                 (sel) => (sel.disabled = false),
//             );
//         } catch (e) {
//             console.error("Failed to load options", e);
//             [teacherSelect, roomSelect].forEach(
//                 (sel) => (sel.disabled = false),
//             );
//         }
//     };
//
//     // Attach update logic to subject/day/start changes
//     [subjectSelect, dayInput, startTimeInput].forEach((el) => {
//         el.addEventListener("change", updateOptions);
//     });
//
//     // Trigger initial population if section is already selected
//     if (sectionSelect.value) {
//         sectionSelect.dispatchEvent(new Event("change"));
//     }
// });
