<!DOCTYPE html>
<html lang="en" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Strand</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha2/dist/css/bootstrap.min.css">
    <script src="https://kit.fontawesome.com/ae360af17e.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="icon" type="image/png" href="{{ asset('images/Um logo.png') }}">
</head>

<body>
    <div class="wrapper">
        <!-- Sidebar -->
        @include('layouts.sidebar')
        <!-- Sidebar -->
        <div class="main">
            <!-- Navbar -->
            @include('layouts.navbar')
            <!-- Navbar -->
            <main class="content px-3 py-2">
                <div class="container-fluid">
                    <div class="mb-3">
                        <h4>Strand</h4>
                    </div>
                    <div class="card border-0">
                        <div class="card-header">
                            <h5 class="card-title">Create New Strand</h5>
                        </div>
                        <div class="card normal-card">

                            <form method="POST" action="{{ route('strands.store') }}" enctype="multipart/form-data"
                                class="row g-3">
                                @csrf
                                <div class="card-body">
                                    <div class="row">
                                        <!-- Strand Name -->
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label" for="Strand_Name">Strand Name</label>
                                            <input type="text" name="Strand_Name" id="Strand_Name"
                                                class="form-control" value="{{ old('Strand_Name') }}" required>
                                        </div>

                                        <!-- Description -->
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label" for="description">Description</label>
                                            <input type="text" name="description" id="description"
                                                class="form-control" value="{{ old('description') }}" required>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <!-- Cluster -->
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label" for="cluster">Cluster</label>
                                            <select name="cluster" id="cluster" class="form-select" required>
                                                <option value="">Select a Cluster</option>
                                                <option value="Academic"
                                                    {{ old('cluster') == 'Academic' ? 'selected' : '' }}>Academic
                                                </option>
                                                <option value="TechPro"
                                                    {{ old('cluster') == 'TechPro' ? 'selected' : '' }}>TechPro</option>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Buttons -->
                                    <div class="row">
                                        <div class="col-12">
                                            <button type="submit" class="btn btn-outline-success">
                                                Create Strand
                                            </button>
                                            <a href="{{ route('strands.index') }}"
                                                class="btn btn-outline-secondary">Cancel</a>
                                        </div>
                                    </div>
                                </div>
                            </form>


                            <div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel"
                                aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header bg-success text-white">
                                            <h5 class="modal-title" id="successModalLabel">Clusters Added</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body text-center">
                                            <i class="fas fa-check-circle text-success fa-3x mb-3"></i>
                                            <p>Cluster has been successfully added</p>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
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


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Check if success message exists
            @if (session('success'))
                var successModal = new bootstrap.Modal(document.getElementById('successModal'));
                successModal.show();
            @endif
        });
    </script>
</body>

</html>
