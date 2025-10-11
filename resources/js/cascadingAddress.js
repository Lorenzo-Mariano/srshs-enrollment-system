document.addEventListener("DOMContentLoaded", () => {
    const provinceSelect = document.getElementById("province");
    const citySelect = document.getElementById("city");
    const barangaySelect = document.getElementById("barangay");

    const oldProvince = provinceSelect.dataset.old;
    const oldCity = citySelect.dataset.old;
    const oldBrgy = barangaySelect.dataset.old;

    function resetSelect(select, message = "Select", disable = true) {
        select.innerHTML = `<option value="">${message}</option>`;
        select.disabled = disable;
    }

    function populateSelect(
        select,
        items,
        valueKey,
        labelKey,
        oldValue = "",
        labelOverride = "",
    ) {
        const label = labelOverride || labelKey.replace(/_/g, " ");
        resetSelect(select, `Select ${label}`, false);

        if (!items?.length) return;

        const oldValueStr = oldValue?.toString() ?? "";

        items.forEach((item) => {
            const valueStr = item[valueKey]?.toString() ?? "";
            const opt = document.createElement("option");
            opt.value = valueStr;
            opt.textContent = item[labelKey];
            if (oldValueStr && oldValueStr === valueStr) {
                opt.selected = true;
            }
            select.appendChild(opt);
        });
    }

    async function loadCities(provinceCode) {
        resetSelect(citySelect, "Loading...", true);
        resetSelect(barangaySelect, "Select Barangay");

        try {
            const res = await fetch(`/cities/${provinceCode}`);
            if (!res.ok) throw new Error("Failed to fetch cities");
            const data = await res.json();

            populateSelect(
                citySelect,
                data,
                "city_code",
                "city_name",
                oldCity,
                "City / Municipality",
            );

            if (oldCity) {
                citySelect.dispatchEvent(new Event("change"));
            }
        } catch (err) {
            console.error("Error loading cities:", err);
            resetSelect(citySelect, "Failed to load cities");
        }
    }

    async function loadBarangays(cityCode) {
        resetSelect(barangaySelect, "Loading...", true);

        try {
            const res = await fetch(`/barangays/${cityCode}`);
            if (!res.ok) throw new Error("Failed to fetch barangays");
            const data = await res.json();

            populateSelect(
                barangaySelect,
                data,
                "brgy_code",
                "brgy_name",
                oldBrgy,
                "Barangay",
            );
        } catch (err) {
            console.error("Error loading barangays:", err);
            resetSelect(barangaySelect, "Failed to load barangays");
        }
    }

    provinceSelect.addEventListener("change", (e) => {
        const provinceCode = e.target.value;
        if (provinceCode) {
            loadCities(provinceCode);
        } else {
            resetSelect(citySelect, "Select City / Municipality");
            resetSelect(barangaySelect, "Select Barangay");
        }
    });

    citySelect.addEventListener("change", (e) => {
        const cityCode = e.target.value;
        if (cityCode) {
            loadBarangays(cityCode);
        } else {
            resetSelect(barangaySelect, "Select Barangay");
        }
    });

    // Initialize for returning user or validation errors
    if (oldProvince) {
        // ensure province is pre-selected
        provinceSelect.value = oldProvince;
        loadCities(oldProvince);
    }
});
