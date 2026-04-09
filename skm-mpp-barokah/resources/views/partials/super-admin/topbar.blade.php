{{-- resources/views/partials/super-admin/topbar.blade.php --}}

<header class="sa-topbar sa-super-topbar sticky-top d-flex align-items-center px-3 px-lg-4">
    <div class="sa-super-topbar-inner d-flex align-items-center justify-content-between w-100 gap-3">

        {{-- Left --}}
        <div class="sa-super-topbar-left d-flex align-items-center gap-2">
            <button
                type="button"
                class="sa-hamburger btn btn-light btn-sm d-inline-flex align-items-center justify-content-center"
                id="saToggleBtn"
                aria-controls="saSidebar"
                aria-expanded="false"
                onclick="toggleSidebar()"
            >
                <i class="bi bi-list"></i>
            </button>

            <h1 class="sa-super-topbar-title fs-6 fw-semibold mb-0">
                @yield('page-title')
            </h1>
        </div>

        {{-- Right --}}
        <div class="sa-super-topbar-right d-flex align-items-center gap-3">
            <div class="ms-auto navbar-text text-muted sa-super-topbar-date">
                {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y') }}
            </div>

            <button
                type="button"
                class="sa-super-topbar-qr btn btn-primary btn-sm d-inline-flex align-items-center gap-2"
                data-bs-toggle="modal"
                data-bs-target="#qrSurveyModal"
            >
                <i class="bi bi-qr-code"></i>
                <span class="sa-super-topbar-qr-text">QR Survei</span>
            </button>

            <div class="sa-topbar-divider sa-super-topbar-divider"></div>

            <div class="sa-super-topbar-user d-flex align-items-center gap-2">
                <i class="bi bi-person-circle sa-super-topbar-user-icon"></i>
                <span class="fw-semibold sa-super-topbar-user-text">Super Admin</span>
            </div>
        </div>
    </div>
</header>

{{-- Modal QR Survei --}}
<div class="modal fade" id="qrSurveyModal" tabindex="-1" aria-labelledby="qrSurveyModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-semibold" id="qrSurveyModalLabel">QR Survei Publik</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <div class="modal-body text-center pt-3">
                <div class="mb-3 d-flex justify-content-center">
                    {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')->size(220)->margin(2)->generate(route('masyarakat.survei')) !!}
                </div>

                <p class="text-muted small mb-3" id="surveyPublicLink">
                    {{ route('masyarakat.survei') }}
                </p>

                <div class="d-flex flex-wrap justify-content-center gap-2">
                    <a href="{{ route('superadmin.qr.download') }}"
                       class="btn btn-primary btn-sm d-inline-flex align-items-center gap-2">
                        <i class="bi bi-download"></i>
                        <span>Download QR</span>
                    </a>

                    <button type="button"
                            class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-2"
                            onclick="copySurveyLink()">
                        <i class="bi bi-link-45deg"></i>
                        <span>Salin Link</span>
                    </button>

                    <button type="button"
                            class="btn btn-outline-dark btn-sm d-inline-flex align-items-center gap-2"
                            onclick="printQrOnly()">
                        <i class="bi bi-printer"></i>
                        <span>Cetak</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Toast Notifikasi --}}
<div class="position-fixed top-0 end-0 p-3" style="z-index: 1080">
    <div id="copyToast"
         class="toast align-items-center text-bg-success border-0"
         role="alert"
         aria-live="assertive"
         aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body">
                Link survei berhasil disalin.
            </div>
            <button type="button"
                    class="btn-close btn-close-white me-2 m-auto"
                    data-bs-dismiss="toast"
                    aria-label="Close"></button>
        </div>
    </div>
</div>

<script>
    function getSaWrapper() {
        return document.querySelector('.sa-wrapper');
    }

    function toggleSidebar() {
        const wrapper = getSaWrapper();
        const toggleBtn = document.getElementById('saToggleBtn');

        if (!wrapper) return;

        if (window.innerWidth < 992) {
            wrapper.classList.toggle('sidebar-open');
            wrapper.classList.remove('sidebar-collapsed');

            if (toggleBtn) {
                toggleBtn.setAttribute(
                    'aria-expanded',
                    wrapper.classList.contains('sidebar-open') ? 'true' : 'false'
                );
            }
        } else {
            wrapper.classList.toggle('sidebar-collapsed');
            wrapper.classList.remove('sidebar-open');

            if (toggleBtn) {
                toggleBtn.setAttribute(
                    'aria-expanded',
                    wrapper.classList.contains('sidebar-collapsed') ? 'false' : 'true'
                );
            }
        }
    }

    function closeSidebar() {
        const wrapper = getSaWrapper();
        const toggleBtn = document.getElementById('saToggleBtn');

        if (!wrapper) return;

        wrapper.classList.remove('sidebar-open');

        if (toggleBtn) {
            toggleBtn.setAttribute('aria-expanded', 'false');
        }
    }

    document.addEventListener('click', function (e) {
        const wrapper = getSaWrapper();
        const sidebar = document.getElementById('saSidebar');
        const toggleBtn = document.getElementById('saToggleBtn');

        if (!wrapper || !sidebar || !toggleBtn) return;
        if (window.innerWidth >= 992) return;

        const clickedInsideSidebar = sidebar.contains(e.target);
        const clickedToggleBtn = toggleBtn.contains(e.target);

        if (!clickedInsideSidebar && !clickedToggleBtn) {
            wrapper.classList.remove('sidebar-open');
            toggleBtn.setAttribute('aria-expanded', 'false');
        }
    });

    window.addEventListener('resize', function () {
        const wrapper = getSaWrapper();
        const toggleBtn = document.getElementById('saToggleBtn');

        if (!wrapper) return;

        if (window.innerWidth >= 992) {
            wrapper.classList.remove('sidebar-open');

            if (toggleBtn) {
                toggleBtn.setAttribute(
                    'aria-expanded',
                    wrapper.classList.contains('sidebar-collapsed') ? 'false' : 'true'
                );
            }
        } else {
            wrapper.classList.remove('sidebar-collapsed');

            if (toggleBtn) {
                toggleBtn.setAttribute(
                    'aria-expanded',
                    wrapper.classList.contains('sidebar-open') ? 'true' : 'false'
                );
            }
        }
    });

    function copySurveyLink() {
        const surveyUrl = "{{ route('masyarakat.survei') }}";
        const toastEl = document.getElementById('copyToast');
        const toastBody = toastEl.querySelector('.toast-body');

        navigator.clipboard.writeText(surveyUrl)
            .then(() => {
                toastEl.classList.remove('text-bg-danger');
                toastEl.classList.add('text-bg-success');
                toastBody.textContent = 'Link survei berhasil disalin.';

                const toast = new bootstrap.Toast(toastEl, {
                    delay: 2000
                });
                toast.show();
            })
            .catch(() => {
                toastEl.classList.remove('text-bg-success');
                toastEl.classList.add('text-bg-danger');
                toastBody.textContent = 'Gagal menyalin link survei.';

                const toast = new bootstrap.Toast(toastEl, {
                    delay: 2500
                });
                toast.show();
            });
    }

    function printQrOnly() {
        const surveyUrl = "{{ route('masyarakat.survei') }}";

        const printWindow = window.open('', '_blank', 'width=800,height=600');

        printWindow.document.write(`
            <html>
                <head>
                    <title>Cetak QR Survei</title>
                    <style>
                        body {
                            font-family: Arial, sans-serif;
                            text-align: center;
                            padding: 40px;
                        }
                        .wrapper {
                            max-width: 500px;
                            margin: 0 auto;
                        }
                        svg {
                            width: 300px;
                            height: auto;
                            margin-bottom: 20px;
                        }
                        h2 {
                            margin-bottom: 10px;
                        }
                        p {
                            color: #555;
                            word-break: break-all;
                        }
                    </style>
                </head>
                <body>
                    <div class="wrapper">
                        <h2>QR Survei Kepuasan Masyarakat</h2>
                        {!! str_replace(["\r", "\n"], '', \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')->size(300)->margin(2)->generate(route('masyarakat.survei'))) !!}
                        <p>${surveyUrl}</p>
                    </div>
                </body>
            </html>
        `);

        printWindow.document.close();
        printWindow.focus();

        setTimeout(() => {
            printWindow.print();
        }, 500);
    }
</script>