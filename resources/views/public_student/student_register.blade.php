<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Enrollment Form</title>

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha2/dist/css/bootstrap.min.css">

  <!-- FontAwesome -->
  <script src="https://kit.fontawesome.com/ae360af17e.js" crossorigin="anonymous"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

  <link rel="icon" href="{{ asset('images/logos/logos.png') }}" type="image/png">

  <style>
    body { background: #f5f5f5; font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif; }
    .form-card { border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
    .form-card .card-header { background: #043b1b; color: #fff; font-weight: 600; }
    .form-control:focus, .form-select:focus {
      border-color: #09776a;
      box-shadow: 0 0 0 0.2rem rgba(9,119,106,0.25);
    }
    .optional-section { background: #fff; border-radius: 8px; padding: 1rem; margin-top: 1.5rem; }
    .is-invalid { border-color: #dc3545 !important; }
    .invalid-feedback { display: block; font-size: 0.9rem; }
  </style>
</head>
<body>
<div class="container py-4">
  <div class="wrapper">
    <div class="main">
        @include('layouts.pub_navbar')

  <h4 class="mb-3 fw-bold text-center">Student Enrollment Form</h4>

  <div class="card form-card">
    <div class="card-header">Required Fields *</div>
    <div class="card-body">
      <form method="POST" action="{{ route('students_register.store') }}" enctype="multipart/form-data" class="row g-3">
        @csrf

        <!-- Error Alerts -->
        @if ($errors->any())
          <div class="alert alert-danger">
            <ul class="mb-0">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <!-- Name Fields -->
        <div class="col-md-4">
          <label class="form-label">First Name</label>
          <input type="text" name="FirstName" value="{{old('FirstName')}}" class="form-control capitalize-name" placeholder="Daniel" required pattern="^[a-zA-Z]+([ .]?[a-zA-Z]+)*$" title="Only letters, spaces, dots, or hyphens allowed">
        </div>
        <div class="col-md-4">
          <label class="form-label">Middle Name</label>
          <input type="text" name="MiddleName" value="{{old('MiddleName')}}" class="form-control capitalize-name" placeholder="Zabat" pattern="^([a-zA-Z]+([ .]?[a-zA-Z]+)*)?$" title="Only letters, spaces, dots, or hyphens allowed">
        </div>
        <div class="col-md-4">
          <label class="form-label">Last Name</label>
          <input type="text" name="LastName" value="{{old('LastName')}}" class="form-control capitalize-name" placeholder="Moreno" pattern="^[a-zA-Z]+([ .'-]?[a-zA-Z]+)*$"  title="Only letters, spaces, dots, or hyphens allowed">
        </div>

        <!-- Personal Info -->
        <div class="col-md-4">
          <label class="form-label">Date of Birth</label>
          <input type="date" name="DOB" value="{{old('DOB')}}" class="form-control" required>
          <div class="invalid-feedback" id="dobError"></div>
        </div>
        <div class="col-md-4">
          <label class="form-label">Gender</label>
          <select name="Gender" class="form-select" required>
            <option value="">Select...</option>
            <option value="Male" {{ old('Gender') == 'Male' ? 'selected' : '' }}>Male</option>
            <option value="Female" {{ old('Gender') == 'Female' ? 'selected' : '' }}>Female</option>
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">Full Address</label>
          <input type="text" name="Address" value="{{ old("Address") }}" class="form-control" placeholder="Bongabon, Nueva Ecija" required>
        </div>

        <!-- Contacts -->
        <div class="col-md-4">
          <label class="form-label">Student Contact No.</label>
          <input type="text" name="ContactNo" value="{{ old("ContactNo") }}" id="ContactNo" class="form-control" placeholder="09XXXXXXXXX or +639XXXXXXXXX" required>
          <div class="invalid-feedback" id="contactError"></div>
        </div>
        <div class="col-md-4">
          <label class="form-label">Email</label>
          <input type="email" name="Email" value="{{ old("Email") }}" id="Email" class="form-control" placeholder="name@phinmaed.com" required>
          <div class="invalid-feedback" id="emailError"></div>
        </div>
        <div class="col-md-4">
          <label class="form-label">Grade Level</label>
          <input type="text" name="GradeLevel" class="form-control" value="Grade 11" readonly required>
        </div>

        <!-- Strand & Parents -->
        <div class="col-md-4">
          <label class="form-label">Strand</label>
          <select name="Strand" class="form-select" required>
            <option value="">Select...</option>
            @foreach(App\Models\Strand::all() as $strand)
              <option value="{{ $strand->StrandID }}" {{ old('Strand') == $strand->StrandID ? 'selected' : '' }}>{{ $strand->Strand_Name }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">Father Full Name</label>
          <input type="text" name="FatherFullName" value="{{ old("FatherFullName") }}" class="form-control capitalize-name" required pattern="^[a-zA-Z]+([ .]?[a-zA-Z]+)*$" title="Only letters, spaces, and dots allowed">
        </div>
        <div class="col-md-4">
          <label class="form-label">Father Contact No.</label>
          <input type="text" name="FatherContactNo" value="{{ old("FatherContactNo") }}" class="form-control" placeholder="09XXXXXXXXX or +639XXXXXXXXX" id="FatherContactNo" required>
          <div class="invalid-feedback" id="fatherContactError"></div>
        </div>
        <div class="col-md-4">
          <label class="form-label">Mother Full Name</label>
          <input type="text" name="MotherFullName" value="{{ old("MotherFullName") }}" class="form-control capitalize-name" required pattern="^[a-zA-Z]+([ .]?[a-zA-Z]+)*$" title="Only letters, spaces, and dots allowed">
        </div>
        <div class="col-md-4">
          <label class="form-label">Mother Contact No.</label>
          <input type="text" name="MotherContactNo" value="{{ old("MotherContactNo") }}" class="form-control" placeholder="09XXXXXXXXX or +639XXXXXXXXX" id="MotherContactNo" required>
          <div class="invalid-feedback" id="motherContactError"></div>
        </div>

        <!-- Optional Fields -->
        <div class="col-12 optional-section">
          <h6 class="fw-bold mb-3">Optional to Upload</h6>
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Upload Form 138</label>
              <input type="file" name="Form138" class="form-control">
            </div>
            <div class="col-md-6">
              <label class="form-label">Upload PSA Birth Certificate</label>
              <input type="file" name="PSA" class="form-control">
            </div>
          </div>
        </div>

        <!-- Submit Button -->
        <div class="col-12 d-flex justify-content-end mt-3">
          <button type="submit" class="btn btn-success">
            <i class="fa-solid fa-paper-plane me-2"></i> Submit Enrollment
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- Success Modal -->
  <div class="modal fade" id="successModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header bg-success text-white">
          <h5 class="modal-title"><i class="fa-solid fa-check-circle me-2"></i>Enrollment Successful</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body text-center">
          <p class="mb-0">We will send a confirmation email. Please check your inbox for further instructions.</p>
        </div>
        <div class="modal-footer">
          <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha2/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Success Modal
    @if(session('success'))
        let successModal = new bootstrap.Modal(document.getElementById('successModal'));
        successModal.show();
        setTimeout(() => window.location.href = "{{ route('login') }}", 8000);
    @endif

    // Auto Capitalize Names (dots allowed)
    document.querySelectorAll('.capitalize-name').forEach(input => {
        input.addEventListener('input', function () {
            this.value = this.value
                .toLowerCase()
                .replace(/\b\w/g, char => char.toUpperCase());
        });
    });

    // Email validation (real-time)
    const emailInput = document.getElementById("Email");
    const emailError = document.getElementById("emailError");
    emailInput.addEventListener("blur", function () {
        let email = emailInput.value.trim();
        if (email !== "") {
            fetch("{{ route('check.email') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({ email: email })
            })
            .then(res => res.json())
            .then(data => {
                if (data.exists) {
                    emailInput.classList.add("is-invalid");
                    emailError.textContent = "This email is already registered.";
                } else {
                    emailInput.classList.remove("is-invalid");
                    emailError.textContent = "";
                }
            });
        }
    });

    // Contact No. validation (PH format with 09 or +63)
    function validateContact(inputId, errorId) {
        const el = document.getElementById(inputId);
        const err = document.getElementById(errorId);
        el.addEventListener("input", function () {
            const pattern = /^(09\d{9}|\+639\d{9})$/;
            if (!pattern.test(el.value)) {
                el.classList.add("is-invalid");
                err.textContent = "Enter a valid PH number (09XXXXXXXXX or +639XXXXXXXXX)";
            } else {
                el.classList.remove("is-invalid");
                err.textContent = "";
            }
        });
    }

    validateContact("ContactNo", "contactError");
    validateContact("FatherContactNo", "fatherContactError");
    validateContact("MotherContactNo", "motherContactError");
});

    // DOB Validation (minimum 15 years old, no upper limit)
    const dobInput = document.getElementById("DOB");
    const dobError = document.getElementById("dobError");

    dobInput.addEventListener("change", function () {
        const dob = new Date(dobInput.value);
        const today = new Date();
        let age = today.getFullYear() - dob.getFullYear();
        const m = today.getMonth() - dob.getMonth();
        if (m < 0 || (m === 0 && today.getDate() < dob.getDate())) {
            age--;
        }

        if (age < 15) {
            dobInput.classList.add("is-invalid");
            dobError.textContent = "You must be at least 15 years old to enroll in Grade 11.";
        } else {
            dobInput.classList.remove("is-invalid");
            dobError.textContent = "";
        }
    });
</script>

</body>
</html>
