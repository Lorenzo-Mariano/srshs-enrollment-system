<!DOCTYPE html>
<html lang="en" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Academic Year</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha2/dist/css/bootstrap.min.css?v=2">
    <script src="https://kit.fontawesome.com/ae360af17e.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="icon" type="image/png" href="{{ asset('images/Um logo.png') }}">
    <style>
        .card {
            min-height: 600px;
        }

        .card-body {
            height: 100%;
            overflow: unset;
        }

        .table-responsive {
            overflow-y: unset;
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
                    <div class="mb-3 mt-3">
                        <h4>Academic Year</h4>
                    </div>

                    <div class="card border-0 shadow-sm" style="min-height: calc(100vh - 220px);">
                        <div class="card-header py-3">
                            <nav class="navbar bg-body-light">
                                <div class="container-fluid">
                                    <form class="d-flex justify-content-between align-items-center w-100" role="search"
                                        method="GET" action="{{ route('school_year.index') }}">
                                        <div class="d-flex flex-wrap gap-2 align-items-center">
                                            <div class="d-flex">
                                                <input class="form-control me-2" type="search" name="search"
                                                    placeholder="Search" aria-label="Search"
                                                    value="{{ request('search') }}">
                                                <button class="btn btn-outline-success" type="submit">
                                                    <i class="fa-solid fa-magnifying-glass"></i>
                                                </button>
                                            </div>
                                        </div>

                                        <a href="{{ route('school_year.create') }}" class="btn btn-info">
                                            <i class="fa-solid fa-plus"></i> Add Academic Year
                                        </a>
                                    </form>
                                </div>
                            </nav>

                            @if (isset($years) && count($years) == 0)
                                <div class="alert alert-danger m-2" style="width: 170px">
                                    No results found.
                                </div>
                            @endif
                        </div>

                        <div class="card-body">
                            @if (session('success'))
                                <div class="alert alert-success">
                                    {{ session('success') }}
                                </div>
                            @endif

                            @if (session('error'))
                                <div class="alert alert-danger">{{ session('error') }}</div>
                            @endif

                            <div class="table-responsive">
                                @php
                                    $columns = [];
                                    $idKey = null;
                                    if (isset($years) && count($years) > 0) {
                                        $columns = array_keys($years->first()->getAttributes());
                                        foreach ($columns as $c) {
                                            if (str_ends_with($c, 'ID') || strtolower($c) === 'id') {
                                                $idKey = $c;
                                                break;
                                            }
                                        }
                                        if (!$idKey && count($columns)) {
                                            $idKey = $columns[0];
                                        }
                                    }
                                @endphp

                                <table class="table">
                                    <thead>
                                        <tr>
                                            @foreach ($columns as $col)
                                                <th>{{ ucwords(str_replace(['_', '-'], ' ', $col)) }}</th>
                                            @endforeach
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($years as $year)
                                            <tr>
                                                @foreach ($columns as $col)
                                                    @if (strtolower($col) === 'is_current')
                                                        <td>{{ $year->{$col} == 1 ? 'Yes' : 'No' }}</td>
                                                    @else
                                                        <td>{{ $year->$col }}</td>
                                                    @endif
                                                @endforeach
                                                <td>
                                                    @if ($idKey)
                                                        <a href="{{ route('school_year.edit', $year->{$idKey}) }}"
                                                            class="btn btn-outline-primary btn-sm">
                                                            <i class="fa-solid fa-pen"></i> Edit
                                                        </a>

                                                        <form
                                                            action="{{ route('school_year.destroy', $year->{$idKey}) }}"
                                                            method="POST" style="display:inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="button" class="btn btn-outline-danger btn-sm"
                                                                onclick="showDeleteConfirmation({{ $year->{$idKey} }})">
                                                                <i class="fa-regular fa-trash-can"></i> Delete
                                                            </button>

                                                            <div class="toast position-fixed top-0 start-50 translate-middle-x"
                                                                style="z-index: 1000;"
                                                                id="deleteToast{{ $year->{$idKey} }}" role="alert"
                                                                aria-live="assertive" aria-atomic="true">
                                                                <div class="toast-body">
                                                                    Are you sure you want to delete this record?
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
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>

                                @if (method_exists($years, 'links'))
                                    <div class="d-flex justify-content-center mt-4">
                                        {{ $years->appends(request()->only(['search']))->links() }}
                                    </div>
                                @endif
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
        function showDeleteConfirmation(id) {
            const toast = new bootstrap.Toast(document.getElementById('deleteToast' + id));
            toast.show();
        }
    </script>
</body>

</html>
