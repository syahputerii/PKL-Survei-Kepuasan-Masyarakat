import "./bootstrap";

// ✅ Bootstrap global (dipakai publik + admin)
import "bootstrap/dist/css/bootstrap.min.css";
import "bootstrap/dist/js/bootstrap.bundle.min.js";

// ✅ CSS utama project
import "../css/app.css";

// ✅ Chart.js (dipakai untuk dashboard & laporan)
import Chart from "chart.js/auto";

/* =========================================================
   (A) ADMIN-INSTANSI.JS (DIPINDAHKAN KE SINI)
   - Chart Dashboard & Laporan
   - Preview WA
   - Modal Lihat Jawaban
   ========================================================= */
function safeParseJSON(elId) {
    const el = document.getElementById(elId);
    if (!el) return null;
    try {
        return JSON.parse(el.textContent);
    } catch {
        return null;
    }
}

function initBarChart(canvasId, dataId, title = "") {
    const canvas = document.getElementById(canvasId);
    if (!canvas) return;

    const data = safeParseJSON(dataId);
    if (!data) return;

    new Chart(canvas, {
        type: "bar",
        data: {
            labels: data.labels,
            datasets: [
                {
                    label: title || "Nilai",
                    data: data.values,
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
            labels: data.labels,
            datasets: [{ data: data.values }],
        },
        options: {
            responsive: true,
            plugins: { legend: { position: "bottom" } },
        },
    });
}

function initWAPreview() {
    const layananSelect = document.getElementById("layananSelect");
    const waPreview = document.getElementById("waPreview");
    if (!layananSelect || !waPreview) return;

    layananSelect.addEventListener("change", () => {
        const layanan = layananSelect.value || "[Layanan]";

        // ambil link dari teks preview yang sudah ada (atau ganti sesuai kebutuhan)
        const link =
            waPreview.querySelector(".text-primary")?.textContent ||
            "https://skm.kabupaten.go.id/survey/123";

        waPreview.innerHTML = `
            Halo! Kami mengundang Anda untuk mengisi survei kepuasan layanan <b>${layanan}</b>.
            Klik link berikut: <span class="text-primary">${link}</span>
            Terima kasih!
        `;
    });
}

function initModalJawaban() {
    const tbody = document.getElementById("jawabanTbody");
    if (!tbody) return;

    document.querySelectorAll(".btn-lihat-jawaban").forEach((btn) => {
        btn.addEventListener("click", () => {
            let jawaban = [];
            try {
                jawaban = JSON.parse(btn.dataset.jawaban || "[]");
            } catch {
                jawaban = [];
            }

            if (!jawaban.length) {
                tbody.innerHTML = `
                    <tr>
                      <td colspan="4" class="text-center text-muted py-3">
                        Tidak ada data jawaban
                      </td>
                    </tr>
                `;
                return;
            }

            tbody.innerHTML = jawaban
                .map((row, i) => {
                    return `
                        <tr>
                            <td>${i + 1}</td>
                            <td>${row.pertanyaan ?? "-"}</td>
                            <td>${row.nilai ?? "-"}</td>
                            <td>${row.umpan_balik ?? "-"}</td>
                        </tr>
                    `;
                })
                .join("");
        });
    });
}

/* =========================================================
   (B) SIDEBAR TOGGLE (Admin Instansi)
   - Desktop: toggle sidebar-collapsed
   - Mobile : toggle sidebar-open (dengan backdrop)
   ========================================================= */
function initSidebarToggle() {
    const wrapper = document.querySelector(".sa-wrapper");
    const btnToggle = document.querySelector("[data-sidebar-toggle]");
    const btnClose = document.querySelector("[data-sidebar-close]");
    const overlay = document.querySelector("[data-sidebar-overlay]");

    // kalau tidak ada wrapper berarti bukan halaman admin-instansi
    if (!wrapper) return;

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

    // tombol hamburger
    if (btnToggle) {
        btnToggle.addEventListener("click", (e) => {
            e.preventDefault();
            toggle();
        });
    }

    // tombol close (X) di sidebar (mobile)
    if (btnClose) {
        btnClose.addEventListener("click", (e) => {
            e.preventDefault();
            closeMobile();
        });
    }

    // klik backdrop untuk menutup (mobile)
    if (overlay) {
        overlay.addEventListener("click", (e) => {
            e.preventDefault();
            closeMobile();
        });
    }

    // tekan ESC untuk menutup sidebar di mobile
    document.addEventListener("keydown", (e) => {
        if (e.key === "Escape") closeMobile();
    });

    // rapikan state kalau user resize
    window.addEventListener("resize", () => {
        if (!isMobile()) {
            wrapper.classList.remove("sidebar-open");
        }
    });
}

/* =========================================================
   (C) Interaksi rating bintang & progress survei (punya kamu)
   ========================================================= */
document.addEventListener("DOMContentLoaded", () => {
    // init sidebar
    initSidebarToggle();

    // init charts (dashboard & laporan)
    initBarChart("chartMonthly", "monthlyChartData", "Kinerja");
    initBarChart("chartService", "serviceChartData", "Nilai");
    initDoughnutChart("chartSatisfaction", "satisfactionChartData");

    // penerima: preview pesan WA
    initWAPreview();

    // laporan: modal detail jawaban
    initModalJawaban();

    // ===== rating bintang & progress =====
    const ratingGroups = document.querySelectorAll(".star-rating");
    const progressLabel = document.querySelector("[data-progress-label]");
    const progressBar = document.querySelector("[data-progress-bar]");

    function updateProgress() {
        const inputs = document.querySelectorAll(".rating-input");
        let answered = 0;

        inputs.forEach((input) => {
            const value = parseInt(input.value || "0", 10);
            if (value > 0) answered++;
        });

        const total = inputs.length || 0;

        if (progressLabel) {
            progressLabel.textContent = `${answered}/${total}`;
        }

        if (progressBar) {
            const percent = total ? (answered / total) * 100 : 0;
            progressBar.style.width = `${percent}%`;
        }
    }

    // Kalau halaman ini tidak punya rating, cukup berhenti bagian rating saja
    if (!ratingGroups.length) {
        return;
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

                // aktifkan bintang sampai nilai yang dipilih
                stars.forEach((s) => {
                    const starValue = parseInt(s.dataset.value || "0", 10);
                    s.classList.toggle("active", starValue <= value);
                });

                if (hiddenInput) {
                    hiddenInput.value = value;
                }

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

    // set progress awal
    updateProgress();
});
