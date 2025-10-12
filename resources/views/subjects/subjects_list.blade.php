<!DOCTYPE html>
<html lang="en" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subject List</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha2/dist/css/bootstrap.min.css?v=2">
    <script src="https://kit.fontawesome.com/ae360af17e.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
</head>

<style>
    /* Optional: scrollable table if too tall */
    .table-wrapper {
        max-height: 65vh;
        /* adjust as needed */
        overflow-y: auto;
    }

    /* Compact table cells */
    .table th,
    .table td {
        padding: 0.5rem;
        font-size: 0.9rem;
        vertical-align: middle;
    }
</style>

<body>
    <div class="wrapper">
        <!-- Sidebar -->
        @include('layouts.sidebar')

        <div class="main">
            <!-- Navbar -->
            @include('layouts.navbar')

            <main class="content px-3 py-2">
                <div class="container-fluid">
                    <div class="mb-3">
                        <h4>Subject List</h4>
                    </div>

                    <!-- White Container -->
                    <div class="card border-0 shadow-sm" style="min-height: calc(100vh - 120px);">
                        <!-- Header -->
                        <div class="card-header py-3">
                            <nav class="navbar bg-body-light">
                                <div class="container-fluid">
                                    <form class="d-flex justify-content-between align-items-center w-100" role="search"
                                        method="GET" action="{{ route('students.index') }}">
                                        <div class="d-flex">
                                            <input class="form-control me-2" type="search" name="search"
                                                placeholder="Search by Subject Name" aria-label="Search"
                                                value="{{ request('search') }}">
                                            <button class="btn btn-outline-success" type="submit">
                                                <i class="fa-solid fa-magnifying-glass"></i>
                                            </button>
                                        </div>
                                        <a href="{{ route('subjects.create') }}" class="btn btn-info">
                                            <i class="fa-solid fa-plus"></i> Add Subject
                                        </a>
                                    </form>
                                </div>
                            </nav>

                            @if (isset($subjects) && count($subjects) == 0)
                                <div class="alert alert-danger m-2" style="width: 170px">
                                    No results found.
                                </div>
                            @endif
                        </div>

                        <!-- Card Body -->
                        <div class="card-body">
                            @if (session('success'))
                                <div class="alert alert-success">
                                    {{ session('success') }}
                                </div>
                            @endif

                            <!-- Table Wrapper (scrollable if too big) -->
                            <div class="table-wrapper">
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle text-center">
                                        <thead>
                                            <tr>
                                                <th>Subject ID</th>
                                                <th>Clusters</th>
                                                <th>Subject</th>
                                                <th>Description</th>
                                                <th>Semester</th>
                                                <th>School Year</th>
                                                <th>Grade Level</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($subjects as $subject)
                                                <tr>
                                                    <td>{{ $subject->SubjectID }}</td>
                                                    <td>{{ $subject->cluster }} </td>
                                                    <td>{{ $subject->name }}</td>
                                                    <td>{{ $subject->description }}</td>
                                                    <td>{{ $subject->Semester }}</td>
                                                    <td>{{ $subject->Grade_Level }}</td>
                                                    <td>
                                                        <a href="{{ route('subjects.edit', $subject->SubjectID) }}"
                                                            class="btn btn-outline-primary btn-sm">
                                                            <i class="fa-solid fa-pen"></i> Edit
                                                        </a>

                                                        <button type="button" class="btn btn-outline-danger btn-sm"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#deleteModal{{ $subject->SubjectID }}">
                                                            <i class="fa-regular fa-trash-can"></i> Delete
                                                        </button>

                                                        <!-- Delete Modal -->
                                                        <div class="modal fade"
                                                            id="deleteModal{{ $subject->SubjectID }}" tabindex="-1"
                                                            aria-labelledby="deleteModalLabel{{ $subject->SubjectID }}"
                                                            aria-hidden="true">
                                                            <div class="modal-dialog modal-dialog-centered">
                                                                <div class="modal-content">
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title"
                                                                            id="deleteModalLabel{{ $subject->SubjectID }}">
                                                                            Confirm Delete
                                                                        </h5>
                                                                        <button type="button" class="btn-close"
                                                                            data-bs-dismiss="modal"
                                                                            aria-label="Close"></button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        Are you sure you want to delete
                                                                        <strong>{{ $subject->name }}</strong>?
                                                                    </div>
                                                                    <div class="modal-footer">
                                                                        <form
                                                                            action="{{ route('subjects.destroy', $subject->SubjectID) }}"
                                                                            method="POST">
                                                                            @csrf
                                                                            @method('DELETE')
                                                                            <button type="submit"
                                                                                class="btn btn-danger">Delete</button>
                                                                        </form>
                                                                        <button type="button" class="btn btn-secondary"
                                                                            data-bs-dismiss="modal">Cancel</button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <!-- End Modal -->
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <!-- End Table Wrapper -->

                        </div>
                        <!-- End Card Body -->
                    </div>
                    <!-- End Card -->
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
