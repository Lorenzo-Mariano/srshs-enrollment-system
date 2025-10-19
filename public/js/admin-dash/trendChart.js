const monthLabels = [
    "January",
    "February",
    "March",
    "April",
    "May",
    "June",
    "July",
    "August",
    "September",
    "October",
    "November",
    "December",
];

const yearColors = [
    {
        border: "rgba(46, 204, 113, 1)",
        bg: "rgba(46, 204, 113, 0.2)",
    }, // green
    {
        border: "rgba(52, 152, 219, 1)",
        bg: "rgba(52, 152, 219, 0.2)",
    }, // blue
    {
        border: "rgba(155, 89, 182, 1)",
        bg: "rgba(155, 89, 182, 0.2)",
    }, // purple
    {
        border: "rgba(230, 126, 34, 1)",
        bg: "rgba(230, 126, 34, 0.2)",
    }, // orange
    {
        border: "rgba(231, 76, 60, 1)",
        bg: "rgba(231, 76, 60, 0.2)",
    }, // red
];

function updateTrendChart() {
    // Get selected filters
    const yearFilter = document.getElementById("trendYearFilter").value;
    const startMonthIdx =
        parseInt(document.getElementById("trendStartMonthFilter").value) - 1;
    const endMonthIdx =
        parseInt(document.getElementById("trendEndMonthFilter").value) - 1;

    // Validate month range
    if (startMonthIdx > endMonthIdx) {
        alert("Start month cannot be after end month");
        document.getElementById("trendStartMonthFilter").value = "1";
        document.getElementById("trendEndMonthFilter").value = "12";
        return;
    }

    // Get visible month labels based on selection
    const visibleMonthLabels = monthLabels.slice(
        startMonthIdx,
        endMonthIdx + 1,
    );

    // Get visible years based on selection
    const years =
        yearFilter === "all"
            ? Object.keys(enrollmentTrend).sort()
            : [yearFilter];

    // Create datasets for visible years and months
    const datasets = years.map((year, index) => {
        const colorIdx = index % yearColors.length;

        // Filter data for selected months only
        const filteredData = [];
        for (let i = startMonthIdx; i <= endMonthIdx; i++) {
            filteredData.push(enrollmentTrend[year][i + 1] ?? 0);
        }

        return {
            label: year,
            data: filteredData,
            borderColor: yearColors[colorIdx].border,
            backgroundColor: yearColors[colorIdx].bg,
            fill: true,
            tension: 0.3,
        };
    });

    // Update chart data
    trendChart.data.labels = visibleMonthLabels;
    trendChart.data.datasets = datasets;
    trendChart.update();
}

// Initialize trend chart
const trendChart = new Chart(document.getElementById("trendChart"), {
    type: "line",
    data: {
        labels: monthLabels,
        datasets: [], // Will be populated by updateTrendChart
    },
    options: {
        responsive: true,
        interaction: {
            mode: "nearest",
            intersect: false,
        },
        plugins: {
            legend: {
                position: "bottom",
            },
            tooltip: {
                enabled: true,
                callbacks: {
                    label: function (context) {
                        let value = context.parsed.y ?? 0;
                        let year = context.dataset.label;
                        return `${year} - ${value} Students`;
                    },
                },
            },
        },
        scales: {
            y: {
                beginAtZero: true,
            },
            x: {
                title: {
                    display: true,
                    text: "Months",
                },
            },
        },
    },
});

// Initial chart update
updateTrendChart();

// Add event listeners for all filters
document
    .getElementById("trendYearFilter")
    .addEventListener("change", updateTrendChart);
document
    .getElementById("trendStartMonthFilter")
    .addEventListener("change", updateTrendChart);
document
    .getElementById("trendEndMonthFilter")
    .addEventListener("change", updateTrendChart);
