// Doughnut Chart (Enrollment Status)
document.addEventListener("DOMContentLoaded", function () {
    const counts = [pendingCount, approvedCount, rejectedCount];
    const labelsBase = ["Pending", "Approved", "Rejected"];
    const sum = counts.reduce((a, b) => a + b, 0);

    const labelsWithPct = labelsBase.map((label, i) => {
        const count = counts[i] ?? 0;
        const pct = sum > 0 ? ((count / sum) * 100).toFixed(1) : "0.0";
        return `${label} — ${pct}%`;
    });

    new Chart(document.getElementById("statusChart"), {
        type: "doughnut",
        data: {
            labels: labelsWithPct,
            datasets: [
                {
                    label: "Students",
                    data: counts,
                    backgroundColor: ["#f1c40f", "#2ecc71", "#e74c3c"],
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
