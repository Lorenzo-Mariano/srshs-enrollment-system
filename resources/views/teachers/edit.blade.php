<!DOCTYPE html>
<html lang="en" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Teacher Information</title>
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
                        <h4>Edit Subject</h4>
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
                            <h5 class="card-title">Update Teacher Information</h5>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('teachers.update', $teacher->TeacherID) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="row">
                                    <div class="col-md-6">
                                        <!-- First Name -->
                                        <div class="mb-3">
                                            <label class="form-label">First Name</label>
                                            <input type="text" name="FirstName" class="form-control"
                                                value="{{ old('FirstName', $teacher->FirstName) }}" required>
                                        </div>

                                        <!-- Last Name -->
                                        <div class="mb-3">
                                            <label class="form-label">Last Name</label>
                                            <input type="text" name="LastName" class="form-control"
                                                value="{{ old('LastName', $teacher->LastName) }}" required>
                                        </div>

                                        <!-- Email -->
                                        <div class="mb-3">
                                            <label class="form-label">Email</label>
                                            <input type="email" name="Email" class="form-control"
                                                value="{{ old('Email', $teacher->Email) }}" required>
                                        </div>

                                        <!-- Address -->
                                        <div class="mb-3">
                                            <label class="form-label">Address</label>
                                            <input type="text" name="Address" class="form-control"
                                                value="{{ old('Address', $teacher->Address) }}" required>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <!-- Contact Number -->
                                        <div class="mb-3">
                                            <label class="form-label">Contact Number</label>
                                            <input type="text" name="Contact_Number" class="form-control"
                                                value="{{ old('Contact_Number', $teacher->Contact_Number) }}" required>
                                        </div>

                                        <!-- Subject Specialization -->
                                        <div class="mb-3">
                                            <label class="form-label">Subject Specialization</label>
                                            <select name="Subject_Specialization" class="form-select" required>
                                                <option value="">Select a specialization</option>
                                                @foreach ($strands as $cluster => $items)
                                                    <optgroup label="{{ $cluster }}">
                                                        @foreach ($items as $strand)
                                                            <option value="{{ $strand->StrandID }}"
                                                                {{ old('Subject_Specialization', $teacher->Subject_Specialization) == $strand->StrandID ? 'selected' : '' }}>
                                                                {{ $strand->Strand_Name }}
                                                            </option>
                                                        @endforeach
                                                    </optgroup>
                                                @endforeach
                                            </select>
                                        </div>

                                        <!-- Date of Birth -->
                                        <div class="mb-3">
                                            <label class="form-label">Date of Birth</label>
                                            <input type="date" name="DOB" class="form-control"
                                                value="{{ old('DOB', $teacher->DOB) }}" required>
                                        </div>

                                        <!-- Gender -->
                                        <div class="mb-3">
                                            <label class="form-label">Gender</label>
                                            <select name="Gender" class="form-select" required>
                                                <option value="">-- Select Gender --</option>
                                                <option value="Male"
                                                    {{ old('Gender', $teacher->Gender) == 'Male' ? 'selected' : '' }}>
                                                    Male</option>
                                                <option value="Female"
                                                    {{ old('Gender', $teacher->Gender) == 'Female' ? 'selected' : '' }}>
                                                    Female</option>
                                                <option value="Other"
                                                    {{ old('Gender', $teacher->Gender) == 'Other' ? 'selected' : '' }}>
                                                    Other</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-3">
                                    <button type="submit" class="btn btn-outline-success">Update Teacher</button>
                                    <a href="{{ route('teachers.index') }}"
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
</body>

</html>
