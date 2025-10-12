// Doughnut Chart (Enrollment Status)
new Chart(document.getElementById("statusChart"), {
    type: "doughnut",
    data: {
        labels: ["Pending", "Approved", "Rejected"],
        datasets: [
            {
                label: "Students",
                data: [pendingCount, approvedCount, rejectedCount],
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
        },
    },
});
