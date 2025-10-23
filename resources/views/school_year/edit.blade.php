<!DOCTYPE html>
<html lang="en" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Academic Year</title>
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
                        <h4>Edit Academic Year</h4>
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
                            <h5 class="card-title">Update Academic Year</h5>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('school_year.update', $year->id) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="row">
                                    <div class="col-md-6">
                                        <!-- Start Year -->
                                        <div class="mb-3">
                                            <label class="form-label">Start Year</label>
                                            <input type="number" name="start" class="form-control"
                                                value="{{ old('start', $year->start) }}" min="1900" max="9999"
                                                required>
                                        </div>

                                        <!-- End Year -->
                                        <div class="mb-3">
                                            <label class="form-label">End Year</label>
                                            <input type="number" name="end" class="form-control"
                                                value="{{ old('end', $year->end) }}" min="1900" max="9999"
                                                required>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <!-- Is Current -->
                                        <div class="mb-3">
                                            <label class="form-label">Is Current</label>
                                            <select name="is_current" class="form-select" required>
                                                <option value="">-- Select --</option>
                                                <option value="1"
                                                    {{ old('is_current', $year->is_current) == 1 ? 'selected' : '' }}>
                                                    Yes</option>
                                                <option value="0"
                                                    {{ old('is_current', $year->is_current) == 0 ? 'selected' : '' }}>No
                                                </option>
                                            </select>
                                        </div>

                                        <!-- Optional notes or metadata could go here -->
                                    </div>
                                </div>

                                <div class="mt-3">
                                    <button type="submit" class="btn btn-outline-success">Update Academic Year</button>
                                    <a href="{{ route('school_year.index') }}"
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

            @include('layouts.footer')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/script.js') }}"></script>
</body>

</html>
