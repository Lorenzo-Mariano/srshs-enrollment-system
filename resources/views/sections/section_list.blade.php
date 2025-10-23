<!DOCTYPE html>
<html lang="en" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Section List</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha2/dist/css/bootstrap.min.css?v=2">
    <script src="https://kit.fontawesome.com/ae360af17e.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <style>
        /* flex layout for card */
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
            /* push table down */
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
                        <h4>Section List</h4>
                    </div>

                    <!-- White Container -->
                    <div class="card border-0 shadow-sm" style="min-height: calc(100vh - 120px);">
                        <!-- Header -->
                        <div class="card-header py-3">
                            <nav class="navbar bg-body-light">
                                <div class="container-fluid">
                                    <form class="d-flex justify-content-between align-items-center w-100" role="search"
                                        method="GET" action="{{ route('sections.index') }}">
                                        <div class="d-flex justify-content-between">
                                            <input class="form-control me-2 py-2" type="search" name="search"
                                                placeholder="Search by Section Name" aria-label="Search"
                                                value="{{ request('search') }}">
                                            <button class="btn btn-outline-success py-2" type="submit">
                                                <i class="fa-solid fa-magnifying-glass"></i>
                                            </button>
                                            <select id="school_year_id" name="school_year_id"
                                                class="form-select form-select-sm w-auto" onchange="this.form.submit()">
                                                <option value="">All Years</option>
                                                @foreach ($schoolYears as $sy)
                                                    <option value="{{ $sy->id }}"
                                                        {{ $schoolYearId == $sy->id ? 'selected' : '' }}>
                                                        SY {{ $sy->start }} - {{ $sy->end }}
                                                        {{ $sy->is_current ? '(Current)' : '' }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <a href="{{ route('sections.create') }}" class="btn btn-info">
                                            <i class="fa-solid fa-plus"></i> Add Section
                                        </a>
                                    </form>
                                </div>
                            </nav>
                            @if (isset($sections) && count($sections) == 0)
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
                                                    <th>Section ID</th>
                                                    <th>Section Name</th>
                                                    <th>Description</th>
                                                    <th>Strand</th>
                                                    <th>Grade Level</th>
                                                    <th>Student Count</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($sections as $section)
                                                    <tr>
                                                        <td>{{ $section->SectionID }}</td>
                                                        <td>{{ $section->Section_Name }}</td>
                                                        <td>{{ $section->description }}</td>
                                                        <td>{{ $section->strand->Strand_Name ?? 'N/A' }}</td>
                                                        <td>{{ $section->Grade_Level }}</td>
                                                        <td>{{ $section->students_count }}</td>
                                                        <td>
                                                            <a href="{{ route('sections.edit', $section->SectionID) }}"
                                                                class="btn btn-outline-primary btn-sm">
                                                                <i class="fa-solid fa-pen"></i> Edit
                                                            </a>
                                                            <form
                                                                action="{{ route('sections.destroy', $section->SectionID) }}"
                                                                method="POST" style="display:inline">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="button"
                                                                    class="btn btn-outline-danger btn-sm"
                                                                    onclick="showDeleteConfirmation({{ $section->SectionID }})">
                                                                    <i class="fa-regular fa-trash-can"></i> Delete
                                                                </button>

                                                                <!-- Toast Confirmation -->
                                                                <div class="toast position-fixed top-0 start-50 translate-middle-x"
                                                                    style="z-index: 1000;"
                                                                    id="deleteToast{{ $section->SectionID }}"
                                                                    role="alert" aria-live="assertive"
                                                                    aria-atomic="true">
                                                                    <div class="toast-body">
                                                                        Are you sure you want to delete this Section?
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
                    </div>
                    <!-- End White Container -->

                    <div class="d-flex justify-content-center mt-4">
                        {{ $sections->appends(['search' => request('search')])->links() }}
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
        function showDeleteConfirmation(id) {
            const toast = new bootstrap.Toast(document.getElementById('deleteToast' + id));
            toast.show();
        }
    </script>
</body>

</html>
