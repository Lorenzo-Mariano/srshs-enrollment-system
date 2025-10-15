// Cluster Chart (Academic vs Techpro)
document.addEventListener("DOMContentLoaded", function () {
    const counts = [totalAcademics, totalTechpro];
    const labelsBase = ["Academic", "TechPro"];
    const sum = counts.reduce((a, b) => a + b, 0);

    const labelsWithStats = labelsBase.map((label, i) => {
        const count = counts[i] ?? 0;
        const pct = sum > 0 ? ((count / sum) * 100).toFixed(1) : "0.0";
        return `${label} — ${pct}%`;
    });

    new Chart(document.getElementById("clusterChart"), {
        type: "bar",
        data: {
            labels: labelsWithStats,
            datasets: [
                {
                    label: "Total Students",
                    data: counts,
                    backgroundColor: ["#2980b9", "#27ae60"],
                },
            ],
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false,
                },
                tooltip: {
                    callbacks: {
                        label: function (context) {
                            const value = context.parsed.y;
                            const pct =
                                sum > 0
                                    ? ((value / sum) * 100).toFixed(1)
                                    : "0.0";
                            return `${value} students (${pct}%)`;
                        },
                    },
                },
            },
            scales: {
                y: {
                    beginAtZero: true,
                },
            },
        },
    });
});
