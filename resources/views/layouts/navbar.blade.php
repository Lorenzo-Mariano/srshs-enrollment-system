<nav class="navbar navbar-expand app-navbar sticky-top bg-transparent">
    <div class="container-fluid gap-2">

        <!-- Sidebar toggle - Updated for both mobile & desktop -->
        <button class="hamburger-menu" id="mobileSidebarToggle">
            <i class="bi bi-list"></i>
        </button>

        <div class="ms-auto d-flex align-items-center gap-2">
            <!-- Notifications -->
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
                        <hr class="dropdown-divider">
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

<!-- Logout Modal -->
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
    /* Navbar overlay - BALIK SA ORIGINAL */
    .app-navbar {
        z-index: 1200;
        background: transparent !important;
        backdrop-filter: none;
        -webkit-backdrop-filter: none;
        border-bottom: none;
    }

    /* ======= HAMBURGER MENU BUTTON - BALIK SA ORIGINAL ======= */
    .hamburger-menu {
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        z-index: 1060;
        background: #094623;
        border: none;
        border-radius: 8px;
        width: 45px;
        height: 45px;
        color: white;
        font-size: 24px;
        cursor: pointer;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        transition: all 0.3s ease;
    }

    @media (min-width: 769px) {
        .hamburger-menu:hover {
            background: #0d5b2d;
            transform: scale(1.05);
        }

        .hamburger-menu:active {
            transform: scale(0.95);
        }
    }


    @media (max-width: 768px) {
        .hamburger-menu {
            position: relative;
            top: 0;
            left: 0;
        }

        /* Optional: Adjust navbar padding for mobile */
        .app-navbar .container-fluid {
            padding-left: 15px;
            padding-right: 15px;
        }
    }

    /* Ghost button (toggle, bell) - BALIK SA ORIGINAL */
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

    /* User button - BALIK SA ORIGINAL */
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

    /* Small badge dot - BALIK SA ORIGINAL */
    .badge-dot {
        position: absolute;
        top: 8px;
        right: 8px;
        width: 8px;
        height: 8px;
        border-radius: 999px;
        border: 2px solid #fff;
    }

    /* Modal polish - BALIK SA ORIGINAL */
    .soft-card {
        border: 1px solid #e9edf1;
        border-radius: 16px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, .08);
    }

    /* Utils - BALIK SA ORIGINAL */
    .xsmall {
        font-size: .75rem;
    }

    /* ======= SIDEBAR MOBILE STYLES - BALIK SA ORIGINAL ======= */
    @media (max-width: 768px) {
        #sidebar {
            position: fixed;
            top: 0;
            left: -250px;
            width: 230px;
            height: 100vh;
            z-index: 1050;
            transition: all 0.3s ease-in-out;
            border-radius: 0;
            margin: 0;
        }

        /* Sidebar open state */
        #sidebar.active {
            left: 0;
        }

        /* Dim background overlay when sidebar is open */
        body.sidebar-open::before {
            content: "";
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1040;
        }

        /* Adjust main content for mobile */
        #main-content {
            margin-left: 0 !important;
            transition: none;
        }
    }

    /* ======= MAIN CONTENT ADJUSTMENTS - BALIK SA ORIGINAL ======= */
    #main-content {
        margin-left: 250px;
        transition: margin-left 0.3s ease;
        padding: 20px;
    }

    #sidebar.collapsed~#main-content {
        margin-left: 90px;
    }

    @media (max-width: 768px) {
        #main-content {
            margin-left: 0 !important;
            padding-top: 20px;
        }
    }

    /* ======= DROPDOWN CHEVRON ANIMATION ======= */
    .rotate-180 {
        transform: rotate(180deg);
        transition: transform 0.3s ease;
    }
</style>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const sidebar = document.getElementById("sidebar");
        const mobileToggle = document.getElementById("mobileSidebarToggle");

        console.log("Script loaded - Sidebar:", sidebar, "Toggle:", mobileToggle);

        // Mobile toggle functionality - FIXED
        if (mobileToggle) {
            mobileToggle.addEventListener("click", function(e) {
                e.stopPropagation();
                console.log("Toggle clicked - Window width:", window.innerWidth);

                if (window.innerWidth <= 768) {
                    // Mobile behavior - slide in/out
                    console.log("Mobile behavior - toggling active");
                    sidebar.classList.toggle("active");
                    document.body.classList.toggle("sidebar-open");
                } else {
                    // Desktop behavior - collapse/expand
                    console.log("Desktop behavior - toggling collapsed");
                    sidebar.classList.toggle("collapsed");
                }
            });
        } else {
            console.error("Mobile toggle button not found!");
        }

        // Close sidebar when clicking outside (mobile only) - FIXED
        document.addEventListener("click", function(e) {
            if (window.innerWidth <= 768) {
                if (document.body.classList.contains("sidebar-open") &&
                    !sidebar.contains(e.target) &&
                    !e.target.closest("#mobileSidebarToggle")) {
                    console.log("Closing sidebar - click outside");
                    sidebar.classList.remove("active");
                    document.body.classList.remove("sidebar-open");
                }
            }
        });

        // Auto close sidebar when resizing to desktop - FIXED
        window.addEventListener("resize", function() {
            console.log("Window resized - width:", window.innerWidth);
            if (window.innerWidth > 768) {
                sidebar.classList.remove("active");
                document.body.classList.remove("sidebar-open");
            }
        });

        // Handle dropdown menus in sidebar - FIXED
        const dropdownToggles = document.querySelectorAll('[data-bs-toggle="collapse"]');
        dropdownToggles.forEach(toggle => {
            toggle.addEventListener('click', function() {
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.classList.toggle('show');

                    // Rotate chevron icon
                    const chevron = this.querySelector('.bi-chevron-down');
                    if (chevron) {
                        chevron.classList.toggle('rotate-180');
                    }
                }
            });
        });
    });
</script>
