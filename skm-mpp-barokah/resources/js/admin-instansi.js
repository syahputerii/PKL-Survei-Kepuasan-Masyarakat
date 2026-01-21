import Chart from "chart.js/auto";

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
                    <tr><td colspan="4" class="text-center text-muted py-3">Tidak ada data jawaban</td></tr>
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

document.addEventListener("DOMContentLoaded", () => {
    // Dashboard chart (5 bulan)
    initBarChart("chartMonthly", "monthlyChartData", "Kinerja");

    // Laporan charts
    initBarChart("chartService", "serviceChartData", "Nilai");
    initDoughnutChart("chartSatisfaction", "satisfactionChartData");

    // Penerima: preview pesan WA
    initWAPreview();

    // Laporan: modal detail jawaban
    initModalJawaban();
});
