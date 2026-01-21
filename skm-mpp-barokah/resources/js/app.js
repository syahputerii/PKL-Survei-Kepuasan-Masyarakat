import "./bootstrap";

// ✅ Bootstrap global (dipakai publik + admin)
import "bootstrap/dist/css/bootstrap.min.css";
import "bootstrap/dist/js/bootstrap.bundle.min.js";

// ✅ CSS utama project
import "../css/app.css";

// ✅ JS khusus admin-instansi (chart, modal, preview WA, dll)
import "./admin-instansi";

// ==== Interaksi rating bintang & progress survei ====
document.addEventListener("DOMContentLoaded", () => {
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

        // Lebih aman: cari input/label di container yang sama
        // (tidak selalu parentElement, tergantung markup)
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
