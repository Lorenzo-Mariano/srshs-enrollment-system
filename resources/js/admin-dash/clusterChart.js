// Cluster Chart (Academic vs Techpro)
document.addEventListener("DOMContentLoaded", function () {
    // const totalAcademics = window.dashboardData.totalAcademics;
    // const totalTechpro = window.dashboardData.totalTechpro;

    new Chart(document.getElementById("clusterChart"), {
        type: "bar",
        data: {
            labels: ["Academic", "TechPro"],
            datasets: [
                {
                    label: "Total Students",
                    data: [totalAcademics, totalTechpro],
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
            },
            scales: {
                y: {
                    beginAtZero: true,
                },
            },
        },
    });
});
