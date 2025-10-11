<nav class="navbar navbar-expand app-navbar sticky-top bg-transparent">
    <div class="container-fluid gap-2">

        <!-- Sidebar toggle -->
        <button class="btn btn-ghost rounded-circle d-flex align-items-center justify-content-center" id="sidebar-toggle"
            type="button" aria-label="Toggle sidebar">
            <i class="fa-solid fa-bars"></i>
        </button>

        <div class="ms-auto d-flex align-items-center gap-2">
            <!-- Example right-side items (optional) -->
            <button class="btn btn-ghost rounded-circle position-relative d-none d-md-inline" type="button"
                aria-label="Notifications">
                <i class="fa-regular fa-bell"></i>
                <span class="badge-dot bg-danger"></span>
            </button>

            <!-- User dropdown -->
            <div class="dropdown">
                <button class="btn btn-user d-flex align-items-center gap-2" data-bs-toggle="dropdown"
                    aria-expanded="false">
                    @if (auth('students')->check())
                        <img src="{{ 'https://ui-avatars.com/api/?name=' . urlencode(auth('students')->user()->registration->FirstName . ' ' . auth('students')->user()->registration->LastName) . '&background=09776a&color=ffffff' }}"
                            alt="Avatar" class="avatar-sm rounded-circle">
                        <span class="small d-none d-sm-inline">{{ auth('students')->user()->registration->FirstName }}
                            {{ auth('students')->user()->registration->LastName }}</span>
                    @elseif(auth('teachers')->check())
                        <img src="{{ 'https://ui-avatars.com/api/?name=' . urlencode(auth('teachers')->user()->FirstName . ' ' . auth('teachers')->user()->LastName) . '&background=09776a&color=ffffff' }}"
                            alt="Avatar" class="avatar-sm rounded-circle">
                        <span class="small d-none d-sm-inline">{{ auth('teachers')->user()->FirstName }}
                            {{ auth('teachers')->user()->LastName }}</span>
                    @elseif(Auth::check())
                        <img src="{{ Auth::user()->profile_photo_url ?? 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) . '&background=09776a&color=ffffff' }}"
                            alt="Avatar" class="avatar-sm rounded-circle">
                        <span class="small d-none d-sm-inline">{{ Auth::user()->name }}</span>
                    @endif
                    <i class="fa-solid fa-chevron-down small text-muted d-none d-sm-inline"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                    <li class="dropdown-header">
                        <div class="text-muted xsmall">Signed in as</div>
                        <div class="fw-semibold">
                            @if (auth('students')->check())
                                Student
                            @elseif(auth('teachers')->check())
                                Teacher
                            @elseif(Auth::check())
                                {{ Auth::user()->role }}
                            @endif
                        </div>
                    </li>
                    <li>
                        <a class="dropdown-item" href="#"><i class="fa-regular fa-user me-2 text-muted"></i>
                            Profile</a>
                    </li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li>
                        <button class="dropdown-item text-danger d-flex align-items-center" data-bs-toggle="modal"
                            data-bs-target="#logoutModal">
                            <i class="fa-solid fa-right-from-bracket me-2"></i> Logout
                        </button>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>

<!-- Logout Modal (optional) -->
<div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content soft-card">
            <div class="modal-header">
                <h5 class="modal-title" id="logoutModalLabel">Confirm Logout</h5>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body">Are you sure you want to logout?</div>
            <div class="modal-footer">
                <form id="logoutForm" method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-danger">
                        <i class="fa-solid fa-right-from-bracket me-1"></i> Logout
                    </button>
                </form>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            </div>
        </div>
    </div>
</div>

<style>
    /* Navbar above overlay & sidebar on mobile so the toggle is always tappable */
    .app-navbar {
        z-index: 100;
    }

    /* Ghost button (toggle, bell) */
    .btn-ghost {
        width: 38px;
        height: 38px;
        color: #2c3e50;
        border: 1px solid transparent;
        background: transparent;
        transition: all .18s ease;
    }

    .btn-ghost:hover {
        background: #f3f5f7;
        border-color: #e6eaee;
    }

    .btn-ghost:active {
        transform: scale(.96);
    }

    /* User button */
    .btn-user {
        padding: 6px 10px;
        border: 1px solid #e9edf1;
        background: #fff;
        color: #2c3e50;
        border-radius: 12px;
        transition: box-shadow .2s ease, transform .12s ease, border-color .2s ease;
    }

    .btn-user:hover {
        box-shadow: 0 4px 18px rgba(0, 0, 0, .06);
        border-color: #e1e6ea;
    }

    .btn-user:active {
        transform: scale(.98);
    }

    .avatar-sm {
        width: 32px;
        height: 32px;
        object-fit: cover;
    }

    /* Small badge dot */
    .badge-dot {
        position: absolute;
        top: 8px;
        right: 8px;
        width: 8px;
        height: 8px;
        border-radius: 999px;
        border: 2px solid #fff;
    }

    /* Modal polish */
    .soft-card {
        border: 1px solid #e9edf1;
        border-radius: 16px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, .08);
    }

    /* Utils */
    .xsmall {
        font-size: .75rem;
    }
</style>
