document.addEventListener("DOMContentLoaded", function () {
    // Color palette for locations
    const locationColors = [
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
        "#16a085", // green sea
        "#f39c12", // orange
        "#2980b9", // belize hole
    ];

    // Create the initial chart (city by default)
    let addressChart = createAddressChart("city", "bar");

    // Function to create/update the chart
    function createAddressChart(locationType, chartType) {
        const chartCtx = document
            .getElementById("addressChart")
            .getContext("2d");

        // If chart already exists, destroy it
        if (window.addressChartInstance) {
            window.addressChartInstance.destroy();
        }

        // Prepare data based on location type
        let chartData, chartLabels, chartTitle;
        let rawLabels = [];

        if (locationType === "city") {
            chartData = addressDistribution.map((item) => item.count);
            rawLabels = addressDistribution.map((item) =>
                item.city_name ? `${item.city_name}` : "Unknown City",
            );
            chartTitle = "Students by City / Municipality";
        } else {
            // province
            chartData = topProvinces.map((item) => item.count);
            rawLabels = topProvinces.map((item) =>
                item.province_name ? item.province_name : "Unknown Province",
            );
            chartTitle = "Students by Province";
        }

        // Build labels that include percentage share (no tally)
        const totalCount = chartData.reduce((a, b) => a + b, 0);
        chartLabels = rawLabels.map((lbl, i) => {
            const count = chartData[i] ?? 0;
            const pct =
                totalCount > 0
                    ? ((count / totalCount) * 100).toFixed(1)
                    : "0.0";
            return `${lbl} — ${pct}%`;
        });

        // Prepare colors based on chart type
        let backgroundColor, borderColor;
        if (chartType === "bar") {
            // For bar charts, use a consistent color scheme
            backgroundColor = chartLabels.map(
                (_, i) => `rgba(${52 + i * 10}, ${152 - i * 5}, 219, 0.7)`,
            );
            borderColor = chartLabels.map(
                (_, i) => `rgba(${52 + i * 10}, ${152 - i * 5}, 219, 1.0)`,
            );
        } else {
            // For pie/doughnut charts, use the color palette
            backgroundColor = chartLabels.map(
                (_, i) => locationColors[i % locationColors.length],
            );
            borderColor = "rgba(255, 255, 255, 0.8)";
        }

        // Create the chart configuration
        const chartConfig = {
            type: chartType,
            data: {
                labels: chartLabels,
                datasets: [
                    {
                        label: "Number of Students",
                        data: chartData,
                        backgroundColor: backgroundColor,
                        borderColor: borderColor,
                        borderWidth: chartType === "bar" ? 1 : 2,
                    },
                ],
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: chartType === "bar" ? "top" : "right",
                        display: chartType !== "bar",
                        labels: {
                            usePointStyle: true,
                            pointStyle: "circle",
                            // Limit the number of legends shown for pie/doughnut
                            filter: function (legendItem, chartData) {
                                if (
                                    chartType !== "bar" &&
                                    chartData.labels.length > 10
                                ) {
                                    return legendItem.index < 10;
                                }
                                return true;
                            },
                        },
                    },
                    title: {
                        display: true,
                        text: chartTitle,
                        font: {
                            size: 16,
                        },
                    },
                    tooltip: {
                        callbacks: {
                            title: function (tooltipItems) {
                                return tooltipItems[0].label;
                            },
                            label: function (context) {
                                const value = context.raw;
                                const total =
                                    context.chart.data.datasets[0].data.reduce(
                                        (a, b) => a + b,
                                        0,
                                    );
                                const percentage = Math.round(
                                    (value / total) * 100,
                                );
                                return `${value} students (${percentage}%)`;
                            },
                        },
                    },
                },
            },
        };

        // Additional options based on chart type
        if (chartType === "bar") {
            chartConfig.options.scales = {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0,
                    },
                },
            };

            // If many locations, make it horizontal bar
            if (chartLabels.length > 8) {
                chartConfig.options.indexAxis = "y";
            }
        }

        // Create and return the chart
        window.addressChartInstance = new Chart(chartCtx, chartConfig);
        return window.addressChartInstance;
    }

    // Add event listeners to the filters
    document
        .getElementById("addressChartType")
        .addEventListener("change", function () {
            addressChart = createAddressChart(
                this.value,
                document.getElementById("addressChartDisplay").value,
            );
        });

    document
        .getElementById("addressChartDisplay")
        .addEventListener("change", function () {
            addressChart = createAddressChart(
                document.getElementById("addressChartType").value,
                this.value,
            );
        });
});
