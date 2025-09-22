<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
@vite([])
<aside id="sidebar" class="js-sidebar">
    <div class="h-100 d-flex flex-column">
        <div class="sidebar-logo">
            <img src="{{ asset('images/logos/logos.png') }}" alt="SR" style="width: 200px; height: auto;">
        </div>
        <ul class="sidebar-nav flex-grow-1">
            <li class="sidebar-header" style="font-size: 20px; font-weight: bold;">
             Menu
            </li>
            @if(Auth::guard('web')->check() && Auth::guard('web')->user()->role === 'Admin')
                <li class="sidebar-item">
                    <a href="/admin/dashboard" class="sidebar-link {{ request()->is('/admin/dashboard') ? 'active' : '' }}">
                        <i class="fa-solid fa-list pe-2"></i>
                        Dashboard
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="/admin/students_registration" class="sidebar-link {{ request()->is('/admin/students_registration') ? 'active' : '' }}">
                        <i class="fa-solid fa-users pe-2"></i>
                        Enrollment Requests
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="/admin/students" class="sidebar-link {{ request()->is('/admin/students') ? 'active' : '' }}">
                        <i class="fa-solid fa-users pe-2"></i>
                        Enrolled Students
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="/admin/rooms" class="sidebar-link {{ request()->is('/admin/rooms') ? 'active' : '' }}">
                        <i class="fa-solid fa-users pe-2"></i>
                        Room
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="/admin/strands" class="sidebar-link {{ request()->is('/admin/strands') ? 'active' : '' }}">
                        <i class="fa-solid fa-list"></i>
                        Strand
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="/admin/schedule" class="sidebar-link {{ request()->is('/admin/schedule') ? 'active' : '' }}">
                        <i class="bi bi-calendar-check"></i>
                        Schedule
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="/admin/teachers" class="sidebar-link {{ request()->is('/admin/teachers') ? 'active' : '' }}">
                        <i class="fa-solid fa-chalkboard-user"></i>
                        Teachers
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="/admin/sections" class="sidebar-link {{ request()->is('/admin/sections') ? 'active' : '' }}">
                        <i class="fa-solid fa-chalkboard-user"></i>
                        Section
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="/admin/subjects" class="sidebar-link {{ request()->is('/admin/subjects') ? 'active' : '' }}">
                        <i class="fa-solid fa-chalkboard-user"></i>
                        Subject
                    </a>
                </li>
            @elseif(Auth::guard('students')->check())
                <li class="sidebar-item">
                    <a href="/student/dashboard" class="sidebar-link {{ request()->is('student/dashboard') ? 'active' : '' }}">
                        <i class="fa-solid fa-home"></i>
                        Home
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="{{ route('student.subjects') }}" class="sidebar-link {{ request()->routeIs('student.subjects') ? 'active' : '' }}">
                        <i class="fa-solid fa-chalkboard-user"></i>
                        Subjects
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="{{ route('student.schedule') }}" class="sidebar-link {{ request()->routeIs('student.schedule') ? 'active' : '' }}">
                        <i class="bi bi-calendar-check"></i>
                        View Schedule
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="{{ route('student.enrollment-status') }}" class="sidebar-link {{ request()->is('student/enrollment-status') ? 'active' : '' }}">
                        <i class="fa-solid fa-graduation-cap"></i>
                        Enrollment Status
                    </a>
                </li>
            @elseif(Auth::guard('teachers')->check())
                <li class="sidebar-item">
                    <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="fa-solid fa-list pe-2"></i>
                        Dashboard
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="{{ route('teacher.subjects') }}" class="sidebar-link {{ request()->routeIs('teacher.subjects') ? 'active' : '' }}">
                        <i class="fa-solid fa-chalkboard-user"></i>
                        My Subjects
                    </a>
                </li>
            @elseif(Auth::guard('web')->check() && Auth::guard('web')->user()->role === 'Operator')
                <li class="sidebar-item">
                    <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="fa-solid fa-list pe-2"></i>
                        Dashboard
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="{{ route('students.index') }}" class="sidebar-link {{ request()->routeIs('students.index') ? 'active' : '' }}">
                        <i class="fa-solid fa-users pe-2"></i>
                        Student List
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="{{ route('room.index') }}" class="sidebar-link {{ request()->routeIs('room.index') ? 'active' : '' }}">
                        <i class="fa-solid fa-users pe-2"></i>
                        Room List
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="{{ route('strand.index') }}" class="sidebar-link {{ request()->routeIs('strand.index') ? 'active' : '' }}">
                        <i class="fa-solid fa-list"></i>
                        Strand List
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="{{ route('schedule.index') }}" class="sidebar-link {{ request()->routeIs('schedule.index') ? 'active' : '' }}">
                        <i class="bi bi-calendar-check"></i>
                        Schedule List
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="{{ route('teachers.index') }}" class="sidebar-link {{ request()->routeIs('teachers.index') ? 'active' : '' }}">
                        <i class="fa-solid fa-chalkboard-user"></i>
                        Teachers List
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="{{ route('sections.index') }}" class="sidebar-link {{ request()->routeIs('sections.index') ? 'active' : '' }}">
                        <i class="fa-solid fa-chalkboard-user"></i>
                        Section List
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="{{ route('subjects.index') }}" class="sidebar-link {{ request()->routeIs('subjects.index') ? 'active' : '' }}">
                        <i class="fa-solid fa-chalkboard-user"></i>
                        Subject List
                    </a>
                </li>
            @elseif(Auth::guard('web')->check() && Auth::guard('web')->user()->role === 'Registrar')
                <li class="sidebar-item">
                    <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="fa-solid fa-list pe-2"></i>
                        Dashboard
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="{{ route('students_registration.index') }}" class="sidebar-link {{ request()->routeIs('students_registration.index') ? 'active' : '' }}">
                        <i class="fa-solid fa-users pe-2"></i>
                        Student Enroll List
                    </a>
                </li>
            @elseif(Auth::guard('web')->check() && Auth::guard('web')->user()->role === 'Cashier')
                <li class="sidebar-item">
                    <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="fa-solid fa-list pe-2"></i>
                        Dashboard
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="{{ route('schedule.index') }}" class="sidebar-link {{ request()->routeIs('schedule.index') ? 'active' : '' }}">
                        <i class="bi bi-calendar-check"></i>
                        Manage Schedules
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="{{ route('sections.index') }}" class="sidebar-link {{ request()->routeIs('sections.index') ? 'active' : '' }}">
                        <i class="fa-solid fa-chalkboard-user"></i>
                        Manage Sections
                    </a>
                </li>

            @elseif(auth()->user() && auth()->user()->role === 'Teacher')
                <li class="sidebar-item">
                    <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="fa-solid fa-list pe-2"></i>
                        Dashboard
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="{{ route('subjects.index') }}" class="sidebar-link {{ request()->routeIs('subjects.index') ? 'active' : '' }}">
                        <i class="fa-solid fa-chalkboard-user"></i>
                        My Subjects
                    </a>
                </li>

            @elseif(auth()->user() && auth()->user()->role === 'Students')
                <li class="sidebar-item">
                    <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="fa-solid fa-list pe-2"></i>
                        Dashboard
                    </a>
                </li>
                <li class="sidebar-item">
                    <a href="{{ route('schedule.index') }}" class="sidebar-link {{ request()->routeIs('schedule.index') ? 'active' : '' }}">
                        <i class="bi bi-calendar-check"></i>
                        My Schedule
                    </a>
                </li>
            @endif
        </ul>

        <!-- User Profile Section at Bottom -->
        <div class="sidebar-bottom border-top py-2">
            <div class="dropdown">
                <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle px-3" data-bs-toggle="dropdown">
                    <img src="{{ asset('images/logos/logos.png') }}" class="rounded-circle me-2" width="32" height="32" alt="Profile">
                    <span class="text-white">
                        @if(Auth::guard('web')->check())
                            {{ Auth::guard('web')->user()->name }}
                        @elseif(Auth::guard('students')->check())
                            @php
                                $student = Auth::guard('students')->user();
                                $registration = \App\Models\StudentRegistration::find($student->RegistrationID);
                            @endphp
                            {{ $registration ? $registration->FirstName . ' ' . $registration->LastName : 'Student' }}
                        @elseif(Auth::guard('teachers')->check())
                            {{ Auth::guard('teachers')->user()->name ?? 'Teacher' }}
                        @else
                            Guest
                        @endif
                    </span>
                </a>
                <ul class="dropdown-menu dropdown-menu-dark">
                    <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profile</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <a href="{{ route('logout') }}" class="dropdown-item"
                               onclick="event.preventDefault(); this.closest('form').submit();">
                                Logout
                            </a>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</aside>
