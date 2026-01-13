document.addEventListener("DOMContentLoaded", () => {
    const sections = ["upcoming-events", "student-org-events", "past-events"];

    sections.forEach((sectionClass) => {
        const section = document.querySelector(`.${sectionClass}`);
        if (!section) return;

        const btn = document.querySelector(
            `.see-more-btn[data-section="${sectionClass}"]`
        );
        if (!btn) return;

        const eventItems = section.querySelectorAll(".event-item");

        eventItems.forEach((item, idx) => {
            if (idx >= 3) item.classList.add("hidden");
        });

        btn.addEventListener("click", () => {
            const hiddenItems = section.querySelectorAll(".event-item.hidden");

            if (hiddenItems.length > 0) {
                hiddenItems.forEach((item) => item.classList.remove("hidden"));
                btn.textContent = "See Less";
            } else {
                eventItems.forEach((item, idx) => {
                    if (idx >= 3) item.classList.add("hidden");
                });
                btn.textContent = "See More";

                section.scrollIntoView({ behavior: "smooth" });
            }
        });
    });
});
