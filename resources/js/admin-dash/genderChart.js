// Pie Chart (Gender Distribution)
document.addEventListener("DOMContentLoaded", function () {
    const counts = [totalBoys, totalGirls];
    const labelsBase = ["Male", "Female"];
    const sum = counts.reduce((a, b) => a + b, 0);

    const labelsWithPct = labelsBase.map((label, i) => {
        const count = counts[i] ?? 0;
        const pct = sum > 0 ? ((count / sum) * 100).toFixed(1) : "0.0";
        return `${label} — ${pct}%`;
    });

    new Chart(document.getElementById("genderChart"), {
        type: "pie",
        data: {
            labels: labelsWithPct,
            datasets: [
                {
                    label: "Students",
                    data: counts,
                    backgroundColor: ["#3498db", "#e73cbcff"],
                },
            ],
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: "bottom",
                },
                tooltip: {
                    callbacks: {
                        label: function (context) {
                            const value = context.raw || 0;
                            const dataset = context.dataset;
                            const total = dataset.data.reduce(
                                (acc, d) => acc + d,
                                0,
                            );
                            const percentage =
                                total > 0
                                    ? ((value / total) * 100).toFixed(1)
                                    : "0.0";
                            return `${value} students (${percentage}%)`;
                        },
                    },
                },
            },
        },
    });
});
