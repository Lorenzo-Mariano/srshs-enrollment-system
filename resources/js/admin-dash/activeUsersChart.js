// Function to update dates array
function updateDatesArray() {
    return activeUsersData.map((item) => {
        const date = new Date(item.date);
        return `${date.getDate()}/${date.getMonth() + 1}`;
    });
}

// Initialize dates array
let dates = updateDatesArray();

// Create the active users chart
const activeUsersChart = new Chart(
    document.getElementById("activeUsersChart"),
    {
        type: "line",
        data: {
            labels: dates,
            datasets: [
                {
                    label: "All Users",
                    data: activeUsersData.map((item) => item.all),
                    borderColor: "#3498db",
                    backgroundColor: "rgba(52, 152, 219, 0.2)",
                    fill: true,
                    tension: 0.3,
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: "top",
                },
                tooltip: {
                    callbacks: {
                        title: function (tooltipItems) {
                            const idx = tooltipItems[0].dataIndex;
                            return `Date: ${activeUsersData[idx].date}`;
                        },
                        label: function (context) {
                            const value = context.raw || 0;
                            return `Active users: ${value}`;
                        },
                    },
                },
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0,
                    },
                },
                x: {
                    title: {
                        display: true,
                        text: "Day/Month",
                    },
                },
            },
        },
    },
);

// Get current role selection
function getCurrentRole() {
    return document.getElementById("activeUsersRoleFilter").value;
}

// Update chart based on role
function updateChartForRole(role) {
    // Update chart data based on selected role
    activeUsersChart.data.datasets[0].data = activeUsersData.map(
        (item) => item[role],
    );

    // Update chart label and colors based on role
    if (role === "all") {
        activeUsersChart.data.datasets[0].label = "All Users";
        activeUsersChart.data.datasets[0].borderColor = "#3498db";
        activeUsersChart.data.datasets[0].backgroundColor =
            "rgba(52, 152, 219, 0.2)";
    } else if (role === "Admin") {
        activeUsersChart.data.datasets[0].label = "Admins";
        activeUsersChart.data.datasets[0].borderColor = "#e74c3c";
        activeUsersChart.data.datasets[0].backgroundColor =
            "rgba(231, 76, 60, 0.2)";
    } else if (role === "Students") {
        activeUsersChart.data.datasets[0].label = "All Students";
        activeUsersChart.data.datasets[0].borderColor = "#2ecc71";
        activeUsersChart.data.datasets[0].backgroundColor =
            "rgba(46, 204, 113, 0.2)";
    } else if (role === "Grade11") {
        activeUsersChart.data.datasets[0].label = "Grade 11 Students";
        activeUsersChart.data.datasets[0].borderColor = "#f39c12";
        activeUsersChart.data.datasets[0].backgroundColor =
            "rgba(243, 156, 18, 0.2)";
    } else if (role === "Grade12") {
        activeUsersChart.data.datasets[0].label = "Grade 12 Students";
        activeUsersChart.data.datasets[0].borderColor = "#9b59b6";
        activeUsersChart.data.datasets[0].backgroundColor =
            "rgba(155, 89, 182, 0.2)";
    }

    // Update the chart
    activeUsersChart.update();
}

// Handle time range filter change
document
    .getElementById("activeUsersTimeRange")
    .addEventListener("change", function () {
        const days = parseInt(this.value);

        // Update data based on selected time range
        activeUsersData = fullActiveUsersData.slice(-days);

        // Update labels
        dates = updateDatesArray();
        activeUsersChart.data.labels = dates;

        // Update data points
        const currentRole = getCurrentRole();
        activeUsersChart.data.datasets[0].data = activeUsersData.map(
            (item) => item[currentRole],
        );

        // Update chart
        activeUsersChart.update();
    });

// Handle role filter change
document
    .getElementById("activeUsersRoleFilter")
    .addEventListener("change", function () {
        updateChartForRole(this.value);
    });

// Reset the filters of the active users chart on page load
document.addEventListener("DOMContentLoaded", function () {
    document.getElementById("activeUsersTimeRange").value = "30";
    document.getElementById("activeUsersRoleFilter").value = "all";

    // Set default values for trend filters
    document.getElementById("trendYearFilter").value = "all";
    document.getElementById("trendStartMonthFilter").value = "1";
    document.getElementById("trendEndMonthFilter").value = "12";

    // Initial chart updates
    updateTrendChart();
});
