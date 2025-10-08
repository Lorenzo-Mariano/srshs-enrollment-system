<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SRSHS Dashboard</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <!-- Font Awesome -->
    <script src="https://kit.fontawesome.com/ae360af17e.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="icon" href="{{ asset('images/logos/logos.png') }}" type="image/png" sizes="32x50">

    <style>
        body {
            background-color: #f8f9fa;
            color: #2c3e50;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 0;
        }

        /* Page Header (Title left, Year right) */
        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            background: #ffffff;
            border: 1px solid #e9ecef;
            border-radius: 16px;
            padding: 14px 18px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }
        .page-header h3 {
            margin: 0;
        }
        .header-controls {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .header-controls label {
            font-weight: 600;
            margin: 0;
            color: #495057;
        }
        .header-controls .form-select {
            min-width: 220px;
        }

        /* Designed dropdown (compact, custom arrow, minimal padding) */
        .select-designed {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            background-color: #ffffff;
            color: #2c3e50;
            border: 1.5px solid #d0d7de;
            border-radius: 12px;
            transition: border-color .2s ease, box-shadow .2s ease, background-color .2s ease;
            background-image: url("data:image/svg+xml;utf8,<svg fill='none' stroke='%2309776a' stroke-width='2' viewBox='0 0 24 24' xmlns='http://www.w3.org/2000/svg'><path d='M6 9l6 6 6-6'/></svg>");
            background-repeat: no-repeat;
            background-position: right 10px center;
            background-size: 16px 16px;
        }
        .select-designed:hover {
            border-color: #b6c2cd;
        }
        .select-designed:focus {
            outline: none;
            border-color: #09776a;
            box-shadow: 0 0 0 4px rgba(9, 119, 106, 0.15);
        }
        /* Compact variant: halos walang padding, maliit ang taas */
        .select-compact {
            height: 34px;
            line-height: 34px;
            padding: 0 32px 0 10px; /* minimal lang, to prevent clipping */
            font-size: .9rem;
        }
        /* For Firefox option baseline alignment */
        @-moz-document url-prefix() {
            .select-compact {
                padding-top: 0;
                padding-bottom: 0;
            }
        }
        .select-designed:disabled {
            background-color: #f3f4f6;
            color: #9aa2a9;
            border-color: #e5e7eb;
            cursor: not-allowed;
        }

        /* Card Styles */
        .card {
            border-radius: 16px;
            border: none;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            background: #fff;
        }

        .card:hover {
            transform: translateY(-6px);
            box-shadow: 0 8px 18px rgba(0, 0, 0, 0.15);
        }

        .card-header {
            font-weight: 600;
            font-size: 1.1rem;
            background: linear-gradient(135deg, #115b2f 0%, #09776a 100%);
            color: #fff;
            border-radius: 16px 16px 0 0 !important;
            padding: 12px 16px;
            letter-spacing: 0.5px;
        }

        .card-body {
            padding: 20px;
        }

        /* Image Container */
        .card-img-container {
            height: 220px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 15px;
            background: #f1f4f9;
            border-radius: 12px;
            overflow: hidden;
        }

        .card-img-container img {
            max-height: 100%;
            max-width: 100%;
            object-fit: contain;
            transition: transform 0.3s ease, filter 0.3s ease;
        }

        .card-img-container img:hover {
            transform: scale(1.05);
            filter: brightness(1.05);
        }

        /* Charts */
        .chart-container {
            height: 340px;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 12px;
        }

        canvas {
            max-height: 280px !important;
            width: 100% !important;
        }

        /* Responsive Adjustments */
        @media (max-width: 992px) {
            .card-img-container {
                height: 180px;
            }
            .chart-container {
                height: 300px;
            }
        }

        @media (max-width: 768px) {
            .card-img-container {
                height: 150px;
            }
            .chart-container {
                height: 260px;
            }
        }

        @media (max-width: 576px) {
            .card {
                border-radius: 12px;
            }
            .card-header {
                font-size: 1rem;
                padding: 10px 14px;
            }
            .card-body {
                padding: 15px;
            }
            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 8px;
            }
            .header-controls {
                width: 100%;
            }
            .header-controls .form-select {
                flex: 1 1 auto;
                min-width: 0;
            }
        }
    </style>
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
                        <label for="start_year" class="fw-semibold">School Year</label>
                        <select id="start_year"
                                name="start_year"
                                class="form-select form-select-sm w-auto select-designed select-compact"
                                onchange="this.form.submit()">
                            @for ($y = 2024; $y <= 2026; $y++)
                                <option value="{{ $y }}" {{ $y == $startYear ? 'selected' : '' }}>
                                    SY {{ $y }} - {{ $y + 1 }}
                                </option>
                            @endfor
                        </select>
                    </form>
                </div>

                <!-- Summary Totals -->
                <div class="row">
                    <!-- Total Students Enrolled -->
                    <div class="col-md-3 mb-3">
                        <div class="card shadow-sm border-0 h-100"
                             style="cursor:pointer"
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
                        <div class="card shadow-sm border-0 h-100"
                             style="cursor:pointer"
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
                        <div class="card shadow-sm border-0 h-100"
                             style="cursor:pointer"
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
                        <div class="card shadow-sm border-0 h-100"
                             style="cursor:pointer"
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
                        <div class="card shadow-sm border-0 h-100"
                             style="cursor:pointer"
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
                        <div class="card shadow-sm border-0 h-100"
                             style="cursor:pointer"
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
                        <div class="card shadow-sm border-0 h-100"
                             style="cursor:pointer"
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
                    <div class="col-md-12 mb-4">
                        <div class="col-md-12 mb-4">
                        <div class="card shadow-sm border-0 h-100">
                            <div class="card-header bg-secondary text-white fw-bold d-flex justify-content-between align-items-center">
                                <span>Enrolled Students</span>
                                <div class="d-flex gap-2 align-items-center">
                                    <select id="trendYearFilter" class="form-select form-select-sm w-auto select-designed select-compact">
                                        <option value="all" selected>All Years</option>
                                        @foreach(array_keys($enrollmentTrend) as $year)
                                            <option value="{{ $year }}">{{ $year }}</option>
                                        @endforeach
                                    </select>
                                    <span class="text-white small me-1">Period:</span>
                                    <select id="trendStartMonthFilter" class="form-select form-select-sm w-auto select-designed select-compact">
                                        @foreach(['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'] as $index => $month)
                                            <option value="{{ $index + 1 }}" {{ $index == 0 ? 'selected' : '' }}>{{ $month }}</option>
                                        @endforeach
                                    </select>
                                    <span class="text-white mx-1">-</span>
                                    <select id="trendEndMonthFilter" class="form-select form-select-sm w-auto select-designed select-compact">
                                        @foreach(['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'] as $index => $month)
                                            <option value="{{ $index + 1 }}" {{ $index == 11 ? 'selected' : '' }}>{{ $month }}</option>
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
                            <div class="card-header bg-info text-white fw-bold d-flex justify-content-between align-items-center">
                                <span>Active Users</span>
                                <div class="d-flex gap-2">
                                    <select id="activeUsersTimeRange" class="form-select form-select-sm w-auto select-designed select-compact">
                                        <option value="7">Last Week</option>
                                        <option value="14">Last 2 Weeks</option>
                                        <option value="30" selected>Last Month</option>
                                    </select>
                                    <select id="activeUsersRoleFilter" class="form-select form-select-sm w-auto select-designed select-compact">
                                        <option value="all">All Users</option>
                                        <option value="Admin">Admins</option>
                                        <option value="Students">Students</option>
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
                            <div class="card-header bg-success text-white fw-bold">Student Age & Gender Distribution</div>
                            <div class="card-body chart-container">
                                <canvas id="ageChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <!-- Footer -->
        @include('layouts.footer')
    </div>
</div>

<!-- Bootstrap & Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="{{ asset('js/script.js') }}"></script>

<script>
    const totalAcademics = {{ $totalAcademics }};
    const totalTechpro = {{ $totalTechpro }};
    const totalBoys = {{ $totalBoys }};
    const totalGirls = {{ $totalGirls }};
    const pendingCount = {{ $pendingCount }};
    const approvedCount = {{ $approvedCount }};
    const rejectedCount = {{ $rejectedCount }};

    // Cluster Chart (Academic vs Techpro)
    new Chart(document.getElementById('clusterChart'), {
        type: 'bar',
        data: {
            labels: ['Academic Clusters', 'Techpro Clusters'],
            datasets: [{
                label: 'Total Students',
                data: [
                    {{ $totalAcademics }},
                    {{ $totalTechpro }}
                ],
                backgroundColor: ['#2980b9', '#27ae60']
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: { beginAtZero: true }
            }
        }
    });

    // Doughnut Chart (Enrollment Status)
    new Chart(document.getElementById('statusChart'), {
        type: 'doughnut',
        data: {
            labels: ['Pending', 'Approved', 'Rejected'],
            datasets: [{
                label: 'Students',
                data: [pendingCount, approvedCount, rejectedCount],
                backgroundColor: ['#f1c40f', '#2ecc71', '#e74c3c']
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'bottom' } }
        }
    });

    // Pie Chart (Gender Distribution)
    new Chart(document.getElementById('genderChart'), {
        type: 'pie',
        data: {
            labels: ['Male', 'Female'],
            datasets: [{
                label: 'Students',
                data: [totalBoys, totalGirls],
                backgroundColor: ['#3498db', '#e73cbcff']
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'bottom' } }
        }
    });

    const trendColor = 'rgba(46, 204, 113, 1)';     // border
    const trendBgColor = 'rgba(46, 204, 113, 0.2)'; // fill

    const enrollmentTrend = @json($enrollmentTrend);
    const ageDistribution = @json($ageDistribution);

    const monthLabels = [
        'January','February','March','April','May','June',
        'July','August','September','October','November','December'
    ];

    // Colors for different years
    const yearColors = [
        { border: 'rgba(46, 204, 113, 1)', bg: 'rgba(46, 204, 113, 0.2)' },  // green
        { border: 'rgba(52, 152, 219, 1)', bg: 'rgba(52, 152, 219, 0.2)' },  // blue
        { border: 'rgba(155, 89, 182, 1)', bg: 'rgba(155, 89, 182, 0.2)' },  // purple
        { border: 'rgba(230, 126, 34, 1)', bg: 'rgba(230, 126, 34, 0.2)' },  // orange
        { border: 'rgba(231, 76, 60, 1)', bg: 'rgba(231, 76, 60, 0.2)' }     // red
    ];

    // Function to update the chart based on selected filters
    function updateTrendChart() {
        // Get selected filters
        const yearFilter = document.getElementById('trendYearFilter').value;
        const startMonthIdx = parseInt(document.getElementById('trendStartMonthFilter').value) - 1;
        const endMonthIdx = parseInt(document.getElementById('trendEndMonthFilter').value) - 1;

        // Validate month range
        if (startMonthIdx > endMonthIdx) {
            alert('Start month cannot be after end month');
            document.getElementById('trendStartMonthFilter').value = '1';
            document.getElementById('trendEndMonthFilter').value = '12';
            return;
        }

        // Get visible month labels based on selection
        const visibleMonthLabels = monthLabels.slice(startMonthIdx, endMonthIdx + 1);

        // Get visible years based on selection
        const years = yearFilter === 'all' ?
            Object.keys(enrollmentTrend).sort() :
            [yearFilter];

        // Create datasets for visible years and months
        const datasets = years.map((year, index) => {
            const colorIdx = index % yearColors.length;

            // Filter data for selected months only
            const filteredData = [];
            for (let i = startMonthIdx; i <= endMonthIdx; i++) {
                filteredData.push(enrollmentTrend[year][i+1] ?? 0);
            }

            return {
                label: year,
                data: filteredData,
                borderColor: yearColors[colorIdx].border,
                backgroundColor: yearColors[colorIdx].bg,
                fill: true,
                tension: 0.3
            };
        });

        // Update chart data
        trendChart.data.labels = visibleMonthLabels;
        trendChart.data.datasets = datasets;
        trendChart.update();
    }

    // Initialize trend chart
    const trendChart = new Chart(document.getElementById('trendChart'), {
        type: 'line',
        data: {
            labels: monthLabels,
            datasets: []  // Will be populated by updateTrendChart
        },
        options: {
            responsive: true,
            interaction: {
                mode: 'nearest',
                intersect: false
            },
            plugins: {
                legend: { position: 'bottom' },
                tooltip: {
                    enabled: true,
                    callbacks: {
                        label: function(context) {
                            let value = context.parsed.y ?? 0;
                            let year = context.dataset.label;
                            return `${year} - ${value} Students`;
                        }
                    }
                }
            },
            scales: {
                y: { beginAtZero: true },
                x: { title: { display: true, text: 'Months' } }
            }
        }
    });

    // Initial chart update
    updateTrendChart();

    // Add event listeners for all filters
    document.getElementById('trendYearFilter').addEventListener('change', updateTrendChart);
    document.getElementById('trendStartMonthFilter').addEventListener('change', updateTrendChart);
    document.getElementById('trendEndMonthFilter').addEventListener('change', updateTrendChart);

    // setInterval(() => {
    //     location.reload();
    // }, 10000); // 5000ms = 5 seconds

    // Age Distribution Chart
    new Chart(document.getElementById('ageChart'), {
        type: 'bar',
        data: {
            labels: Object.keys(ageDistribution).map(age => age + ' years'),
            datasets: [
                {
                    label: 'Male',
                    data: Object.values(ageDistribution).map(data => data.male || 0),
                    backgroundColor: '#3498db',
                    borderColor: '#2980b9',
                    borderWidth: 1,
                    barPercentage: 0.1,
                    categoryPercentage: 0.8
                },
                {
                    label: 'Female',
                    data: Object.values(ageDistribution).map(data => data.female || 0),
                    backgroundColor: '#e73cbcff',
                    borderColor: '#c2185b',
                    borderWidth: 1,
                    barPercentage: 0.6,
                    categoryPercentage: 0.8
                }
            ]
        },
        options: {
            indexAxis: 'y',  // Makes the chart horizontal
            responsive: true,
            scales: {
                x: {
                    beginAtZero: true,
                    stacked: true,
                    ticks: {
                        precision: 0
                    }
                },
                y: {
                    stacked: true
                }
            },
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        usePointStyle: true,
                        pointStyle: 'circle'
                    }
                },
                tooltip: {
                    callbacks: {
                        title: function(tooltipItems) {
                            return tooltipItems[0].label;
                        },
                        label: function(context) {
                            const label = context.dataset.label;
                            const value = context.raw || 0;
                            return `${label}: ${value} student${value !== 1 ? 's' : ''}`;
                        },
                        footer: function(tooltipItems) {
                            const idx = tooltipItems[0].dataIndex;
                            const age = Object.keys(ageDistribution)[idx];
                            const total = ageDistribution[age].total;
                            return `Total: ${total} student${total !== 1 ? 's' : ''}`;
                        }
                    }
                }
            }
        }
    });

    // Active Users Chart
    const fullActiveUsersData = @json($activeUsersData);
    let activeUsersData = fullActiveUsersData.slice(-30); // Default to last 30 days

    // Function to update dates array
    function updateDatesArray() {
        return activeUsersData.map(item => {
            const date = new Date(item.date);
            return `${date.getDate()}/${date.getMonth()+1}`;
        });
    }

    // Initialize dates array
    let dates = updateDatesArray();

    // Create the active users chart
    const activeUsersChart = new Chart(document.getElementById('activeUsersChart'), {
        type: 'line',
        data: {
            labels: dates,
            datasets: [{
                label: 'All Users',
                data: activeUsersData.map(item => item.all),
                borderColor: '#3498db',
                backgroundColor: 'rgba(52, 152, 219, 0.2)',
                fill: true,
                tension: 0.3
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'top' },
                tooltip: {
                    callbacks: {
                        title: function(tooltipItems) {
                            const idx = tooltipItems[0].dataIndex;
                            return `Date: ${activeUsersData[idx].date}`;
                        },
                        label: function(context) {
                            const value = context.raw || 0;
                            return `Active users: ${value}`;
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0 }
                },
                x: {
                    title: {
                        display: true,
                        text: 'Day/Month'
                    }
                }
            }
        }
    });

    // Get current role selection
    function getCurrentRole() {
        return document.getElementById('activeUsersRoleFilter').value;
    }

    // Update chart based on role
    function updateChartForRole(role) {
        // Update chart data based on selected role
        activeUsersChart.data.datasets[0].data = activeUsersData.map(item => item[role]);

        // Update chart label and colors based on role
        if (role === 'all') {
            activeUsersChart.data.datasets[0].label = 'All Users';
            activeUsersChart.data.datasets[0].borderColor = '#3498db';
            activeUsersChart.data.datasets[0].backgroundColor = 'rgba(52, 152, 219, 0.2)';
        } else if (role === 'Admin') {
            activeUsersChart.data.datasets[0].label = 'Admins';
            activeUsersChart.data.datasets[0].borderColor = '#e74c3c';
            activeUsersChart.data.datasets[0].backgroundColor = 'rgba(231, 76, 60, 0.2)';
        } else { // Students
            activeUsersChart.data.datasets[0].label = 'Students';
            activeUsersChart.data.datasets[0].borderColor = '#2ecc71';
            activeUsersChart.data.datasets[0].backgroundColor = 'rgba(46, 204, 113, 0.2)';
        }

        // Update the chart
        activeUsersChart.update();
    }

    // Handle time range filter change
    document.getElementById('activeUsersTimeRange').addEventListener('change', function() {
        const days = parseInt(this.value);

        // Update data based on selected time range
        activeUsersData = fullActiveUsersData.slice(-days);

        // Update labels
        dates = updateDatesArray();
        activeUsersChart.data.labels = dates;

        // Update data points
        const currentRole = getCurrentRole();
        activeUsersChart.data.datasets[0].data = activeUsersData.map(item => item[currentRole]);

        // Update chart
        activeUsersChart.update();
    });

    // Handle role filter change
    document.getElementById('activeUsersRoleFilter').addEventListener('change', function() {
        updateChartForRole(this.value);
    });

    // Reset the filters of the active users chart on page load
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('activeUsersTimeRange').value = '30';
        document.getElementById('activeUsersRoleFilter').value = 'all';

        // Set default values for trend filters
        document.getElementById('trendYearFilter').value = 'all';
        document.getElementById('trendStartMonthFilter').value = '1';
        document.getElementById('trendEndMonthFilter').value = '12';

        // Initial chart updates
        updateTrendChart();
    });
</script>

</body>
</html>
