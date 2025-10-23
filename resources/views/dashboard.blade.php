<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SRSHS Dashboard</title>

    <!-- Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <!-- Font Awesome -->
    <script src="https://kit.fontawesome.com/ae360af17e.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="icon" href="{{ asset('images/logos/logos.png') }}" type="image/png" sizes="32x50">
    <link rel="stylesheet" href="{{ asset('css/admin-dash.css') }}">

    <script src=" https://cdn.jsdelivr.net/npm/chart.js@4.5.1/dist/chart.umd.min.js "></script>

</head>

<body>
    <div class="wrapper">
        @include('layouts.sidebar')

        <div class="main">
            @include('layouts.navbar')

            <main class="content px-3 py-4">
                <div class="container-fluid">

                    <!-- Header: Admin Dashboard (left) + School Year (right) -->
                    <div class="page-header mb-4">
                        <h3 class="fw-bold">Admin Dashboard</h3>

                        <form method="GET" action="{{ route('admin.dashboard') }}" class="header-controls">
                            <label for="school_year_id" class="fw-semibold">School Year</label>
                            <select id="school_year_id" name="school_year_id"
                                class="form-select form-select-sm w-auto select-designed select-compact"
                                onchange="this.form.submit()">
                                @foreach ($schoolYears as $sy)
                                    <option value="{{ $sy->id }}"
                                        {{ $sy->id == $selectedSchoolYearId ? 'selected' : '' }}>
                                        SY {{ $sy->start }} - {{ $sy->end }}
                                        @if ($sy->is_current)
                                            (Current)
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                        </form>
                    </div>


                    <!-- Summary Totals -->
                    <div class="row">
                        <!-- Total Students Enrolled -->
                        <div class="col-md-3 mb-3">
                            <div class="card shadow-sm border-0 h-100" style="cursor:pointer"
                                onclick="window.location='{{ route('students.index') }}'">
                                <div class="card-body position-relative text-center">
                                    <i class="fa-solid fa-user-check text-primary position-absolute"
                                        style="top: 10px; right: 10px; font-size: 20px;"></i>

                                    <div class="display-6 fw-bold text-dark">{{ $totalStudents }}</div>
                                    <h6 class="fw-semibold text-muted mt-2">Total Students Enrolled</h6>
                                </div>
                            </div>
                        </div>

                        <!-- Total Teachers -->
                        <div class="col-md-3 mb-3">
                            <div class="card shadow-sm border-0 h-100" style="cursor:pointer"
                                onclick="window.location='{{ route('teachers.index') }}'">
                                <div class="card-body position-relative text-center">
                                    <i class="fa-solid fa-chalkboard-user text-success position-absolute"
                                        style="top: 10px; right: 10px; font-size: 20px;"></i>

                                    <div class="display-6 fw-bold text-dark">{{ $totalTeachers }}</div>
                                    <h6 class="fw-semibold text-muted mt-2">Total Teachers</h6>
                                </div>
                            </div>
                        </div>

                        <!-- Total Student Requests -->
                        <div class="col-md-3 mb-3">
                            <div class="card shadow-sm border-0 h-100" style="cursor:pointer"
                                onclick="window.location='{{ route('students_registration.index') }}'">
                                <div class="card-body position-relative text-center">
                                    <i class="fa-solid fa-user-clock text-info position-absolute"
                                        style="top: 10px; right: 10px; font-size: 20px;"></i>

                                    <div class="display-6 fw-bold text-dark">{{ $totalRequest }}</div>
                                    <h6 class="fw-semibold text-muted mt-2">Total Students Request</h6>
                                </div>
                            </div>
                        </div>

                        <!-- Total Sections -->
                        <div class="col-md-3 mb-3">
                            <div class="card shadow-sm border-0 h-100" style="cursor:pointer"
                                onclick="window.location='{{ route('sections.index') }}'">
                                <div class="card-body position-relative text-center">
                                    <i class="fa-solid fa-layer-group text-danger position-absolute"
                                        style="top: 10px; right: 10px; font-size: 20px;"></i>

                                    <div class="display-6 fw-bold text-dark">{{ $totalSection }}</div>
                                    <h6 class="fw-semibold text-muted mt-2">Total Sections</h6>
                                </div>
                            </div>
                        </div>

                        <!-- Total Rooms -->
                        <div class="col-md-3 mb-3">
                            <div class="card shadow-sm border-0 h-100" style="cursor:pointer"
                                onclick="window.location='{{ route('rooms.index') }}'">
                                <div class="card-body position-relative text-center">
                                    <i class="fa-solid fa-door-open text-warning position-absolute"
                                        style="top: 10px; right: 10px; font-size: 20px;"></i>

                                    <div class="display-6 fw-bold text-dark">{{ $totalRooms }}</div>
                                    <h6 class="fw-semibold text-muted mt-2">Total Rooms</h6>
                                </div>
                            </div>
                        </div>

                        <!-- Total Strands -->
                        <div class="col-md-3 mb-3">
                            <div class="card shadow-sm border-0 h-100" style="cursor:pointer"
                                onclick="window.location='{{ route('strands.index') }}'">
                                <div class="card-body position-relative text-center">
                                    <i class="fa-solid fa-diagram-project text-secondary position-absolute"
                                        style="top: 10px; right: 10px; font-size: 20px;"></i>

                                    <div class="display-6 fw-bold text-dark">{{ $totalStrands }}</div>
                                    <h6 class="fw-semibold text-muted mt-2">Total Strands</h6>
                                </div>
                            </div>
                        </div>

                        <!-- Total Users -->
                        <div class="col-md-3 mb-3">
                            <div class="card shadow-sm border-0 h-100" style="cursor:pointer"
                                onclick="window.location='{{ route('users.index') }}'">
                                <div class="card-body position-relative text-center">
                                    <i class="fa-solid fa-users text-primary position-absolute"
                                        style="top: 10px; right: 10px; font-size: 20px;"></i>

                                    <div class="display-6 fw-bold text-dark">{{ $totalUsers }}</div>
                                    <h6 class="fw-semibold text-muted mt-2">Total Users</h6>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Enrollment Trends Chart -->
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <div class="col-md-12 mb-4">
                                <div class="card shadow-sm border-0 h-100">
                                    <div
                                        class="card-header bg-secondary text-white fw-bold d-flex justify-content-between align-items-center">
                                        <span>Enrolled Students</span>
                                        <div class="d-flex gap-2 align-items-center">
                                            <select id="trendYearFilter"
                                                class="form-select form-select-sm w-auto select-designed select-compact">
                                                <option value="all" selected>All Years</option>
                                                @foreach (array_keys($enrollmentTrend) as $year)
                                                    <option value="{{ $year }}">{{ $year }}</option>
                                                @endforeach
                                            </select>
                                            <span class="text-white small me-1">Period:</span>
                                            <select id="trendStartMonthFilter"
                                                class="form-select form-select-sm w-auto select-designed select-compact">
                                                @foreach (['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'] as $index => $month)
                                                    <option value="{{ $index + 1 }}"
                                                        {{ $index == 0 ? 'selected' : '' }}>{{ $month }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <span class="text-white mx-1">-</span>
                                            <select id="trendEndMonthFilter"
                                                class="form-select form-select-sm w-auto select-designed select-compact">
                                                @foreach (['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'] as $index => $month)
                                                    <option value="{{ $index + 1 }}"
                                                        {{ $index == 11 ? 'selected' : '' }}>{{ $month }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="card-body chart-container">
                                        <canvas id="trendChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Strand Distribution Chart -->
                    <div class="row mt-4">
                        <!-- Enrollment by Strand (left) -->
                        <div class="col-md-7 mb-4">
                            <div class="card shadow-sm border-0 h-100">
                                <div
                                    class="card-header bg-primary text-white fw-bold d-flex justify-content-between align-items-center">
                                    <span>Enrollment by Strand</span>
                                    <div class="d-flex gap-2">
                                        <select id="strandGradeFilter"
                                            class="form-select form-select-sm w-auto select-designed select-compact">
                                            <option value="all">All Grade Levels</option>
                                            <option value="Grade 11">Grade 11</option>
                                            <option value="Grade 12">Grade 12</option>
                                        </select>
                                        <select id="strandGenderFilter"
                                            class="form-select form-select-sm w-auto select-designed select-compact">
                                            <option value="all">All Genders</option>
                                            <option value="Male">Male</option>
                                            <option value="Female">Female</option>
                                        </select>
                                        <select id="strandClusterFilter"
                                            class="form-select form-select-sm w-auto select-designed select-compact">
                                            <option value="all">All Clusters</option>
                                            <option value="Academic">Academic Only</option>
                                            <option value="TechPro">TechPro Only</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="card-body chart-container">
                                    <canvas id="strandChart"></canvas>
                                </div>
                            </div>
                        </div>

                        <!-- 4Ps Proportion (right) -->
                        <div class="col-md-5 mb-4">
                            <div class="card shadow-sm border-0 h-100">
                                <div
                                    class="card-header bg-dark text-white fw-bold d-flex justify-content-between align-items-center">
                                    <span>4Ps Beneficiaries</span>
                                    <div class="d-flex gap-2">
                                        <select id="is4psGradeFilter"
                                            class="form-select form-select-sm w-auto select-designed select-compact">
                                            <option value="all">All Grade Levels</option>
                                            <option value="Grade 11">Grade 11</option>
                                            <option value="Grade 12">Grade 12</option>
                                        </select>
                                        <select id="is4psStrandFilter"
                                            class="form-select form-select-sm w-auto select-designed select-compact">
                                            <option value="all">All Strands</option>
                                            <optgroup label="Academic">
                                                @foreach ($strands as $strand)
                                                    @if ($strand['cluster'] === 'Academic')
                                                        <option value="{{ $strand['StrandID'] }}">
                                                            {{ $strand['Strand_Name'] }}</option>
                                                    @endif
                                                @endforeach
                                                <option value="Academic">All Academic</option>
                                            </optgroup>
                                            <optgroup label="TechPro">
                                                @foreach ($strands as $strand)
                                                    @if ($strand['cluster'] === 'TechPro')
                                                        <option value="{{ $strand['StrandID'] }}">
                                                            {{ $strand['Strand_Name'] }}</option>
                                                    @endif
                                                @endforeach
                                                <option value="TechPro">All TechPro</option>
                                            </optgroup>
                                        </select>
                                    </div>
                                </div>
                                <div class="card-body chart-container">
                                    <canvas id="is4psChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Charts Section -->
                    <div class="row mt-4">
                        <!-- Strand Chart -->
                        <div class="col-md-4 mb-4">
                            <div class="card shadow-sm border-0 h-100">
                                <div class="card-header bg-primary text-white fw-bold">Enrollment per Cluster</div>
                                <div class="card-body chart-container">
                                    <canvas id="clusterChart"></canvas>
                                </div>
                            </div>
                        </div>

                        <!-- Enrollment Status -->
                        <div class="col-md-4 mb-4">
                            <div class="card shadow-sm border-0 h-100">
                                <div class="card-header bg-warning text-white fw-bold">Enrollment Request Status</div>
                                <div class="card-body chart-container">
                                    <canvas id="statusChart"></canvas>
                                </div>
                            </div>
                        </div>

                        <!-- Gender Chart -->
                        <div class="col-md-4 mb-4">
                            <div class="card shadow-sm border-0 h-100">
                                <div class="card-header bg-info text-white fw-bold">Gender Distribution</div>
                                <div class="card-body chart-container">
                                    <canvas id="genderChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Active Users Chart -->
                    <div class="row mt-4">
                        <div class="col-md-12 mb-4">
                            <div class="card shadow-sm border-0 h-100">
                                <div
                                    class="card-header bg-info text-white fw-bold d-flex justify-content-between align-items-center">
                                    <span>Active Users</span>
                                    <div class="d-flex gap-2">
                                        <select id="activeUsersTimeRange"
                                            class="form-select form-select-sm w-auto select-designed select-compact">
                                            <option value="7">Last Week</option>
                                            <option value="14">Last 2 Weeks</option>
                                            <option value="30" selected>Last Month</option>
                                        </select>
                                        <select id="activeUsersRoleFilter"
                                            class="form-select form-select-sm w-auto select-designed select-compact">
                                            <option value="all">All Users</option>
                                            <option value="Admin">Admins</option>
                                            <option value="Students">All Students</option>
                                            <option value="Grade11">Grade 11</option>
                                            <option value="Grade12">Grade 12</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="card-body chart-container">
                                    <canvas id="activeUsersChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Age Distribution -->
                    <div class="row mt-4">
                        <div class="col-md-12 mb-4">
                            <div class="card shadow-sm border-0 h-100">
                                <div
                                    class="card-header bg-success text-white fw-bold d-flex justify-content-between align-items-center">
                                    <span>Student Age & Gender Distribution</span>
                                    <div class="d-flex gap-2">
                                        <select id="ageGradeFilter"
                                            class="form-select form-select-sm w-auto select-designed select-compact">
                                            <option value="all">All Grade Levels</option>
                                            <option value="Grade 11">Grade 11</option>
                                            <option value="Grade 12">Grade 12</option>
                                        </select>
                                        <select id="ageStrandFilter"
                                            class="form-select form-select-sm w-auto select-designed select-compact">
                                            <option value="all">All Strands</option>
                                            <optgroup label="Academic">
                                                @foreach ($strands as $strand)
                                                    @if ($strand['cluster'] === 'Academic')
                                                        <option value="{{ $strand['StrandID'] }}">
                                                            {{ $strand['Strand_Name'] }}</option>
                                                    @endif
                                                @endforeach
                                                <option value="Academic">All Academic</option>
                                            </optgroup>
                                            <optgroup label="TechPro">
                                                @foreach ($strands as $strand)
                                                    @if ($strand['cluster'] === 'TechPro')
                                                        <option value="{{ $strand['StrandID'] }}">
                                                            {{ $strand['Strand_Name'] }}</option>
                                                    @endif
                                                @endforeach
                                                <option value="TechPro">All TechPro</option>
                                            </optgroup>
                                        </select>
                                    </div>
                                </div>
                                <div class="card-body chart-container">
                                    <canvas id="ageChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Address Distribution Charts -->
                    <div class="row mt-4">
                        <div class="col-md-12 mb-4">
                            <div class="card shadow-sm border-0 h-100">
                                <div
                                    class="card-header bg-success text-white fw-bold d-flex justify-content-between align-items-center">
                                    <span>Student Geographic Distribution</span>
                                    <div class="d-flex gap-2">
                                        <select id="addressChartType"
                                            class="form-select form-select-sm w-auto select-designed select-compact">
                                            <option value="city">By City / Municipality</option>
                                            <option value="province">By Province</option>
                                        </select>
                                        <select id="addressChartDisplay"
                                            class="form-select form-select-sm w-auto select-designed select-compact">
                                            <option value="bar">Bar Chart</option>
                                            <option value="pie">Pie Chart</option>
                                            <option value="doughnut">Doughnut Chart</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="card-body chart-container">
                                    <canvas id="addressChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
            </main>

            <!-- Footer -->
            @include('layouts.footer')
        </div>
    </div>

    <script>
        const totalAcademics = {{ $totalAcademics }};
        const totalTechpro = {{ $totalTechpro }};
        const totalBoys = {{ $totalBoys }};
        const totalGirls = {{ $totalGirls }};
        const pendingCount = {{ $pendingCount }};
        const approvedCount = {{ $approvedCount }};
        const rejectedCount = {{ $rejectedCount }};

        const enrollmentTrend = @json($enrollmentTrend);
        const ageDistribution = @json($ageDistribution);

        // Age Distribution Chart
        const ageDistributionData = @json($ageDistributionData);
        const initialAgeDistribution = @json($ageDistribution);

        // Active Users Chart
        const fullActiveUsersData = @json($activeUsersData);
        let activeUsersData = fullActiveUsersData.slice(-30); // Default to last 30 days

        // Strand Distribution Chart
        const strandDistributionData = @json($strandDistributionData);
        const initialStrandDistribution = @json($initialStrandDistribution);

        // 4Ps Data
        const is4psData = @json($is4psData);

        const addressDistribution = @json($addressDistribution);
        const topProvinces = @json($topProvinces);
    </script>

    <script src="{{ asset('js/script.js') }}"></script>
    <script src="{{ asset('js/admin-dash/activeUsersChart.js') }}"></script>
    <script src="{{ asset('js/admin-dash/trendChart.js') }}"></script>
    <script src="{{ asset('js/admin-dash/strandChart.js') }}"></script>
    <script src="{{ asset('js/admin-dash/clusterChart.js') }}"></script>
    <script src="{{ asset('js/admin-dash/statusChart.js') }}"></script>
    <script src="{{ asset('js/admin-dash/genderChart.js') }}"></script>
    <script src="{{ asset('js/admin-dash/ageChart.js') }}"></script>
    <script src="{{ asset('js/admin-dash/addressChart.js') }}"></script>
    <script src="{{ asset('js/admin-dash/is4psChart.js') }}"></script>

</body>

</html>
