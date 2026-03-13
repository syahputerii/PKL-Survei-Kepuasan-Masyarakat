import "./bootstrap";

/* ⭐ FIX UTAMA */
import * as bootstrap from "bootstrap";
window.bootstrap = bootstrap;

import Chart from "chart.js/auto";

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
   (A) CHARTS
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
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true } },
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
            datasets: [{ data: data.values || [] }],
        },
        options: {
            responsive: true,
            plugins: { legend: { position: "bottom" } },
        },
    });
}

/* =========================================================
   (B) SIDEBAR TOGGLE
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
            wrapper.classList.contains("sidebar-open")
                ? closeMobile()
                : openMobile();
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
   (G) SUPER ADMIN DASHBOARD (API)
   ========================================================= */

let superAdminChartInstance = null;

/* =========================================================
   FETCH SUPER ADMIN DASHBOARD
   ========================================================= */
async function fetchSuperAdminDashboard(periode = "bulanan") {
    const res = await fetch(
        `/api/super-admin/dashboard?periode=${encodeURIComponent(periode)}`,
        {
            credentials: "include",
            headers: { Accept: "application/json" },
        },
    );

    const contentType = res.headers.get("content-type") || "";
    const text = await res.text();

    if (res.status === 401) {
        throw new Error(
            "401 Unauthenticated (belum login / session tidak terbaca)",
        );
    }

    if (res.status === 403) {
        throw new Error("403 Forbidden (bukan super_admin)");
    }

    if (!contentType.includes("application/json")) {
        const head = (text || "").slice(0, 80).replace(/\s+/g, " ").trim();
        throw new Error(
            `Response bukan JSON. Kemungkinan route masih mengarah ke halaman web/redirect. Awal response: ${head}`,
        );
    }

    let json = {};
    try {
        json = JSON.parse(text || "{}");
    } catch {
        const head = (text || "").slice(0, 200).replace(/\s+/g, " ").trim();
        throw new Error(`JSON tidak valid dari server. Awal response: ${head}`);
    }
}

/* =========================================================
   RENDER FUNCTIONS
   ========================================================= */
function setText(id, value, fallback = "-") {
    const el = document.getElementById(id);
    if (!el) return;
    el.textContent = value ?? fallback;
}

function formatNumber(n) {
    return new Intl.NumberFormat("id-ID").format(Number(n ?? 0));
}

function renderSuperAdminCards(data) {
    const cards = data?.cards || {};
    setText("saTotalSurvei", formatNumber(cards.total_survei));
    setText("saTotalResponden", formatNumber(cards.total_responden));
    setText(
        "saSkorIKM",
        Number(cards.rata_rata_nilai ?? 0).toLocaleString("id-ID", {
            minimumFractionDigits: 1,
            maximumFractionDigits: 1,
        }),
    );
    setText("saPeriodeAktif", (data?.periode || "bulanan").toUpperCase());
}

function renderSuperAdminInstansiTable(data) {
    const rows = data?.top_instansi || [];
    const tbody = document.getElementById("saTableInstansiBody");
    if (!tbody) return;

    tbody.innerHTML = "";

    if (!rows.length) {
        tbody.innerHTML = `<tr><td colspan="6" class="text-center text-muted py-4">Belum ada data.</td></tr>`;
        return;
    }

    rows.forEach((r, i) => {
        tbody.insertAdjacentHTML(
            "beforeend",
            `<tr>
                <td>${i + 1}</td>
                <td class="fw-semibold">${r.nama_instansi}</td>
                <td>${r.rata_nilai.toFixed(1)}</td>
                <td>-</td>
                <td><span class="badge rounded-pill text-bg-success">Aktif</span></td>
                <td><button class="btn btn-sm btn-outline-primary">Lihat</button></td>
            </tr>`,
        );
    });
}

function renderSuperAdminChart(data) {
    const grafik = data?.grafik || [];
    const canvas = document.getElementById("saChartInstansi");
    if (!canvas) return;

    if (superAdminChartInstance) {
        superAdminChartInstance.destroy();
    }

    superAdminChartInstance = new Chart(canvas, {
        type: "bar",
        data: {
            labels: grafik.map((i) => i.label),
            datasets: [
                {
                    label: "Total Survei",
                    data: grafik.map((i) => i.total),
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true } },
        },
    });
}

async function initSuperAdminDashboard() {
    const marker = document.getElementById("saDashboardMarker");
    if (!marker) return;

    const periodeSelect = document.getElementById("saPeriodeSelect");
    const periodeAwal = periodeSelect?.value || "bulanan";

    try {
        const data = await fetchSuperAdminDashboard(periodeAwal);
        renderSuperAdminCards(data);
        renderSuperAdminChart(data);
        renderSuperAdminInstansiTable(data);
        setText("saDashboardError", "", "");
    } catch (err) {
        console.error(err);
        setText("saDashboardError", err.message, "");
    }

    periodeSelect?.addEventListener("change", async () => {
        try {
            const data = await fetchSuperAdminDashboard(periodeSelect.value);
            renderSuperAdminCards(data);
            renderSuperAdminChart(data);
            renderSuperAdminInstansiTable(data);
            setText("saDashboardError", "", "");
        } catch (err) {
            console.error(err);
            setText("saDashboardError", err.message, "");
        }
    });
}

/* =========================================================
   DOM READY
   ========================================================= */
document.addEventListener("DOMContentLoaded", () => {
    initSidebarToggle();
    initSuperAdminDashboard();
});
