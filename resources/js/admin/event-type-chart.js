import { Chart, ArcElement, Tooltip, Legend } from "chart.js";

Chart.register(ArcElement, Tooltip, Legend);

document.addEventListener("DOMContentLoaded", () => {
    const postedChartEl = document.getElementById("postedEventChart");
    if (!postedChartEl) return;

    const ctx = postedChartEl.getContext("2d");

    const postedData = [
        +postedChartEl.dataset.seminarPosted,
        +postedChartEl.dataset.webinarPosted,
        +postedChartEl.dataset.workshopPosted,
        +postedChartEl.dataset.competitionPosted,
        +postedChartEl.dataset.othersPosted,
    ];

    const approvedData = [
        +postedChartEl.dataset.seminarApproved,
        +postedChartEl.dataset.webinarApproved,
        +postedChartEl.dataset.workshopApproved,
        +postedChartEl.dataset.competitionApproved,
        +postedChartEl.dataset.othersApproved,
    ];

    const labels = ["Seminar", "Webinar", "Workshop", "Competition", "Others"];
    const backgroundColors = [
        "#1e3a8a", // Dark Blue
        "#2563eb", // Blue
        "#3b82f6", // Sky Blue
        "#8b5cf6", // Purple
        "#a78bfa", // Light Purple
    ];

    const chart = new Chart(ctx, {
        type: "doughnut",
        data: {
            labels,
            datasets: [
                {
                    data: postedData,
                    backgroundColor: backgroundColors,
                },
            ],
        },
        options: {
            responsive: true,
            cutout: "70%",
            plugins: {
                legend: { display: false },
            },
        },
    });

    const toggleBtn = document.getElementById("togglePostedApproved");
    if (toggleBtn) {
        let showingPosted = true;

        toggleBtn.addEventListener("click", () => {
            showingPosted = !showingPosted;

            chart.data.datasets[0].data = showingPosted
                ? postedData
                : approvedData;
            chart.update();

            toggleBtn.textContent = showingPosted
                ? "View All Approved"
                : "View Posted Only";
        });
    }
});
