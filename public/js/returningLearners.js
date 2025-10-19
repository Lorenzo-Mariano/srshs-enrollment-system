document.addEventListener("DOMContentLoaded", () => {
    const checkbox = document.getElementById("isReturningLearner");
    const returningFields = document.getElementById("returningFields");

    if (!checkbox || !returningFields) return;

    // Initialize visibility on page load
    toggleReturningFields(checkbox.checked);

    // Add event listener for checkbox
    checkbox.addEventListener("change", (e) => {
        toggleReturningFields(e.target.checked);
    });

    function toggleReturningFields(isChecked) {
        // Optional smooth transition
        returningFields.style.transition =
            "max-height 0.3s ease, opacity 0.3s ease";
        if (isChecked) {
            returningFields.style.display = "block";
            returningFields.style.opacity = "1";
            returningFields.style.maxHeight =
                returningFields.scrollHeight + "px";
        } else {
            returningFields.style.opacity = "0";
            returningFields.style.maxHeight = "0";
            setTimeout(() => {
                if (!checkbox.checked) returningFields.style.display = "none";
            }, 300);
        }
    }
});
