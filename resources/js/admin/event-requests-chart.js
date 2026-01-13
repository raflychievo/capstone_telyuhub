import {
    Chart,
    DoughnutController,
    ArcElement,
    Tooltip,
    Legend,
} from "chart.js";

Chart.register(DoughnutController, ArcElement, Tooltip, Legend);

document.addEventListener("DOMContentLoaded", () => {
    const el = document.getElementById("eventRequestChart");
    if (!el) return;

    const pending = el.dataset.pending;
    const approved = el.dataset.approved;
    const rejected = el.dataset.rejected;

    new Chart(el, {
        type: "doughnut",
        data: {
            labels: ["Pending", "Approved", "Rejected"],
            datasets: [
                {
                    data: [pending, approved, rejected],
                    backgroundColor: [
                        "#2b7fff", // blue
                        "#00a6f4", // sky
                        "#615fff", // indigo
                    ],
                    borderWidth: 2,
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: "70%",
            plugins: {
                legend: {
                    display: false,
                },
                tooltip: {
                    callbacks: {
                        label: (ctx) => `${ctx.label}: ${ctx.raw}`,
                    },
                },
            },
        },
    });
});
