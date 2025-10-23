<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
    /* ================= SIDEBAR BASE ================= */
    #sidebar {
        width: 230px;
        height: 100vh;
        background: rgba(9, 70, 35, 0.95);
        /* dark green */
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        color: #a5a5a5ff;
        border-radius: 20px;
        margin: 10px;
        padding-top: 15px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
        transition: all 0.3s ease;
    }

    /* Collapsed Sidebar */
    #sidebar.collapsed {
        width: 75px;
    }

    /* ================= LOGO ================= */
    .sidebar-logo {
        text-align: center;
        margin-bottom: 10px;
        /* smaller gap under logo */
    }

    .sidebar-logo img {
        display: block;
        margin: 0 auto;
        /* keep logo centered */
        max-width: 130px;
        transition: all 0.3s;
    }

    #sidebar.collapsed .sidebar-logo img {
        max-width: 40px;
    }

    /* ================= NAVIGATION ================= */
    .sidebar-nav {
        list-style: none;
        margin: 1px 0 0 0;
        /* control spacing under logo */
        padding: 0 10px;
        flex-grow: 0;
        /* prevent pushing content down */
    }

    .sidebar-item {
        margin: 8px 0;
    }

    .sidebar-link {
        display: flex;
        align-items: center;
        padding: 12px 16px;
        font-size: 15px;
        color: #fff !important;
        text-decoration: none;
        border-radius: 12px;
        transition: all 0.25s ease;
        position: relative;
        margin: 4px 8px;
    }

    .sidebar-link i {
        font-size: 18px;
        margin-right: 12px;
        transition: color 0.3s ease;
    }

    /* Hover State */
    .sidebar-link:hover {
        background-color: #95a5a6 !important;
        /* lighter grey */
        color: #fff !important;
        box-shadow: 0 4px 15px rgba(255, 255, 255, 0.15);
        transform: translateX(5px);
    }

    /* Active State */
    .sidebar-link.active {
        background-color: #fff !important;
        color: #094623 !important;
        font-weight: bold;
        border-left: none !important;
        box-shadow: none !important;
    }

    .sidebar-link.active i {
        color: #094623 !important;
    }

    .sidebar-link.active::before {
        content: none !important;
    }

    /* Focus Fix */
    .sidebar-link:focus {
        outline: none !important;
        box-shadow: none !important;
    }

    /* Collapsed Text */
    #sidebar.collapsed .sidebar-link span {
        display: none;
    }

    #sidebar.collapsed .sidebar-link i {
        margin-right: 0;
    }

    /* Submenu links (same as normal links, no grey bg) */
    .sidebar-item ul .sidebar-link {
        background-color: transparent !important;
        color: #fff !important;
        border-radius: 8px;
        margin: 3px 0;
    }

    .sidebar-item ul .sidebar-link:hover {
        background-color: #95a5a6 !important;
        color: #fff !important;
    }

    #sidebar {
        transform: translateX(0);
    }

    @media (max-width: 768px) {
        #sidebar {
            transform: translateX(-100%);
        }

        #sidebar.active {
            transform: translateX(0);
        }
    }

    /* ======= MOBILE SIDEBAR BEHAVIOR ======= */
    @media (max-width: 768px) {
        #sidebar {
            position: fixed;
            top: 0;
            left: -250px;
            /* nakatago sa labas ng screen */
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

        /* Dim background overlay kapag open ang sidebar */
        body.sidebar-open::before {
            content: "";
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1040;
        }

        /* I-adjust ang main content */
        #main-content {
            margin-left: 0 !important;
            transition: none;
        }

        /* Itago ang collapse functionality sa mobile */
        #sidebar.collapsed {
            width: 230px;
        }
    }

    /* ======= HAMBURGER MENU BUTTON ======= */
    .hamburger-menu {
        display: none;
        position: fixed;
        top: 15px;
        left: 15px;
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
    }

    @media (max-width: 768px) {
        .hamburger-menu {
            display: flex;
            align-items: center;
            justify-content: center;
        }
    }

    /* ================= MAIN CONTENT ================= */
    #main-content {
        margin-left: 250px;
        transition: margin-left 0.3s ease;
        padding: 20px;
    }

    #sidebar.collapsed~#main-content {
        margin-left: 90px;
    }
</style>

<aside id="sidebar" class="js-sidebar">
    <div class="h-100 d-flex flex-column">

        <!-- Logo -->
        <div class="sidebar-logo">
            <img src="{{ asset('images/logos/logos.png') }}" alt="SR" style="width: 200px; height: auto;">
        </div>

        <!-- Menu -->
        <ul class="sidebar-nav flex-grow-1">
            <li class="sidebar-header" style="font-size: 10px; font-weight: bold;">Menu</li>

            @if (auth()->user() && auth()->user()->role === 'Admin')
                <li class="sidebar-item">
                    <a href="{{ route('admin.dashboard') }}"
                        class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="fa fa-dashboard"></i> Dashboard
                    </a>
                </li>

                <li class="sidebar-item">
                    <a href="{{ route('school_year.index') }}"
                        class="sidebar-link {{ request()->routeIs('school_year.index') ? 'active' : '' }}">
                        <i class="fa fa-clock"></i> Academic Year
                    </a>
                </li>

                <!-- Students Dropdown -->
                <li class="sidebar-item">
                    <a class="sidebar-link d-flex justify-content-between align-items-center" data-bs-toggle="collapse"
                        href="#studentsMenu" role="button" aria-expanded="false" aria-controls="studentsMenu">
                        <div><i class="far fa-smile"></i> <span>Students</span></div>
                    </a>
                    <ul class="collapse list-unstyled ps-4" id="studentsMenu">
                        <li>
                            <a href="{{ route('students_registration.index') }}"
                                class="sidebar-link {{ request()->routeIs('students_registration.index') ? 'active' : '' }}">
                                Enrollment Requests
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('students.index') }}"
                                class="sidebar-link {{ request()->routeIs('students.index') ? 'active' : '' }}">
                                Enrolled Students
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="sidebar-item">
                    <a href="{{ route('rooms.index') }}"
                        class="sidebar-link {{ request()->routeIs('rooms.index') ? 'active' : '' }}">
                        <i class="fas fa-door-open"></i> Room
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="{{ route('strands.index') }}"
                        class="sidebar-link {{ request()->routeIs('strands.index') ? 'active' : '' }}">
                        <i class="fas fa-diagram-project"></i> Strand
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="{{ route('schedule.index') }}"
                        class="sidebar-link {{ request()->routeIs('schedule.index') ? 'active' : '' }}">
                        <i class="fas fa-calendar-alt"></i> Schedule
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="{{ route('teachers.index') }}"
                        class="sidebar-link {{ request()->routeIs('teachers.index') ? 'active' : '' }}">
                        <i class="fa-solid fa-chalkboard-user"></i> Teachers
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="{{ route('sections.index') }}"
                        class="sidebar-link {{ request()->routeIs('sections.index') ? 'active' : '' }}">
                        <i class="fas fa-book-reader"></i> Section
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="{{ route('subjects.index') }}"
                        class="sidebar-link {{ request()->routeIs('subjects.index') ? 'active' : '' }}">
                        <i class="fas fa-book"></i> Subject
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="{{ route('users.index') }}"
                        class="sidebar-link {{ request()->routeIs('users.index') ? 'active' : '' }}">
                        <i class="fas fa-users"></i> Users
                    </a>
                </li>
            @elseif(auth()->user() && auth()->user()->role === 'Registrar')
                <li class="sidebar-item">
                    <a href="{{ route('dashboard') }}"
                        class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="fa-solid fa-list pe-2"></i> Dashboard
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="{{ route('students_registration.index') }}"
                        class="sidebar-link {{ request()->routeIs('students_registration.index') ? 'active' : '' }}">
                        <i class="fa-solid fa-users pe-2"></i> Student Enroll List
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="{{ route('students.index') }}"
                        class="sidebar-link {{ request()->routeIs('students.index') ? 'active' : '' }}">
                        <i class="fa-solid fa-users pe-2"></i> Enrolled Students
                    </a>
                </li>
            @elseif(auth()->user() && auth()->user()->role === 'Academic Head')
                <li class="sidebar-item">
                    <a href="{{ route('dashboard') }}"
                        class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="fa-solid fa-list pe-2"></i> Dashboard
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="{{ route('schedule.index') }}"
                        class="sidebar-link {{ request()->routeIs('schedule.index') ? 'active' : '' }}">
                        <i class="bi bi-calendar-check"></i> Manage Schedules
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="{{ route('sections.index') }}"
                        class="sidebar-link {{ request()->routeIs('sections.index') ? 'active' : '' }}">
                        <i class="fa-solid fa-chalkboard-user"></i> Manage Sections
                    </a>
                </li>
            @elseif(auth()->user() && auth()->user()->role === 'Teacher')
                <li class="sidebar-item">
                    <a href="{{ route('dashboard') }}"
                        class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="fa-solid fa-list pe-2"></i> Dashboard
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="{{ route('subjects.index') }}"
                        class="sidebar-link {{ request()->routeIs('subjects.index') ? 'active' : '' }}">
                        <i class="fa-solid fa-chalkboard-user"></i> My Subjects
                    </a>
                </li>
            @elseif(auth('students')->check())
                <li class="sidebar-item">
                    <a href="{{ route('student.dashboard') }}"
                        class="sidebar-link {{ request()->routeIs('student.dashboard') ? 'active' : '' }}">
                        <i class="fa-solid fa-home"></i>
                        Home
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="{{ route('student.subjects') }}"
                        class="sidebar-link {{ request()->routeIs('student.subjects') ? 'active' : '' }}">
                        <i class="fa-solid fa-chalkboard-user"></i>
                        Subjects
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="{{ route('student.schedule') }}"
                        class="sidebar-link {{ request()->routeIs('student.schedule') ? 'active' : '' }}">
                        <i class="bi bi-calendar-check"></i>
                        View Schedule
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="{{ route('student.enrollment-status') }}"
                        class="sidebar-link {{ request()->routeIs('student.enrollment-status') ? 'active' : '' }}">
                        <i class="fa-solid fa-graduation-cap"></i>
                        Enrollment Status
                    </a>
                </li>
            @endif
        </ul>
    </div>
</aside>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const sidebar = document.getElementById("sidebar");
        const toggleButton = document.querySelector(
            "#sidebarToggle, .toggle-btn, .hamburger"); // flexible selector

        if (toggleButton) {
            toggleButton.addEventListener("click", function(e) {
                e.stopPropagation(); // prevent click bubbling
                sidebar.classList.toggle("active");
                document.body.classList.toggle("sidebar-open");
            });
        }

        // Close sidebar when clicking outside
        document.addEventListener("click", function(e) {
            if (
                document.body.classList.contains("sidebar-open") &&
                !sidebar.contains(e.target) &&
                !e.target.closest("#sidebarToggle, .toggle-btn, .hamburger")
            ) {
                sidebar.classList.remove("active");
                document.body.classList.remove("sidebar-open");
            }
        });
    });

    document.addEventListener("DOMContentLoaded", function() {
        const sidebar = document.getElementById("sidebar");
        const desktopToggle = document.querySelector("#sidebarToggle, .toggle-btn"); // para sa desktop toggle

        // Mobile toggle functionality
        if (mobileToggle) {
            mobileToggle.addEventListener("click", function(e) {
                e.stopPropagation();
                sidebar.classList.toggle("active");
                document.body.classList.toggle("sidebar-open");
            });
        }

        // Desktop toggle functionality (kung meron)
        if (desktopToggle) {
            desktopToggle.addEventListener("click", function(e) {
                e.stopPropagation();
                sidebar.classList.toggle("collapsed");
            });
        }

        // I-auto close ang sidebar kapag nag-resize ng window
        window.addEventListener("resize", function() {
            if (window.innerWidth > 768) {
                sidebar.classList.remove("active");
                document.body.classList.remove("sidebar-open");
            }
        });
    });
</script>
