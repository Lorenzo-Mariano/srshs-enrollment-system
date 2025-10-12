const strandColors = [
    "#3498db", // blue
    "#e74c3c", // red
    "#2ecc71", // green
    "#f1c40f", // yellow
    "#9b59b6", // purple
    "#e67e22", // orange
    "#1abc9c", // turquoise
    "#34495e", // dark blue
    "#d35400", // dark orange
    "#27ae60", // dark green
    "#8e44ad", // dark purple
    "#c0392b", // dark red
];

const strandChart = new Chart(document.getElementById("strandChart"), {
    type: "pie",
    data: {
        labels: initialStrandDistribution.map((strand) => strand.name),
        datasets: [
            {
                label: "Students",
                data: initialStrandDistribution.map((strand) => strand.count),
                backgroundColor: initialStrandDistribution.map(
                    (_, i) => strandColors[i % strandColors.length],
                ),
                borderWidth: 1,
            },
        ],
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: "right",
                labels: {
                    usePointStyle: true,
                    pointStyle: "circle",
                },
            },
            tooltip: {
                callbacks: {
                    title: function (tooltipItems) {
                        return tooltipItems[0].label;
                    },
                    label: function (context) {
                        const value = context.raw || 0;
                        const dataset = context.dataset;
                        const total = dataset.data.reduce(
                            (acc, data) => acc + data,
                            0,
                        );
                        const percentage = Math.round((value / total) * 100);
                        return `${value} students (${percentage}%)`;
                    },
                },
            },
        },
    },
});

// Function to update the strand chart based on filters
function updateStrandChart() {
    const gradeLevel = document.getElementById("strandGradeFilter").value;
    const gender = document.getElementById("strandGenderFilter").value;
    const cluster = document.getElementById("strandClusterFilter").value;

    // Filter the data
    const filteredData = filterStrandData(gradeLevel, gender, cluster);

    // Filter out strands with zero count
    const nonZeroStrands = filteredData.filter((strand) => strand.count > 0);

    // Update chart labels and data
    strandChart.data.labels = nonZeroStrands.map((strand) => strand.name);
    strandChart.data.datasets[0].data = nonZeroStrands.map(
        (strand) => strand.count,
    );
    strandChart.data.datasets[0].backgroundColor = nonZeroStrands.map(
        (_, i) => strandColors[i % strandColors.length],
    );

    // Update the chart
    strandChart.update();
}

// Function to filter strand data
function filterStrandData(gradeLevel, gender, cluster) {
    let filteredData = strandDistributionData;

    // Apply grade level filter
    if (gradeLevel !== "all") {
        filteredData = filteredData.filter(
            (item) => item.GradeLevel === gradeLevel,
        );
    }

    // Apply gender filter
    if (gender !== "all") {
        filteredData = filteredData.filter((item) => item.Gender === gender);
    }

    // Apply cluster filter
    if (cluster !== "all") {
        filteredData = filteredData.filter((item) => item.cluster === cluster);
    }

    // Group and aggregate the filtered data by strand
    const strandCounts = {};

    // Initialize with all strands (even those with zero count)
    initialStrandDistribution.forEach((strand) => {
        strandCounts[strand.id] = {
            id: strand.id,
            name: strand.name,
            cluster: strand.cluster,
            count: 0,
        };
    });

    // Populate with filtered counts
    filteredData.forEach((item) => {
        if (strandCounts[item.StrandID]) {
            strandCounts[item.StrandID].count += item.count;
        }
    });

    // Convert to array and sort by count (highest first)
    return Object.values(strandCounts).sort((a, b) => b.count - a.count);
}

// Add event listeners to filters
document
    .getElementById("strandGradeFilter")
    .addEventListener("change", updateStrandChart);
document
    .getElementById("strandGenderFilter")
    .addEventListener("change", updateStrandChart);
document
    .getElementById("strandClusterFilter")
    .addEventListener("change", updateStrandChart);
