(function () {
    const dayFilter = document.getElementById("dayFilter");
    const tbody = document.querySelector(".schedule-table tbody");
    if (!dayFilter || !tbody) return;
    const originalRows = Array.from(tbody.querySelectorAll("tr"));

    function currentDayOrder() {
        return Array.from(dayFilter.options)
            .filter((o) => o.value !== "All")
            .map((o) => o.value);
    }

    function render(filter) {
        const rows = originalRows.slice();
        const dayOrder = currentDayOrder();
        let toShow = rows.filter(
            (r) => filter === "All" || r.dataset.day === filter,
        );

        toShow.sort((a, b) => {
            if (filter === "All") {
                const da = dayOrder.indexOf(a.dataset.day);
                const db = dayOrder.indexOf(b.dataset.day);
                if (da !== db) return da - db;
            }
            return Number(a.dataset.start) - Number(b.dataset.start);
        });

        tbody.innerHTML = "";
        toShow.forEach((r) => tbody.appendChild(r));
    }

    dayFilter.addEventListener("change", () => render(dayFilter.value));
    // initial render (keep the default selection)
    render(dayFilter.value);
})();
