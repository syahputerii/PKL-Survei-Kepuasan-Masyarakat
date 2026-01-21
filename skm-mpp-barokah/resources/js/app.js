import "./bootstrap";
import "bootstrap/dist/js/bootstrap.bundle.min.js";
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
   (B) SIDEBAR TOGGLE (Admin Instansi)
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

    if (btnToggle) {
        btnToggle.addEventListener("click", (e) => {
            e.preventDefault();
            toggle();
        });
    }

    if (btnClose) {
        btnClose.addEventListener("click", (e) => {
            e.preventDefault();
            closeMobile();
        });
    }

    if (overlay) {
        overlay.addEventListener("click", (e) => {
            e.preventDefault();
            closeMobile();
        });
    }

    document.addEventListener("keydown", (e) => {
        if (e.key === "Escape") closeMobile();
    });

    window.addEventListener("resize", () => {
        if (!isMobile()) {
            wrapper.classList.remove("sidebar-open");
        } else {
            wrapper.classList.remove("sidebar-collapsed");
        }
    });
}

/* =========================================================
   (C) WA PREVIEW (PENERIMA)
   - SESUAI blade kamu: id="serviceSelect", "waPreview", "surveyUrlHidden"
   ========================================================= */
function initWAPreview() {
    const serviceSelect = document.getElementById("serviceSelect");
    const waPreview = document.getElementById("waPreview");
    const surveyUrl = document.getElementById("surveyUrlHidden")?.value || "";

    if (!serviceSelect || !waPreview) return;

    function buildPreview(service) {
        const layanan = service ? ` layanan "${service}"` : " layanan";
        return (
            `"Halo! Kami mengundang Anda untuk mengisi survei kepuasan${layanan} yang baru saja Anda terima.\n` +
            `Klik link berikut: ${surveyUrl}\n` +
            `Terima kasih! 🙏"`
        );
    }

    function renderPreview() {
        const service = serviceSelect.value || "";
        waPreview.value = buildPreview(service);
    }

    // update saat layanan berubah
    serviceSelect.addEventListener("change", renderPreview);

    // update saat modal dibuka
    const modalEl = document.getElementById("modalAddRecipient");
    modalEl?.addEventListener("shown.bs.modal", renderPreview);

    // initial
    renderPreview();
}

/* =========================================================
   (D) MODAL JAWABAN (LAPORAN)
   - Ini versi yang cocok dengan laporan.blade.php kamu
   ========================================================= */
function initModalJawabanLaporan() {
    const modalEl = document.getElementById("modalJawaban");
    const metaEl = document.getElementById("jawabanMeta");
    const bodyEl = document.getElementById("jawabanBody");

    if (!modalEl || !metaEl || !bodyEl) return;

    modalEl.addEventListener("show.bs.modal", (event) => {
        const btn = event.relatedTarget;
        if (!btn) return;

        let data = {};
        try {
            data = JSON.parse(btn.getAttribute("data-responden") || "{}");
        } catch {
            data = {};
        }

        const filledAt = data.filled_at ? ` • Diisi: ${data.filled_at}` : "";
        metaEl.textContent = `${data.name || "-"} • ${data.service || "-"}${filledAt}`;

        const answers = Array.isArray(data.answers) ? data.answers : [];
        if (!answers.length) {
            bodyEl.innerHTML = `<tr><td colspan="4" class="text-center text-muted py-4">Tidak ada jawaban.</td></tr>`;
            return;
        }

        bodyEl.innerHTML = answers
            .map(
                (a, idx) => `
        <tr>
          <td>${idx + 1}</td>
          <td class="fw-semibold">${a.q ?? "-"}</td>
          <td>${a.value ?? "-"}</td>
          <td>${a.feedback ?? "-"}</td>
        </tr>
      `,
            )
            .join("");
    });
}

/* =========================================================
   (E) SEARCH RESPONDEN (LAPORAN)
   ========================================================= */
function initRespondentSearch() {
    const searchInput = document.getElementById("respondentSearch");
    const table = document.getElementById("respondentTable");
    if (!searchInput || !table) return;

    searchInput.addEventListener("input", function () {
        const q = (this.value || "").toLowerCase().trim();
        const rows = table.querySelectorAll("tbody tr");
        rows.forEach((tr) => {
            const text = tr.innerText.toLowerCase();
            tr.style.display = text.includes(q) ? "" : "none";
        });
    });
}

/* =========================================================
   (F) RATING BINTANG + PROGRESS (SURVEY PAGE)
   ========================================================= */
function initRatingAndProgress() {
    const ratingGroups = document.querySelectorAll(".star-rating");
    const progressLabel = document.querySelector("[data-progress-label]");
    const progressBar = document.querySelector("[data-progress-bar]");

    if (!ratingGroups.length) return;

    function updateProgress() {
        const inputs = document.querySelectorAll(".rating-input");
        let answered = 0;

        inputs.forEach((input) => {
            const value = parseInt(input.value || "0", 10);
            if (value > 0) answered++;
        });

        const total = inputs.length || 0;

        if (progressLabel) progressLabel.textContent = `${answered}/${total}`;
        if (progressBar) {
            const percent = total ? (answered / total) * 100 : 0;
            progressBar.style.width = `${percent}%`;
        }
    }

    ratingGroups.forEach((group) => {
        const stars = group.querySelectorAll(".star");
        const container =
            group.closest(".survey-question-card") || group.parentElement;
        const hiddenInput = container?.querySelector(".rating-input");
        const label = container?.querySelector(".rating-label");

        stars.forEach((star) => {
            star.addEventListener("click", () => {
                const value = parseInt(star.dataset.value || "0", 10);

                stars.forEach((s) => {
                    const starValue = parseInt(s.dataset.value || "0", 10);
                    s.classList.toggle("active", starValue <= value);
                });

                if (hiddenInput) hiddenInput.value = value;

                if (label) {
                    let text = "Belum dinilai";
                    switch (value) {
                        case 1:
                            text = "Sangat Tidak Puas";
                            break;
                        case 2:
                            text = "Tidak Puas";
                            break;
                        case 3:
                            text = "Cukup Puas";
                            break;
                        case 4:
                            text = "Puas";
                            break;
                        case 5:
                            text = "Sangat Puas";
                            break;
                    }

                    label.textContent = text;
                    label.classList.remove(
                        "text-secondary",
                        "border-secondary",
                        "bg-secondary-subtle",
                    );
                    label.classList.add(
                        "text-success",
                        "border-success",
                        "bg-success-subtle",
                    );
                }

                updateProgress();
            });
        });
    });

    updateProgress();
}

/* =========================================================
   DOM READY
   ========================================================= */
document.addEventListener("DOMContentLoaded", () => {
    initSidebarToggle();
    initWAPreview();

    // Charts (pastikan ID JSON di blade sesuai ini)
    initBarChart("chartMonthly", "monthlyChartData", "Kinerja");
    initBarChart("chartService", "serviceChartData", "Nilai");
    initDoughnutChart("chartSatisfaction", "satisfactionChartData");

    // Laporan
    initModalJawabanLaporan();
    initRespondentSearch();

    // Survey
    initRatingAndProgress();
});
