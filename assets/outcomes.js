document.querySelectorAll(".outcome").forEach((outcome) => {
    outcome.addEventListener("toggle", () => {
        if (outcome.open) {
            outcome
                .querySelector("summary")
                .scrollIntoView({ block: "nearest" });
        }
    });
});
