document.addEventListener("DOMContentLoaded", () => {
    const searchInput = document.getElementById("schoolSearch");
    const hiddenInput = document.getElementById("lastSchoolAttended");
    const resultsBox = document.getElementById("schoolResults");

    let debounceTimer;

    async function fetchSchools(query) {
        const response = await fetch(
            `/schools/search?term=${encodeURIComponent(query)}`,
        );
        if (!response.ok) throw new Error("Failed to fetch schools");
        return response.json();
    }

    async function fetchSchoolById(id) {
        const response = await fetch(`/schools/${id}`);
        if (!response.ok) throw new Error("Failed to fetch school details");
        return response.json();
    }

    function clearResults() {
        resultsBox.innerHTML = "";
        resultsBox.style.display = "none";
    }

    function showResults(schools) {
        clearResults();
        if (!schools.length) return;

        resultsBox.style.display = "block";
        schools.forEach((school) => {
            const item = document.createElement("button");
            item.type = "button";
            item.className =
                "list-group-item list-group-item-action d-flex flex-column align-items-start";
            item.dataset.id = school.id;
            item.dataset.name = school.name;
            item.dataset.municipality = school.municipality || "";

            item.innerHTML = `
                <span>${school.name}</span>
                ${school.municipality ? `<small class="text-secondary">${school.municipality}</small>` : ""}
            `;
            resultsBox.appendChild(item);
        });
    }

    // Search typing event
    searchInput.addEventListener("input", () => {
        const query = searchInput.value.trim();
        clearTimeout(debounceTimer);

        if (query.length < 2) {
            clearResults();
            return;
        }

        resultsBox.innerHTML =
            '<div class="list-group-item text-muted">Loading...</div>';
        resultsBox.style.display = "block";

        debounceTimer = setTimeout(async () => {
            try {
                const data = await fetchSchools(query);
                showResults(data);
            } catch (err) {
                console.error(err);
                resultsBox.innerHTML =
                    '<div class="list-group-item text-danger">Error loading schools</div>';
            }
        }, 300);
    });

    // Select school
    resultsBox.addEventListener("click", (e) => {
        if (e.target.closest(".list-group-item")) {
            const item = e.target.closest(".list-group-item");
            const id = item.dataset.id;
            const name = item.dataset.name;
            const municipality = item.dataset.municipality;

            searchInput.value = municipality
                ? `${name} (${municipality})`
                : name;
            hiddenInput.value = id;
            clearResults();
        }
    });

    // Hide dropdown when clicking outside
    document.addEventListener("click", (e) => {
        if (!resultsBox.contains(e.target) && e.target !== searchInput) {
            clearResults();
        }
    });

    // Restore selection if hidden input already has a value (after validation)
    if (hiddenInput.value) {
        fetchSchoolById(hiddenInput.value)
            .then((school) => {
                if (school?.name) {
                    searchInput.value = school.municipality
                        ? `${school.name} (${school.municipality})`
                        : school.name;
                }
            })
            .catch((err) =>
                console.error("Failed to restore school name:", err),
            );
    }
});
