<!DOCTYPE html>
<html lang="en" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha2/dist/css/bootstrap.min.css">
    <script src="https://kit.fontawesome.com/ae360af17e.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="icon" type="image/png" href="{{ asset('images/Um logo.png') }}">
</head>

<body>
    <div class="wrapper">
        @include('layouts.sidebar')

        <div class="main">
            @include('layouts.navbar')

            <main class="content px-3 py-2">
                <div class="container-fluid">
                    <div class="mb-3">
                        <h4>Subjects Registration</h4>
                    </div>
                    <div class="card border-0 form-card">
                        <div class="card-header"></div>
                        <div class="card-body">
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form method="POST" action="{{ route('subjects.store') }}" enctype="multipart/form-data"
                                class="row g-3">
                                @csrf

                                <!-- Subject Name -->
                                <div class="col-md-4">
                                    <label class="form-label">Subject Name</label>
                                    <input type="text" name="name" class="form-control" required>
                                </div>

                                <!-- Subject Type -->
                                <div class="col-md-4">
                                    <label class="form-label">Subject Type</label>
                                    <select name="subject_type" id="subjectType" class="form-control" required>
                                        <option value="">Select Type</option>
                                        <option value="Core">Core</option>
                                        <option value="Elective">Elective</option>
                                    </select>
                                </div>

                                <!-- Strand  -->
                                <div class="col-md-4">
                                    <label class="form-label" for="StrandID">Cluster</label>
                                    <select class="form-control" name="StrandID" id="strandSelect" required>
                                        <option value="">Strand</option>
                                        @foreach ($strands as $strand)
                                            <option value="{{ $strand->StrandID }}">
                                                {{ $strand->Strand_Name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <small id="strandNote" class="form-text text-muted d-none">N/A for Core
                                        Subjects</small>
                                </div>

                                <!-- Semester -->
                                <div class="col-md-4">
                                    <label class="form-label">Semester</label>
                                    <select name="Semester" class="form-control" required>
                                        <option value="">Select Semester</option>
                                        <option value="1st Semester">1st Semester</option>
                                        <option value="2nd Semester">2nd Semester</option>
                                        <option value="Both">Both</option>
                                    </select>
                                </div>

                                <!-- Grade Level -->
                                <div class="col-md-4">
                                    <label class="form-label">Grade Level</label>
                                    <select name="Grade_Level" class="form-control" required>
                                        <option value="">Select Grade Level</option>
                                        <option value="Grade 11">Grade 11</option>
                                        <option value="Grade 12">Grade 12</option>
                                        <option value="Both">Both</option>
                                    </select>
                                </div>

                                <!-- Description -->
                                <div class="col-md-4">
                                    <label class="form-label">Description</label>
                                    <input type="text" name="description" class="form-control">
                                </div>

                                <!-- Submit Buttons -->
                                <div class="col-12">
                                    <button type="submit" class="btn btn-outline-success">Create Subject</button>
                                    <a href="{{ route('subjects.index') }}" class="btn btn-outline-secondary">Cancel</a>
                                </div>
                            </form>

                            <!-- Success Modal -->
                            <div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel"
                                aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header bg-success text-white">
                                            <h5 class="modal-title" id="successModalLabel">Subject Added</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body text-center">
                                            <i class="fas fa-check-circle text-success fa-3x mb-3"></i>
                                            <p>Subject has been successfully added</p>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- End Modal -->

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
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/script.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Show success modal if session has success message
            @if (session('success'))
                var successModal = new bootstrap.Modal(document.getElementById('successModal'));
                successModal.show();
            @endif
        });

        document.addEventListener('DOMContentLoaded', function() {
            const subjectType = document.getElementById('subjectType');
            const strandSelect = document.getElementById('strandSelect');

            function toggleStrandField() {
                if (subjectType.value === 'Core') {
                    strandSelect.value = '';
                    strandSelect.disabled = true;
                    strandSelect.removeAttribute('required');
                } else {
                    strandSelect.disabled = false;
                    strandSelect.setAttribute('required', 'required');
                }
            }

            subjectType.addEventListener('change', toggleStrandField);
            toggleStrandField(); // run on page load
        });
    </script>
</body>

</html>
