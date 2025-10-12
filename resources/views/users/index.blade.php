<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users Management</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha2/dist/css/bootstrap.min.css?v=2">
    <script src="https://kit.fontawesome.com/ae360af17e.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">

    <style>
        /* Para mas mahaba at readable rows */
        .table td, .table th {
            padding: 1rem 1rem;
            vertical-align: middle;
        }

        /* Card body scrollable hanggang dulo ng page */
        .card-body {
            height: calc(100vh - 250px); /* adjust mo kung may footer/navbar */
            overflow-y: auto;
        }

        /* Sticky header ng table */
        .table thead th {
            position: sticky;
            top: 0;
            z-index: 2;
            background: #f8f9fa;
        }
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
            margin-top: auto; /* itulak pababa */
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
                        <h4>Users Management</h4>
                    </div>

                    <div class="card border-0 shadow-sm" style="min-height: calc(100vh - 120px);">
                        <!-- Header -->
                        <div class="card-header py-3">
                            <nav class="navbar bg-body-light">
                                <div class="container-fluid">
                                    <form id="filterForm" 
                                        class="d-flex justify-content-between align-items-center w-100 flex-wrap gap-2" 
                                        method="GET" action="{{ route('users.index') }}">

                                        <div class="d-flex gap-2">
                                            <!-- Search box -->
                                            <input class="form-control py-2" type="search" name="search" 
                                                placeholder="Search by Name or Email" aria-label="Search" 
                                                value="{{ request('search') }}"
                                                onkeyup="debouncedSubmit()" />

                                            <!-- Role filter -->
                                            <select name="role" class="form-select py-2" onchange="document.getElementById('filterForm').submit()">
                                                <option value="">All Roles</option>
                                                <option value="Students" {{ request('role') == 'Students' ? 'selected' : '' }}>Student</option>
                                                <option value="Registrar" {{ request('role') == 'Registrar' ? 'selected' : '' }}>Registrar</option>
                                                <option value="Admin" {{ request('role') == 'Admin' ? 'selected' : '' }}>Admin</option>
                                            </select>
                                        </div>

                                        <!-- Add User + Export Dropdown -->
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('users.create') }}" class="btn btn-info">
                                                <i class="fa-solid fa-plus"></i>
                                            </a>

                                            <!-- Export Dropdown -->
                                            <div class="btn-group">
                                                <button type="button" class="btn btn-success dropdown-toggle" 
                                                        data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="fa-solid fa-download"></i>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li>
                                                        <a class="dropdown-item" href="{{ route('users.report.excel', request()->query()) }}">
                                                            <i class="fa-solid fa-file-excel text-success"></i> Excel
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item" href="{{ route('users.report.pdf', request()->query()) }}">
                                                            <i class="fa-solid fa-file-pdf text-danger"></i> PDF
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item" href="{{ route('users.report.word', request()->query()) }}">
                                                            <i class="fa-solid fa-file-word text-primary"></i> Word
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </form>  
                                </div>
                            </nav>
                            @if(isset($users) && count($users) == 0)
                                <div class="alert alert-danger m-2" style="width: 170px">
                                    No results found.
                                </div>
                            @endif
                        </div>

                        <div class="card-body" style="min-height: 500px;">
                            @if(session('success'))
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
                                            <th>ID</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Role</th>
                                            <th width="150px">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($users as $user)
                                        <tr>
                                            <td>{{ $user->id }}</td>
                                            <td>{{ $user->name }}</td>
                                            <td>{{ $user->email }}</td>
                                            <td>{{ ucfirst($user->role) }}</td>
                                            <td>
                                                <a href="{{ route('users.edit', $user->id) }}" class="btn btn-outline-primary btn-sm">
                                                    <i class="fa-solid fa-pen"></i> Edit
                                                </a>

                                                <!-- Delete Button trigger modal -->
                                                <button type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $user->id }}">
                                                    <i class="fa-regular fa-trash-can"></i> Delete
                                                </button>

                                                <!-- Delete Modal -->
                                                <div class="modal fade" id="deleteModal{{ $user->id }}" tabindex="-1" aria-labelledby="deleteModalLabel{{ $user->id }}" aria-hidden="true">
                                                    <div class="modal-dialog modal-dialog-centered">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="deleteModalLabel{{ $user->id }}">Confirm Delete</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                Are you sure you want to delete 
                                                                <strong>{{ $user->name }}</strong> (user ID: {{ $user->id }})
                                                            </div>
                                                            <div class="modal-footer">
                                                                <form action="{{ route('users.destroy', $user->id) }}" method="POST">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit" class="btn btn-danger">Yes, Delete</button>
                                                                </form>
                                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="5" class="text-center">No users found.</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            {{-- Pagination --}}
                            {{ $users->appends(request()->query())->links() }}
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
        let typingTimer;
        function debouncedSubmit() {
            clearTimeout(typingTimer);
            typingTimer = setTimeout(() => {
                document.getElementById('filterForm').submit();
            }, 500); // 0.5s delay after typing
        }
    </script>
</body>
</html>
