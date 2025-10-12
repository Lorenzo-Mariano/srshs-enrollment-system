<!DOCTYPE html>
<html lang="en" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher List</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha2/dist/css/bootstrap.min.css?v=2">
    <script src="https://kit.fontawesome.com/ae360af17e.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <style>
        /* siguraduhin na flex layout yung card */
        .card {
            display: flex;
            flex-direction: column;
        }

        .card-body {
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .table-wrapper {
            margin-top: auto;
            /* itulak pababa */
        }
    </style>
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
                        <h4>Teachers List</h4>
                    </div>

                    <!-- White Container -->
                    <div class="card border-0 shadow-sm" style="min-height: calc(100vh - 120px);">
                        <!-- Header -->
                        <div class="card-header py-3">
                            <nav class="navbar bg-body-light">
                                <div class="container-fluid">
                                    <form class="d-flex justify-content-between align-items-center w-100" role="search"
                                        method="GET" action="{{ route('teachers.index') }}">
                                        <div class="d-flex">
                                            <input class="form-control me-2 py-2" type="search" name="search"
                                                placeholder="Search by Teacher Name" aria-label="Search"
                                                value="{{ request('search') }}">
                                            <button class="btn btn-outline-success py-2" type="submit">
                                                <i class="fa-solid fa-magnifying-glass"></i>
                                            </button>
                                        </div>
                                        <a href="{{ route('teachers.create') }}" class="btn btn-info">
                                            <i class="fa-solid fa-plus"></i> Add Teacher
                                        </a>
                                    </form>
                                </div>
                            </nav>
                            @if (isset($teachers) && count($teachers) == 0)
                                <div class="alert alert-danger m-2" style="width: 170px">
                                    No results found.
                                </div>
                            @endif
                        </div>

                        <div class="card-body" style="min-height: 500px;">
                            @if (session('success'))
                                <div class="alert alert-success">
                                    {{ session('success') }}
                                </div>
                            @endif

                            <!-- Flex container para sa table lang -->
                            <div class="d-flex flex-column" style="height: 100%;">
                                <div class="mt-auto">
                                    <div class="table-responsive">
                                        <table class="table table-hover align-middle text-center">
                                            <thead>
                                                <tr>
                                                    <th>Teacher ID</th>
                                                    <th>First Name</th>
                                                    <th>Last Name</th>
                                                    <th>Teacher Email</th>
                                                    <th>Contact Number</th>
                                                    <th>Address</th>
                                                    <th>DOB</th>
                                                    <th>Gender</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($teachers as $teacher)
                                                    <tr>
                                                        <td>{{ $teacher->TeacherID }}</td>
                                                        <td>{{ $teacher->FirstName }}</td>
                                                        <td>{{ $teacher->LastName }}</td>
                                                        <td>{{ $teacher->Email }}</td>
                                                        <td>{{ $teacher->Contact_Number }}</td>
                                                        <td>{{ $teacher->Address }}</td>
                                                        <td>{{ $teacher->DOB }}</td>
                                                        <td>{{ $teacher->Gender }}</td>
                                                        <td>
                                                            <a href="{{ route('teachers.edit', $teacher->TeacherID) }}"
                                                                class="btn btn-outline-primary btn-sm">
                                                                <i class="fa-solid fa-pen"></i> Edit
                                                            </a>
                                                            <form
                                                                action="{{ route('teachers.destroy', $teacher->TeacherID) }}"
                                                                method="POST" style="display:inline">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="button"
                                                                    class="btn btn-outline-danger btn-sm"
                                                                    onclick="showDeleteConfirmation({{ $teacher->TeacherID }})">
                                                                    <i class="fa-regular fa-trash-can"></i> Delete
                                                                </button>

                                                                <!-- Toast Confirmation -->
                                                                <div class="toast position-fixed top-0 start-50 translate-middle-x"
                                                                    style="z-index: 1000;"
                                                                    id="deleteToast{{ $teacher->TeacherID }}"
                                                                    role="alert" aria-live="assertive"
                                                                    aria-atomic="true">
                                                                    <div class="toast-body">
                                                                        Are you sure you want to delete this Teacher?
                                                                        <div class="mt-2 pt-2 border-top">
                                                                            <button type="submit"
                                                                                class="btn btn-danger btn-sm">Delete</button>
                                                                            <button type="button"
                                                                                class="btn btn-secondary btn-sm"
                                                                                data-bs-dismiss="toast">Cancel</button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- End White Container -->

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
        function showDeleteConfirmation(id) {
            const toast = new bootstrap.Toast(document.getElementById('deleteToast' + id));
            toast.show();
        }
    </script>
</body>

</html>
