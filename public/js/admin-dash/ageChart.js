const ageChart = new Chart(document.getElementById("ageChart"), {
    type: "bar",
    data: {
        labels: (function () {
            const keys = Object.keys(ageDistribution);
            const totals = keys.map((k) => ageDistribution[k].total || 0);
            const sum = totals.reduce((a, b) => a + b, 0);
            return keys.map((age, i) => {
                const pct =
                    sum > 0 ? ((totals[i] / sum) * 100).toFixed(1) : "0.0";
                return `${age} years (${pct}%)`;
            });
        })(),
        datasets: [
            {
                label: "Male",
                data: Object.values(ageDistribution).map(
                    (data) => data.male || 0,
                ),
                backgroundColor: "#3498db",
                borderColor: "#2980b9",
                borderWidth: 1,
                barPercentage: 0.6,
                categoryPercentage: 0.8,
            },
            {
                label: "Female",
                data: Object.values(ageDistribution).map(
                    (data) => data.female || 0,
                ),
                backgroundColor: "#e73cbcff",
                borderColor: "#c2185b",
                borderWidth: 1,
                barPercentage: 0.6,
                categoryPercentage: 0.8,
            },
        ],
    },
    options: {
        indexAxis: "y", // Makes the chart horizontal
        responsive: true,
        scales: {
            x: {
                beginAtZero: true,
                stacked: true,
                ticks: {
                    precision: 0,
                },
            },
            y: {
                stacked: true,
            },
        },
        plugins: {
            legend: {
                position: "top",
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
                        const label = context.dataset.label;
                        const value = context.raw || 0;
                        return `${label}: ${value} student${value !== 1 ? "s" : ""}`;
                    },
                    footer: function (tooltipItems) {
                        const total = tooltipItems.reduce(
                            (acc, item) => acc + (item.raw || 0),
                            0,
                        );
                        return `Total: ${total} student${total !== 1 ? "s" : ""}`;
                    },
                },
            },
        },
    },
});

// Function to filter age data based on grade level and strand
function filterAgeData(gradeLevel, strand) {
    let filteredData = ageDistributionData;

    // Apply grade level filter if not "all"
    if (gradeLevel !== "all") {
        filteredData = filteredData.filter(
            (item) => item.GradeLevel === gradeLevel,
        );
    }

    // Apply strand filter if not "all"
    if (strand !== "all") {
        if (strand === "Academic" || strand === "TechPro") {
            // Filter by cluster
            filteredData = filteredData.filter(
                (item) => item.cluster === strand,
            );
        } else {
            // Filter by specific strand
            filteredData = filteredData.filter(
                (item) => item.StrandID == strand,
            );
        }
    }

    // Group and aggregate the filtered data
    const groupedByAge = {};
    filteredData.forEach((item) => {
        if (!groupedByAge[item.age]) {
            groupedByAge[item.age] = {
                male: 0,
                female: 0,
                total: 0,
            };
        }

        if (item.Gender === "Male") {
            groupedByAge[item.age].male += item.count;
        } else if (item.Gender === "Female") {
            groupedByAge[item.age].female += item.count;
        }

        groupedByAge[item.age].total += item.count;
    });

    return groupedByAge;
}

function updateAgeChart() {
    const gradeLevel = document.getElementById("ageGradeFilter").value;
    const strand = document.getElementById("ageStrandFilter").value;

    const filteredData = filterAgeData(gradeLevel, strand);

    const ages = Object.keys(filteredData);
    const counts = ages.map((age) => filteredData[age].total || 0);
    const sum = counts.reduce((a, b) => a + b, 0);

    ageChart.data.labels = ages.map((age, i) => {
        const pct = sum > 0 ? ((counts[i] / sum) * 100).toFixed(1) : "0.0";
        return `${age} years (${pct}%)`;
    });
    ageChart.data.datasets[0].data = ages.map(
        (age) => filteredData[age].male || 0,
    );
    ageChart.data.datasets[1].data = ages.map(
        (age) => filteredData[age].female || 0,
    );

    ageChart.update();
}

// Add event listeners to filters
document
    .getElementById("ageGradeFilter")
    .addEventListener("change", updateAgeChart);
document
    .getElementById("ageStrandFilter")
    .addEventListener("change", updateAgeChart);
