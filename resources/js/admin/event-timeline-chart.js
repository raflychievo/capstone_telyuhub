import {
    Chart,
    BarController,
    BarElement,
    CategoryScale,
    LinearScale,
    Tooltip,
    Legend,
} from "chart.js";

Chart.register(
    BarController,
    BarElement,
    CategoryScale,
    LinearScale,
    Tooltip,
    Legend
);

document.addEventListener("DOMContentLoaded", () => {
    const el = document.getElementById("eventTimelineChart");
    if (!el) return;

    const timelineData = {
        all: Number(el.dataset.all),
        past: Number(el.dataset.past),
        next7: Number(el.dataset.next7),
        next30: Number(el.dataset.next30),
    };

    const monthlyData = JSON.parse(el.dataset.monthly || "[]");

    let chartMode = "timeline";

    const chartConfig = {
        type: "bar",
        data: {
            labels: [
                "All Events",
                "Past Events",
                "Next 7 Days",
                "Next 30 Days",
            ],
            datasets: [
                {
                    label: "Number of Events",
                    data: [
                        timelineData.all,
                        timelineData.past,
                        timelineData.next7,
                        timelineData.next30,
                    ],
                    backgroundColor: [
                        "#615fff",
                        "#60A5FA",
                        "#0EA5E9",
                        "#6366F1",
                    ],
                    borderRadius: 8,
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
            },
            scales: {
                x: { grid: { display: false } },
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0 },
                    grid: { drawBorder: false, color: "rgba(0,0,0,0.08)" },
                },
            },
        },
    };

    const myChart = new Chart(el, chartConfig);

    const toggleBtn = document.getElementById("toggleChartMode");
    if (toggleBtn) {
        toggleBtn.addEventListener("click", () => {
            if (chartMode === "timeline") {
                // Switch to 12-month view
                myChart.data.labels = [
                    "Jan",
                    "Feb",
                    "Mar",
                    "Apr",
                    "May",
                    "Jun",
                    "Jul",
                    "Aug",
                    "Sep",
                    "Oct",
                    "Nov",
                    "Dec",
                ];
                myChart.data.datasets[0].data = monthlyData;
                myChart.data.datasets[0].backgroundColor = "#6366F1";
                chartMode = "12month";
                toggleBtn.textContent = "View Timeline";
            } else {
                myChart.data.labels = [
                    "All Events",
                    "Past Events",
                    "Next 7 Days",
                    "Next 30 Days",
                ];
                myChart.data.datasets[0].data = [
                    timelineData.all,
                    timelineData.past,
                    timelineData.next7,
                    timelineData.next30,
                ];
                myChart.data.datasets[0].backgroundColor = [
                    "#615fff",
                    "#60A5FA",
                    "#0EA5E9",
                    "#6366F1",
                ];
                chartMode = "timeline";
                toggleBtn.textContent = "View 12-Month";
            }

            myChart.update();
        });
    }
});
