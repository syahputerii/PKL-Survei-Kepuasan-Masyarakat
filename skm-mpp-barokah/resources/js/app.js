import "./bootstrap";

/* Bootstrap global */
import * as bootstrap from "bootstrap";
window.bootstrap = bootstrap;

/* Chart global */
import Chart from "chart.js/auto";
window.Chart = Chart;

/* =========================================================
   HELPERS
   ========================================================= */
function safeParseJSON(elId) {
    const el = document.getElementById(elId);
    if (!el) return null;

    try {
        return JSON.parse(el.textContent || "{}");
    } catch {
        return null;
    }
}

/* =========================================================
   (A) CHART HELPERS
   Dipakai hanya jika ada elemen terkait di halaman
   ========================================================= */
function initBarChart(canvasId, dataId, title = "") {
    const canvas = document.getElementById(canvasId);
    if (!canvas) return;

    const data = safeParseJSON(dataId);
    if (!data) return;

    new Chart(canvas, {
        type: "bar",
        data: {
            labels: data.labels || [],
            datasets: [
                {
                    label: title || "Nilai",
                    data: data.values || [],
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
                y: { beginAtZero: true },
            },
        },
    });
}

function initDoughnutChart(canvasId, dataId) {
    const canvas = document.getElementById(canvasId);
    if (!canvas) return;

    const data = safeParseJSON(dataId);
    if (!data) return;

    new Chart(canvas, {
        type: "doughnut",
        data: {
            labels: data.labels || [],
            datasets: [
                {
                    data: data.values || [],
                },
            ],
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: "bottom" },
            },
        },
    });
}

/* =========================================================
   (B) SIDEBAR TOGGLE
   Global layout helper
   ========================================================= */
function initSidebarToggle() {
    const wrapper = document.querySelector(".sa-wrapper");
    if (!wrapper) return;

    const btnToggle = document.querySelector("[data-sidebar-toggle]");
    const btnClose = document.querySelector("[data-sidebar-close]");
    const overlay = document.querySelector("[data-sidebar-overlay]");

    const isMobile = () => window.matchMedia("(max-width: 991.98px)").matches;

    const openMobile = () => {
        wrapper.classList.add("sidebar-open");
        wrapper.classList.remove("sidebar-collapsed");
    };

    const closeMobile = () => {
        wrapper.classList.remove("sidebar-open");
    };

    const toggleDesktop = () => {
        wrapper.classList.toggle("sidebar-collapsed");
        wrapper.classList.remove("sidebar-open");
    };

    const toggle = () => {
        if (isMobile()) {
            if (wrapper.classList.contains("sidebar-open")) {
                closeMobile();
            } else {
                openMobile();
            }
        } else {
            toggleDesktop();
        }
    };

    btnToggle?.addEventListener("click", (e) => {
        e.preventDefault();
        toggle();
    });

    btnClose?.addEventListener("click", (e) => {
        e.preventDefault();
        closeMobile();
    });

    overlay?.addEventListener("click", (e) => {
        e.preventDefault();
        closeMobile();
    });
}

/* =========================================================
   (C) OPTIONAL AUTO CHART INIT
   Aman: hanya jalan jika elemen ada
   ========================================================= */
function initAutoCharts() {
    initBarChart("barChart", "barChartData", "Nilai");
    initDoughnutChart("doughnutChart", "doughnutChartData");
}

/* =========================================================
   DOM READY
   ========================================================= */
document.addEventListener("DOMContentLoaded", () => {
    initSidebarToggle();
    initAutoCharts();
});
