// Pie Chart (Gender Distribution)
new Chart(document.getElementById("genderChart"), {
    type: "pie",
    data: {
        labels: ["Male", "Female"],
        datasets: [
            {
                label: "Students",
                data: [totalBoys, totalGirls],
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
        },
    },
});
