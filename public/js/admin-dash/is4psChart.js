document.addEventListener("DOMContentLoaded", function () {
    const gradeEl = document.getElementById("is4psGradeFilter");
    const strandEl = document.getElementById("is4psStrandFilter");
    const canvas = document.getElementById("is4psChart");

    if (!canvas) return;
    const ctx = canvas.getContext("2d");
    let chartInstance = null;

    function getFilteredTotals() {
        const grade = gradeEl ? gradeEl.value : "all";
        const strand = strandEl ? strandEl.value : "all";

        let total = 0;
        let is4ps = 0;

        if (!Array.isArray(is4psData)) return { total: 0, is4ps: 0 };

        is4psData.forEach((item) => {
            const itemGrade = item.GradeLevel;
            const itemStrand =
                item.StrandID !== undefined
                    ? String(item.StrandID)
                    : item.StrandID || "";
            const matchesGrade = grade === "all" || itemGrade === grade;
            const matchesStrand =
                strand === "all" ||
                itemStrand === String(strand) ||
                (strand === "Academic" && item.cluster === "Academic") ||
                (strand === "TechPro" && item.cluster === "TechPro");

            if (matchesGrade && matchesStrand) {
                total += Number(item.total_count || 0);
                is4ps += Number(item.is4ps_count || 0);
            }
        });

        return { total, is4ps };
    }

    function render() {
        const totals = getFilteredTotals();
        const is4ps = totals.is4ps || 0;
        const non4ps = Math.max(0, (totals.total || 0) - is4ps);
        const totalSum = is4ps + non4ps;

        // compute percentages for labels
        const is4psPct =
            totalSum === 0 ? "0.0" : ((is4ps / totalSum) * 100).toFixed(1);
        const non4psPct =
            totalSum === 0 ? "0.0" : ((non4ps / totalSum) * 100).toFixed(1);

        const data = [is4ps, non4ps];
        const labels = [`4Ps (${is4psPct}%)`, `Non-4Ps (${non4psPct}%)`];
        const backgroundColor = ["#ff6384", "#36a2eb"];

        if (chartInstance) {
            chartInstance.destroy();
        }

        chartInstance = new Chart(ctx, {
            type: "pie",
            data: {
                labels: labels,
                datasets: [
                    {
                        data: data,
                        backgroundColor: backgroundColor,
                    },
                ],
            },
            options: {
                plugins: {
                    legend: { position: "bottom" },
                    tooltip: {
                        callbacks: {
                            label: function (context) {
                                const label = context.label || "";
                                const value = context.parsed || 0;
                                const total = totalSum || 1;
                                const pct = ((value / total) * 100).toFixed(1);
                                return `${label}: ${value} (${pct}%)`;
                            },
                        },
                    },
                },
            },
        });
    }

    if (gradeEl) gradeEl.addEventListener("change", render);
    if (strandEl) strandEl.addEventListener("change", render);

    // initial render
    render();
});
