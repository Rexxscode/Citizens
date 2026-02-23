import {
    ArcElement,
    BarElement,
    CategoryScale,
    Chart as ChartJS,
    Legend,
    LinearScale,
    LineElement,
    PointElement,
    Tooltip,
} from "chart.js";

ChartJS.register(
    ArcElement,
    BarElement,
    CategoryScale,
    Legend,
    LinearScale,
    LineElement,
    PointElement,
    Tooltip,
);

export const baseChartOptions = {
    maintainAspectRatio: false,
    plugins: {
        legend: {
            labels: {
                color: "#cbd5e1",
            },
        },
    },
    scales: {
        x: {
            ticks: { color: "#94a3b8" },
            grid: { color: "rgba(51, 65, 85, 0.35)" },
        },
        y: {
            ticks: { color: "#94a3b8" },
            grid: { color: "rgba(51, 65, 85, 0.35)" },
        },
    },
};
