<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>e-APIK | Display Agenda Pimpinan - Bapperida Kota Pasuruan</title>
    <meta name="description" content="Tampilan Agenda Pimpinan Bapperida Kota Pasuruan" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('img/logo/favicon.ico') }}" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

    @vite(['resources/css/app.scss', 'resources/js/app.js'])

    <style>
        /* Live Clock Pill */
        .live-clock-pill {
            background: linear-gradient(135deg, var(--bs-primary) 0%, #3f42c9 100%);
            color: #ffffff;
            border-radius: 50rem;
            padding: 0.45rem 1.15rem;
            font-weight: 600;
            font-size: 0.9rem;
            letter-spacing: 0.3px;
            box-shadow: 0 3px 12px rgba(var(--bs-primary-rgb), 0.35);
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        /* Metric & Agenda Card Hover */
        .stat-card,
        .agenda-card {
            transition: transform 0.22s ease, border-color 0.22s ease, box-shadow 0.22s ease;
        }

        .stat-card:hover,
        .agenda-card:hover {
            transform: translateY(-4px);
            border-color: var(--bs-primary) !important;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.35);
        }

        .stat-icon {
            width: 46px;
            height: 46px;
            border-radius: 0.65rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Top Accent Border Status */
        .agenda-card.today-highlight {
            border-top: 4px solid var(--bs-danger) !important;
        }

        .agenda-card.tomorrow-highlight {
            border-top: 4px solid var(--bs-warning) !important;
        }

        .agenda-card.upcoming-highlight {
            border-top: 4px solid var(--bs-primary) !important;
        }

        .agenda-card.past-highlight {
            border-top: 4px solid var(--bs-secondary) !important;
            opacity: 0.85;
        }

        .agenda-title {
            font-size: 1.05rem;
            line-height: 1.45;
            min-height: 48px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .icon-badge-box {
            width: 34px;
            height: 34px;
            min-width: 34px;
            border-radius: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Pulse Animations */
        .pulse-bullet-sm {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background-color: #ffffff;
            display: inline-block;
            animation: pulse-sm 1.4s infinite;
        }

        @keyframes pulse-sm {
            0% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.4; transform: scale(0.8); }
            100% { opacity: 1; transform: scale(1); }
        }

        .pulse-bullet {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background-color: var(--bs-danger);
            box-shadow: 0 0 0 rgba(220, 53, 69, 0.5);
            animation: pulse-red 1.6s infinite;
            display: inline-block;
        }

        @keyframes pulse-red {
            0% { box-shadow: 0 0 0 0 rgba(220, 53, 69, 0.7); }
            70% { box-shadow: 0 0 0 10px rgba(220, 53, 69, 0); }
            100% { box-shadow: 0 0 0 0 rgba(220, 53, 69, 0); }
        }

        .auto-refresh-indicator {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background-color: var(--bs-success);
            display: inline-block;
        }

        /* Hero Banner Display */
        .pimpinan-banner {
            background: linear-gradient(135deg, rgba(var(--bs-primary-rgb), 0.18) 0%, rgba(33, 37, 41, 0.95) 100%);
            position: relative;
            overflow: hidden;
        }

        .pimpinan-banner::after {
            content: '';
            position: absolute;
            right: -30px;
            bottom: -40px;
            width: 190px;
            height: 190px;
            background: radial-gradient(circle, rgba(var(--bs-primary-rgb), 0.25) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .text-truncate-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* Print Style */
        @media print {
            .no-print,
            header,
            footer,
            .btn,
            .live-clock-pill,
            .nav-pills,
            .btn-group {
                display: none !important;
            }

            body {
                background: #ffffff !important;
                color: #000000 !important;
            }

            #tableViewContainer {
                display: block !important;
            }

            #cardViewContainer {
                display: none !important;
            }
        }
    </style>
</head>

<body>
    @php
        // Helper formatting tanggal Indonesia aman tanpa dependensi locale OS
        if (!function_exists('formatTanggalIndo')) {
            function formatTanggalIndo($dateStr) {
                if (!$dateStr) return '-';
                try {
                    $c = \Illuminate\Support\Carbon::parse($dateStr);
                    $namaHari = [
                        0 => 'Minggu', 1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu',
                        4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu'
                    ];
                    $namaBulan = [
                        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                    ];
                    return $namaHari[$c->dayOfWeek] . ', ' . $c->day . ' ' . $namaBulan[$c->month] . ' ' . $c->year;
                } catch (\Exception $e) {
                    return $dateStr;
                }
            }
        }

        // Fallback variables bila view dipanggil langsung
        $agendas = $agendas ?? collect([]);
        $agendasHariIni = $agendasHariIni ?? collect([]);
        $kegiatanHariIni = $kegiatanHariIni ?? collect([]);

        $countHariIni = $countHariIni ?? (isset($agendasHariIni) ? count($agendasHariIni) : 0);
        $countBesok = $countBesok ?? 0;
        $countMingguIni = $countMingguIni ?? 0;
        $countBulanIni = $countBulanIni ?? 0;
        $countTotal = $countTotal ?? (isset($agendas) ? count($agendas) : 0);

        $filter = $filter ?? request('filter', 'semua');
        $search = $search ?? request('search', '');
        $date = $date ?? request('tanggal', '');
    @endphp

    <!-- Header Utama Portal e-APIK -->
    <header class="py-3 border-bottom border-secondary-subtle">
        <div class="container d-flex justify-content-between align-items-center">
            <a href="/" class="d-flex align-items-center link-body-emphasis text-decoration-none">
                <img src="{{ asset('img/logo/logo-eapik.png') }}" width="75" alt="Logo e-APIK">
            </a>
            <div class="d-flex align-items-center gap-3">
                <a href="https://instagram.com/bapperidakotapasuruan" target="_blank" rel="noopener" aria-label="Instagram Bapperida Kota Pasuruan" class="link-body-emphasis text-decoration-none">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" class="bi bi-instagram" viewBox="0 0 16 16">
                        <path d="M8 0C5.829 0 5.556.01 4.703.048 3.85.088 3.269.222 2.76.42a3.9 3.9 0 0 0-1.417.923A3.9 3.9 0 0 0 .42 2.76C.222 3.268.087 3.85.048 4.7.01 5.555 0 5.827 0 8.001c0 2.172.01 2.444.048 3.297.04.852.174 1.433.372 1.942.205.526.478.972.923 1.417.444.445.89.719 1.416.923.51.198 1.09.333 1.942.372C5.555 15.99 5.827 16 8 16s2.444-.01 3.298-.048c.851-.04 1.434-.174 1.943-.372a3.9 3.9 0 0 0 1.416-.923c.445-.445.718-.891.923-1.417.197-.509.332-1.09.372-1.942C15.99 10.445 16 10.173 16 8s-.01-2.445-.048-3.299c-.04-.851-.175-1.433-.372-1.941a3.9 3.9 0 0 0-.923-1.417A3.9 3.9 0 0 0 13.24.42c-.51-.198-1.092-.333-1.943-.372C10.443.01 10.172 0 7.998 0zm-.717 1.442h.718c2.136 0 2.389.007 3.232.046.78.035 1.204.166 1.486.275.373.145.64.319.92.599s.453.546.598.92c.11.281.24.705.275 1.485.039.843.047 1.096.047 3.231s-.008 2.389-.047 3.232c-.035.78-.166 1.203-.275 1.485a2.5 2.5 0 0 1-.599.919c-.28.28-.546.453-.92.598-.28.11-.704.24-1.485.276-.843.038-1.096.047-3.232.047s-2.39-.009-3.233-.047c-.78-.036-1.203-.166-1.485-.276a2.5 2.5 0 0 1-.92-.598 2.5 2.5 0 0 1-.6-.92c-.109-.281-.24-.705-.275-1.485-.038-.843-.046-1.096-.046-3.233s.008-2.388.046-3.231c.036-.78.166-1.204.276-1.486.145-.373.319-.64.599-.92s.546-.453.92-.598c.282-.11.705-.24 1.485-.276.738-.034 1.024-.044 2.515-.045zm4.988 1.328a.96.96 0 1 0 0 1.92.96.96 0 0 0 0-1.92m-4.27 1.122a4.109 4.109 0 1 0 0 8.217 4.109 4.109 0 0 0 0-8.217m0 1.441a2.667 2.667 0 1 1 0 5.334 2.667 2.667 0 0 1 0-5.334" />
                    </svg>
                </a>
                <a href="https://youtube.com" target="_blank" rel="noopener" aria-label="YouTube Bapperida Kota Pasuruan" class="link-body-emphasis text-decoration-none">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-youtube" viewBox="0 0 16 16">
                        <path d="M8.051 1.999h.089c.822.003 4.987.033 6.11.335a2.01 2.01 0 0 1 1.415 1.42c.101.38.172.883.22 1.402l.01.104.022.26.008.104c.065.914.073 1.77.074 1.957v.075c-.001.194-.01 1.108-.082 2.06l-.008.105-.009.104c-.05.572-.124 1.14-.235 1.558a2.01 2.01 0 0 1-1.415 1.42c-1.16.312-5.569.334-6.18.335h-.142c-.309 0-1.587-.006-2.927-.052l-.17-.006-.087-.004-.171-.007-.171-.007c-1.11-.049-2.167-.128-2.654-.26a2.01 2.01 0 0 1-1.415-1.419c-.111-.417-.185-.986-.235-1.558L.09 9.82l-.008-.104A31 31 0 0 1 0 7.68v-.123c.002-.215.01-.958.064-1.778l.007-.103.003-.052.008-.104.022-.26.01-.104c.048-.519.119-1.023.22-1.402a2.01 2.01 0 0 1 1.415-1.42c.487-.13 1.544-.21 2.654-.26l.17-.007.172-.006.086-.003.171-.007A100 100 0 0 1 7.858 2zM6.4 5.209v4.818l4.157-2.408z" />
                    </svg>
                </a>
            </div>
        </div>
    </header>

    <!-- Sub-Header Display Controls (Sticky Topbar) -->
    <div class="bg-body-tertiary border-bottom border-secondary-subtle sticky-top py-2 no-print" style="z-index: 1020;">
        <div class="container px-3 px-md-4 d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div class="d-flex align-items-center justify-content-center justify-content-md-end flex-wrap gap-2 w-100 w-md-auto ms-md-auto">
                <!-- Live Clock Pill -->
                <div class="live-clock-pill">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-clock" viewBox="0 0 16 16">
                        <path d="M8 3.5a.5.5 0 0 0-1 0V9a.5.5 0 0 0 .252.434l3.5 2a.5.5 0 0 0 .496-.868L8 8.71z" />
                        <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16m7-8A7 7 0 1 1 1 8a7 7 0 0 1 14 0" />
                    </svg>
                    <span id="liveClockDisplay">Memuat Waktu...</span>
                </div>

                <!-- Auto Refresh Indicator (Sembunyi di mobile) -->
                <button type="button" class="btn btn-sm btn-outline-secondary d-none d-md-inline-flex align-items-center gap-2" id="btnToggleAutoRefresh" title="Klik untuk menjeda / mengaktifkan auto-refresh">
                    <span class="auto-refresh-indicator" id="refreshDot"></span>
                    <span id="refreshText">Auto-Refresh (60s)</span>
                </button>

                <!-- Fullscreen Button (Sembunyi di mobile, tampil mulai layar md ke atas) -->
                <button type="button" class="btn btn-sm btn-outline-primary d-none d-md-inline-flex align-items-center justify-content-center" id="btnFullscreen" title="Layar Penuh (TV Display Mode)">
                    <svg id="iconFullscreen" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrows-fullscreen" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M5.828 10.172a.5.5 0 0 0-.707 0l-4.096 4.096V11.5a.5.5 0 0 0-1 0v3.975a.5.5 0 0 0 .5.5H4.5a.5.5 0 0 0 0-1H1.732l4.096-4.096a.5.5 0 0 0 0-.707m4.344 0a.5.5 0 0 1 .707 0l4.096 4.096V11.5a.5.5 0 1 1 1 0v3.975a.5.5 0 0 1-.5.5H11.5a.5.5 0 0 1 0-1h2.768l-4.096-4.096a.5.5 0 0 1 0-.707m0-4.344a.5.5 0 0 0 .707 0l4.096-4.096V4.5a.5.5 0 1 0 1 0V.525a.5.5 0 0 0-.5-.5H11.5a.5.5 0 0 0 0 1h2.768l-4.096 4.096a.5.5 0 0 0 0 .707m-4.344 0a.5.5 0 0 1-.707 0L1.025 1.732V4.5a.5.5 0 0 1-1 0V.525a.5.5 0 0 1 .5-.5H4.5a.5.5 0 0 1 0 1H1.732l4.096 4.096a.5.5 0 0 1 0 .707" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- MAIN CONTAINER -->
    <main class="container px-3 px-md-4 py-4 py-md-5">

        <!-- BANNER SAMBUTAN PIMPINAN -->
        <div class="p-4 p-md-5 mb-4 rounded-3 border border-secondary-subtle pimpinan-banner animate__animated animate__fadeIn">
            <div class="row align-items-center g-3">
                <div class="col-lg-9">
                    <span class="badge text-bg-warning mb-2 fw-semibold">AGENDA TERPADU</span>
                    <h1 class="fs-3 fs-md-2 fw-bold text-body-emphasis mb-2">
                        Display Agenda Pimpinan
                    </h1>
                    <p class="text-body-secondary mb-0">
                        Pantau seluruh jadwal undangan rapat kedinasan, kegiatan luar daerah, disposisi pimpinan, dan pemanfaatan ruang rapat internal BAPPERIDA Kota Pasuruan secara real-time.
                    </p>
                </div>
            </div>
        </div>

        <!-- STATISTIC METRIC CARDS -->
        <div class="row g-3 g-md-4 mb-4">
            <!-- Hari Ini -->
            <div class="col-6 col-md-3">
                <a href="{{ url()->current() }}?filter=hari-ini" class="text-decoration-none">
                    <div class="card stat-card h-100 bg-body-tertiary border {{ $filter === 'hari-ini' ? 'border-primary' : 'border-secondary-subtle' }}">
                        <div class="card-body p-3 p-md-4">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <span class="badge bg-danger-subtle text-danger-emphasis border border-danger-subtle rounded-pill">Hari Ini</span>
                                <div class="stat-icon bg-danger-subtle text-danger">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" class="bi bi-calendar-check" viewBox="0 0 16 16">
                                        <path d="M10.854 7.146a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L7.5 9.793l2.646-2.647a.5.5 0 0 1 .708 0" />
                                        <path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5M1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4z" />
                                    </svg>
                                </div>
                            </div>
                            <h2 class="fw-bold text-body-emphasis mb-1">{{ $countHariIni }}</h2>
                            <div class="text-body-secondary small">Agenda Hari Ini</div>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Besok -->
            <div class="col-6 col-md-3">
                <a href="{{ url()->current() }}?filter=besok" class="text-decoration-none">
                    <div class="card stat-card h-100 bg-body-tertiary border {{ $filter === 'besok' ? 'border-primary' : 'border-secondary-subtle' }}">
                        <div class="card-body p-3 p-md-4">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill">Besok</span>
                                <div class="stat-icon bg-warning-subtle text-warning">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" class="bi bi-calendar-plus" viewBox="0 0 16 16">
                                        <path d="M8 7a.5.5 0 0 1 .5.5V9H10a.5.5 0 0 1 0 1H8.5v1.5a.5.5 0 0 1-1 0V10H6a.5.5 0 0 1 0-1h1.5V7.5A.5.5 0 0 1 8 7" />
                                        <path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5M1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4z" />
                                    </svg>
                                </div>
                            </div>
                            <h2 class="fw-bold text-body-emphasis mb-1">{{ $countBesok }}</h2>
                            <div class="text-body-secondary small">Agenda Besok</div>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Minggu Ini -->
            <div class="col-6 col-md-3">
                <a href="{{ url()->current() }}?filter=minggu-ini" class="text-decoration-none">
                    <div class="card stat-card h-100 bg-body-tertiary border {{ $filter === 'minggu-ini' ? 'border-primary' : 'border-secondary-subtle' }}">
                        <div class="card-body p-3 p-md-4">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle rounded-pill">Minggu Ini</span>
                                <div class="stat-icon bg-info-subtle text-info">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" class="bi bi-calendar-week" viewBox="0 0 16 16">
                                        <path d="M11 6.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5zm-3 0a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5zm-5 3a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5zm3 0a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5z" />
                                        <path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5M1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4z" />
                                    </svg>
                                </div>
                            </div>
                            <h2 class="fw-bold text-body-emphasis mb-1">{{ $countMingguIni }}</h2>
                            <div class="text-body-secondary small">Agenda 7 Hari Ini</div>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Bulan Ini -->
            <div class="col-6 col-md-3">
                <a href="{{ url()->current() }}?filter=bulan-ini" class="text-decoration-none">
                    <div class="card stat-card h-100 bg-body-tertiary border {{ $filter === 'bulan-ini' ? 'border-primary' : 'border-secondary-subtle' }}">
                        <div class="card-body p-3 p-md-4">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <span class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle rounded-pill">Bulan Ini</span>
                                <div class="stat-icon bg-primary-subtle text-primary">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" class="bi bi-calendar3" viewBox="0 0 16 16">
                                        <path d="M14 0H2a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2M1 3.857C1 3.384 1.448 3 2 3h12c.552 0 1 .384 1 .857v10.286c0 .473-.448.857-1 .857H2c-.552 0-1-.384-1-.857z" />
                                        <path d="M6.5 7a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m-9 3a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m-9 3a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2m3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2" />
                                    </svg>
                                </div>
                            </div>
                            <h2 class="fw-bold text-body-emphasis mb-1">{{ $countBulanIni }}</h2>
                            <div class="text-body-secondary small">Total Bulan Berjalan</div>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        @if($countHariIni > 0 && ($filter === 'semua' || $filter === 'hari-ini'))
        <!-- HIGHLIGHT: AGENDA HARI INI SECTION -->
        <div class="card border border-secondary-subtle bg-body-tertiary mb-4">
            <div class="card-header bg-transparent border-bottom border-secondary-subtle py-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div class="d-flex align-items-center gap-2">
                    <span class="pulse-bullet"></span>
                    <h2 class="fs-5 mb-0 fw-bold text-body-emphasis">
                        Agenda Khusus Hari Ini &bull; {{ formatTanggalIndo(now()->toDateString()) }}
                    </h2>
                </div>
                <span class="badge text-bg-danger px-3 py-2 rounded-pill">
                    {{ $countHariIni }} Agenda Aktif
                </span>
            </div>
            <div class="card-body p-3 p-md-4">
                <div class="row g-3 g-md-4">
                    @foreach($agendasHariIni as $todayItem)
                    <div class="col-12 col-lg-6 d-flex align-items-stretch">
                        <div class="agenda-card today-highlight rounded-3 border border-secondary-subtle bg-body p-3 p-lg-4 w-100 d-flex flex-column">
                            <!-- 1. Header: Waktu & Status -->
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 pb-2 mb-3 border-bottom border-secondary-subtle">
                                <span class="badge bg-danger-subtle text-danger-emphasis border border-danger-subtle fw-bold d-inline-flex align-items-center gap-1 px-2 py-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="currentColor" class="bi bi-clock" viewBox="0 0 16 16">
                                        <path d="M8 3.5a.5.5 0 0 0-1 0V9a.5.5 0 0 0 .252.434l3.5 2a.5.5 0 0 0 .496-.868L8 8.71z" />
                                        <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16m7-8A7 7 0 1 1 1 8a7 7 0 0 1 14 0" />
                                    </svg>
                                    {{ \Illuminate\Support\Carbon::parse($todayItem->waktu)->format('H:i') }} WIB
                                </span>
                                <span class="badge text-bg-danger d-inline-flex align-items-center gap-1">
                                    <span class="pulse-bullet-sm"></span> Hari Ini
                                </span>
                            </div>

                            <!-- 2. Acara -->
                            <h3 class="fw-bold text-body-emphasis mb-3 agenda-title" title="{{ $todayItem->nama_agenda }}">
                                {{ $todayItem->nama_agenda }}
                            </h3>

                            <!-- 3. Rincian Terstruktur -->
                            <div class="rounded-3 border border-secondary-subtle bg-body-tertiary p-3 flex-grow-1 d-flex flex-column justify-content-between">
                                <!-- Tempat -->
                                <div class="d-flex align-items-start gap-2 mb-2 pb-2 border-bottom border-secondary-subtle">
                                    <div class="icon-badge-box bg-danger-subtle text-danger">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-geo-alt-fill" viewBox="0 0 16 16">
                                            <path d="M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10m0-7a3 3 0 1 1 0-6 3 3 0 0 1 0 6" />
                                        </svg>
                                    </div>
                                    <div class="flex-grow-1 min-w-0">
                                        <span class="text-body-secondary text-uppercase fw-semibold d-block" style="font-size: 0.68rem; letter-spacing: 0.5px;">Tempat / Lokasi</span>
                                        <span class="fw-semibold text-body-emphasis small text-break">{{ $todayItem->tempat_agenda }}</span>
                                    </div>
                                </div>

                                <!-- Pengundang -->
                                <div class="d-flex align-items-start gap-2 mb-2 pb-2 border-bottom border-secondary-subtle">
                                    <div class="icon-badge-box bg-info-subtle text-info">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-building" viewBox="0 0 16 16">
                                            <path d="M4 2.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5zm3 0a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5zm3.5-.5a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 .5.5h1a.5.5 0 0 0 .5-.5v-1a.5.5 0 0 0-.5-.5zM4 5.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5zM7.5 5a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 .5.5h1a.5.5 0 0 0 .5-.5v-1a.5.5 0 0 0-.5-.5zm2.5.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5zM4.5 8a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 .5.5h1a.5.5 0 0 0 .5-.5v-1a.5.5 0 0 0-.5-.5zm2.5.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5zm3.5-.5a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 .5.5h1a.5.5 0 0 0 .5-.5v-1a.5.5 0 0 0-.5-.5z" />
                                            <path d="M2 1a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v14a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1zm11 0H3v14h3v-2.5a.5.5 0 0 1 .5-.5h3a.5.5 0 0 1 .5.5V15h3z" />
                                        </svg>
                                    </div>
                                    <div class="flex-grow-1 min-w-0">
                                        <span class="text-body-secondary text-uppercase fw-semibold d-block" style="font-size: 0.68rem; letter-spacing: 0.5px;">Instansi Pengundang</span>
                                        <span class="fw-semibold text-body-emphasis small text-break">{{ $todayItem->pengundang }}</span>
                                    </div>
                                </div>

                                <!-- Petugas Hadir -->
                                <div class="d-flex align-items-start gap-2">
                                    <div class="icon-badge-box bg-primary-subtle text-primary">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-check-fill" viewBox="0 0 16 16">
                                            <path fill-rule="evenodd" d="M15.854 5.146a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 0 1 .708-.708L12.5 7.793l2.646-2.647a.5.5 0 0 1 .708 0" />
                                            <path d="M1 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6" />
                                        </svg>
                                    </div>
                                    <div class="flex-grow-1 min-w-0">
                                        <span class="text-body-secondary text-uppercase fw-semibold d-block" style="font-size: 0.68rem; letter-spacing: 0.5px;">Petugas Hadir / Disposisi</span>
                                        <span class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle text-wrap text-start mt-1 fw-medium py-1 px-2">
                                            {{ $todayItem->petugas_hadir }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        <!-- FILTER TABS & CONTROL TOOLBAR -->
        <div class="card border border-secondary-subtle bg-body-tertiary mb-4 no-print">
            <div class="card-body p-3">
                <div class="row g-3 align-items-center justify-content-between">
                    <!-- Nav Tabs Filter -->
                    <div class="col-12 col-xl-7">
                        <ul class="nav nav-pills flex-wrap gap-1">
                            <li class="nav-item">
                                <a class="nav-link {{ $filter === 'semua' && !$date ? 'active' : 'text-body-secondary' }}" href="{{ url()->current() }}?filter=semua">
                                    Semua Agenda
                                    <span class="badge text-bg-secondary ms-1 rounded-pill">{{ $countTotal }}</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ $filter === 'hari-ini' ? 'active' : 'text-body-secondary' }}" href="{{ url()->current() }}?filter=hari-ini">
                                    Hari Ini
                                    <span class="badge text-bg-danger ms-1 rounded-pill">{{ $countHariIni }}</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ $filter === 'besok' ? 'active' : 'text-body-secondary' }}" href="{{ url()->current() }}?filter=besok">
                                    Besok
                                    <span class="badge text-bg-warning ms-1 rounded-pill">{{ $countBesok }}</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ $filter === 'minggu-ini' ? 'active' : 'text-body-secondary' }}" href="{{ url()->current() }}?filter=minggu-ini">
                                    7 Hari Mendatang
                                    <span class="badge text-bg-info ms-1 rounded-pill">{{ $countMingguIni }}</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ $filter === 'bulan-ini' ? 'active' : 'text-body-secondary' }}" href="{{ url()->current() }}?filter=bulan-ini">
                                    Bulan Ini
                                </a>
                            </li>
                            @if(count($kegiatanHariIni) > 0)
                            <li class="nav-item">
                                <a class="nav-link text-success" href="#sectionRapatInternal">
                                    Rapat Internal
                                    <span class="badge bg-success-subtle text-success-emphasis ms-1">{{ count($kegiatanHariIni) }}</span>
                                </a>
                            </li>
                            @endif
                        </ul>
                    </div>

                    <!-- Search & View Mode Switcher -->
                    <div class="col-12 col-xl-5">
                        <div class="d-flex align-items-center gap-2 justify-content-xl-end flex-wrap">
                            <form action="{{ url()->current() }}" method="GET" class="d-flex align-items-center gap-2 flex-grow-1 flex-md-grow-0">
                                @if($filter && $filter !== 'semua')
                                    <input type="hidden" name="filter" value="{{ $filter }}">
                                @endif
                                <div class="input-group input-group-sm" style="max-width: 190px;">
                                    <input type="date" name="tanggal" class="form-control" value="{{ $date }}" title="Filter berdasarkan tanggal tertentu" onchange="this.form.submit()">
                                </div>
                                <div class="input-group input-group-sm" style="max-width: 220px;">
                                    <span class="input-group-text">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="currentColor" class="bi bi-search" viewBox="0 0 16 16">
                                            <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0" />
                                        </svg>
                                    </span>
                                    <input type="text" id="liveSearchInput" name="search" class="form-control" placeholder="Cari acara / tempat..." value="{{ $search }}">
                                </div>
                                @if($date || $search)
                                    <a href="{{ url()->current() }}" class="btn btn-sm btn-outline-danger" title="Reset filter">
                                        Reset
                                    </a>
                                @endif
                            </form>

                            <!-- View Mode Button Group -->
                            <div class="btn-group btn-group-sm" role="group" aria-label="Mode Tampilan">
                                <button type="button" class="btn btn-outline-primary active" id="btnViewCard" title="Tampilan Kartu">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="currentColor" class="bi bi-grid-fill" viewBox="0 0 16 16">
                                        <path d="M1 2.5A1.5 1.5 0 0 1 2.5 1h3A1.5 1.5 0 0 1 7 2.5v3A1.5 1.5 0 0 1 5.5 7h-3A1.5 1.5 0 0 1 1 5.5zm8 0A1.5 1.5 0 0 1 10.5 1h3A1.5 1.5 0 0 1 15 2.5v3A1.5 1.5 0 0 1 13.5 7h-3A1.5 1.5 0 0 1 9 5.5zm-8 8A1.5 1.5 0 0 1 2.5 9h3A1.5 1.5 0 0 1 7 10.5v3A1.5 1.5 0 0 1 5.5 15h-3A1.5 1.5 0 0 1 1 13.5zm8 0A1.5 1.5 0 0 1 10.5 9h3a1.5 1.5 0 0 1 1.5 1.5v3a1.5 1.5 0 0 1-1.5 1.5h-3A1.5 1.5 0 0 1 9 13.5z" />
                                    </svg>
                                </button>
                                <button type="button" class="btn btn-outline-primary" id="btnViewTable" title="Tampilan Tabel">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="currentColor" class="bi bi-table" viewBox="0 0 16 16">
                                        <path d="M0 2a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm15 2h-4v3h4zm0 4h-4v3h4zm0 4h-4v3h3a1 1 0 0 0 1-1zm-5 3v-3H6v3zm-5 0v-3H1v2a1 1 0 0 0 1 1zm-4-4h4V8H1zm0-4h4V4H1zm5-3v3h4V4zm4 4H6v3h4z" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- DAFTAR AGENDA: CARD VIEW CONTAINER -->
        <div id="cardViewContainer">
            @if(count($agendas) > 0)
                <div class="row g-3 g-md-4" id="agendaCardList">
                    @foreach($agendas as $agenda)
                        @php
                            $tglAgenda = \Illuminate\Support\Carbon::parse($agenda->tanggal_agenda);
                            $isToday = $tglAgenda->isToday();
                            $isTomorrow = $tglAgenda->isTomorrow();
                            $isPast = $tglAgenda->isPast() && !$isToday;

                            $highlightClass = $isToday ? 'today-highlight' : ($isTomorrow ? 'tomorrow-highlight' : ($isPast ? 'past-highlight' : 'upcoming-highlight'));
                            $statusBadge = $isToday
                                ? '<span class="badge text-bg-danger"><span class="pulse-bullet-sm me-1"></span>Hari Ini</span>'
                                : ($isTomorrow
                                    ? '<span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle fw-semibold">Besok</span>'
                                    : ($isPast
                                        ? '<span class="badge bg-secondary-subtle text-secondary-emphasis">Selesai</span>'
                                        : '<span class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle fw-semibold">Akan Datang</span>'));
                        @endphp
                        <div class="col-12 col-md-6 col-xl-4 agenda-item-element d-flex align-items-stretch"
                             data-title="{{ strtolower($agenda->nama_agenda) }}"
                             data-tempat="{{ strtolower($agenda->tempat_agenda) }}"
                             data-pengundang="{{ strtolower($agenda->pengundang) }}"
                             data-petugas="{{ strtolower($agenda->petugas_hadir) }}">
                            <div class="agenda-card {{ $highlightClass }} rounded-3 border border-secondary-subtle bg-body-tertiary p-3 p-lg-4 w-100 d-flex flex-column">
                                <!-- 1. Header: Tanggal & Waktu & Status -->
                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 pb-2 mb-3 border-bottom border-secondary-subtle">
                                    <div class="d-flex align-items-center gap-1 flex-wrap">
                                        <span class="badge bg-secondary-subtle text-body-emphasis fw-semibold px-2 py-1">
                                            {{ formatTanggalIndo($agenda->tanggal_agenda) }}
                                        </span>
                                        <span class="badge bg-primary-subtle text-primary-emphasis fw-bold px-2 py-1">
                                            {{ \Illuminate\Support\Carbon::parse($agenda->waktu)->format('H:i') }} WIB
                                        </span>
                                    </div>
                                    <div>
                                        {!! $statusBadge !!}
                                    </div>
                                </div>

                                <!-- 2. Acara / Nama Agenda -->
                                <h3 class="fw-bold text-body-emphasis mb-3 agenda-title" title="{{ $agenda->nama_agenda }}">
                                    {{ $agenda->nama_agenda }}
                                </h3>

                                <!-- 3. Panel Rincian Terstruktur -->
                                <div class="rounded-3 border border-secondary-subtle bg-body p-3 flex-grow-1 d-flex flex-column justify-content-between">
                                    <!-- Tempat / Lokasi -->
                                    <div class="d-flex align-items-start gap-2 mb-2 pb-2 border-bottom border-secondary-subtle">
                                        <div class="icon-badge-box bg-danger-subtle text-danger">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-geo-alt-fill" viewBox="0 0 16 16">
                                                <path d="M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10m0-7a3 3 0 1 1 0-6 3 3 0 0 1 0 6" />
                                            </svg>
                                        </div>
                                        <div class="flex-grow-1 min-w-0">
                                            <span class="text-body-secondary text-uppercase fw-semibold d-block" style="font-size: 0.68rem; letter-spacing: 0.5px;">Tempat / Lokasi</span>
                                            <span class="fw-semibold text-body-emphasis small text-break">{{ $agenda->tempat_agenda }}</span>
                                        </div>
                                    </div>

                                    <!-- Pengundang / Instansi -->
                                    <div class="d-flex align-items-start gap-2 mb-2 pb-2 border-bottom border-secondary-subtle">
                                        <div class="icon-badge-box bg-info-subtle text-info">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-building" viewBox="0 0 16 16">
                                                <path d="M4 2.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5zm3 0a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5zm3.5-.5a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 .5.5h1a.5.5 0 0 0 .5-.5v-1a.5.5 0 0 0-.5-.5zM4 5.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5zM7.5 5a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 .5.5h1a.5.5 0 0 0 .5-.5v-1a.5.5 0 0 0-.5-.5zm2.5.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5zM4.5 8a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 .5.5h1a.5.5 0 0 0 .5-.5v-1a.5.5 0 0 0-.5-.5zm2.5.5a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-1a.5.5 0 0 1-.5-.5zm3.5-.5a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 .5.5h1a.5.5 0 0 0 .5-.5v-1a.5.5 0 0 0-.5-.5z" />
                                                <path d="M2 1a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v14a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1zm11 0H3v14h3v-2.5a.5.5 0 0 1 .5-.5h3a.5.5 0 0 1 .5.5V15h3z" />
                                            </svg>
                                        </div>
                                        <div class="flex-grow-1 min-w-0">
                                            <span class="text-body-secondary text-uppercase fw-semibold d-block" style="font-size: 0.68rem; letter-spacing: 0.5px;">Instansi Pengundang</span>
                                            <span class="fw-semibold text-body-emphasis small text-break">{{ $agenda->pengundang }}</span>
                                        </div>
                                    </div>

                                    <!-- Petugas Hadir / Disposisi -->
                                    <div class="d-flex align-items-start gap-2">
                                        <div class="icon-badge-box bg-primary-subtle text-primary">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-check-fill" viewBox="0 0 16 16">
                                                <path fill-rule="evenodd" d="M15.854 5.146a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 0 1 .708-.708L12.5 7.793l2.646-2.647a.5.5 0 0 1 .708 0" />
                                                <path d="M1 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6" />
                                            </svg>
                                        </div>
                                        <div class="flex-grow-1 min-w-0">
                                            <span class="text-body-secondary text-uppercase fw-semibold d-block" style="font-size: 0.68rem; letter-spacing: 0.5px;">Petugas Hadir / Disposisi</span>
                                            <span class="badge bg-primary-subtle text-primary-emphasis border border-primary-subtle text-wrap text-start mt-1 fw-medium py-1 px-2">
                                                {{ $agenda->petugas_hadir }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <!-- Empty State -->
                <div class="card border border-secondary-subtle bg-body-tertiary text-center py-5">
                    <div class="card-body">
                        <div class="d-inline-flex align-items-center justify-content-center bg-primary-subtle text-primary rounded-circle mb-3" style="width: 70px; height: 70px;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" class="bi bi-calendar-x" viewBox="0 0 16 16">
                                <path d="M6.146 7.146a.5.5 0 0 1 .708 0L8 8.293l1.146-1.147a.5.5 0 1 1 .708.708L8.707 9l1.147 1.146a.5.5 0 0 1-.708.708L8 9.707l-1.146 1.147a.5.5 0 0 1-.708-.708L7.293 9 6.146 7.854a.5.5 0 0 1 0-.708" />
                                <path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5M1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4z" />
                            </svg>
                        </div>
                        <h4 class="fw-bold text-body-emphasis mb-2">Tidak Ada Agenda Ditemukan</h4>
                        <p class="text-body-secondary mb-4 mx-auto" style="max-width: 500px;">
                            Tidak ada jadwal kegiatan atau agenda pimpinan untuk kriteria filter yang dipilih. Silakan periksa kembali atau pilih filter tanggal lain.
                        </p>
                        <a href="{{ url()->current() }}" class="btn btn-primary rounded-pill px-4">
                            Tampilkan Semua Agenda
                        </a>
                    </div>
                </div>
            @endif
        </div>

        <!-- DAFTAR AGENDA: TABLE VIEW CONTAINER -->
        <div id="tableViewContainer" style="display: none;">
            <div class="card border border-secondary-subtle bg-body-tertiary overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th class="text-center" style="width: 50px;">No</th>
                                <th style="width: 170px;">Hari / Tanggal</th>
                                <th style="width: 100px;">Waktu</th>
                                <th>Nama Acara / Agenda</th>
                                <th>Tempat / Lokasi</th>
                                <th>Pengundang</th>
                                <th>Petugas Hadir / Disposisi</th>
                            </tr>
                        </thead>
                        <tbody id="agendaTableBody">
                            @forelse($agendas as $idx => $item)
                                @php
                                    $tgl = \Illuminate\Support\Carbon::parse($item->tanggal_agenda);
                                    $isToday = $tgl->isToday();
                                @endphp
                                <tr class="{{ $isToday ? 'table-active' : '' }} agenda-item-element"
                                    data-title="{{ strtolower($item->nama_agenda) }}"
                                    data-tempat="{{ strtolower($item->tempat_agenda) }}"
                                    data-pengundang="{{ strtolower($item->pengundang) }}"
                                    data-petugas="{{ strtolower($item->petugas_hadir) }}">
                                    <td class="text-center fw-bold">{{ $loop->iteration }}</td>
                                    <td>
                                        <div class="fw-bold text-body-emphasis">{{ formatTanggalIndo($item->tanggal_agenda) }}</div>
                                        @if($isToday)
                                            <span class="badge text-bg-danger mt-1">Hari Ini</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-primary-subtle text-primary-emphasis fw-semibold">
                                            {{ \Illuminate\Support\Carbon::parse($item->waktu)->format('H:i') }} WIB
                                        </span>
                                    </td>
                                    <td class="fw-semibold text-body-emphasis" style="min-width: 240px;">
                                        {{ $item->nama_agenda }}
                                    </td>
                                    <td style="min-width: 160px;">
                                        {{ $item->tempat_agenda }}
                                    </td>
                                    <td style="min-width: 160px;">
                                        {{ $item->pengundang }}
                                    </td>
                                    <td style="min-width: 180px;">
                                        <span class="badge bg-info-subtle text-info-emphasis text-wrap text-start">
                                            {{ $item->petugas_hadir }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-body-secondary">
                                        Tidak ada agenda kegiatan yang tersedia.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        @if(count($kegiatanHariIni) > 0)
        <!-- SECTION RAPAT INTERNAL BAPPERIDA HARI INI -->
        <div class="mt-5" id="sectionRapatInternal">
            <div class="card border border-secondary-subtle bg-body-tertiary">
                <div class="card-header bg-transparent border-bottom border-secondary-subtle py-3 d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon bg-success-subtle text-success" style="width: 40px; height: 40px;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-door-open-fill" viewBox="0 0 16 16">
                                <path d="M1.5 15a.5.5 0 0 0 0 1h13a.5.5 0 0 0 0-1H13V2.5A1.5 1.5 0 0 0 11.5 1H11V.5a.5.5 0 0 0-.57-.495l-7 1A.5.5 0 0 0 3 1.5V15zM11 2h.5a.5.5 0 0 1 .5.5V15h-1zm-2.5 8c-.276 0-.5-.448-.5-1s.224-1 .5-1 .5.448.5 1-.224 1-.5 1" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="fs-5 mb-0 fw-bold text-body-emphasis">Pemanfaatan Ruang Rapat Internal Bapperida Hari Ini</h2>
                            <small class="text-body-secondary">Agenda rapat internal kantor Bapperida Kota Pasuruan</small>
                        </div>
                    </div>
                    <span class="badge bg-success-subtle text-success-emphasis border border-success-subtle px-3 py-2 rounded-pill">
                        {{ count($kegiatanHariIni) }} Ruangan Digunakan
                    </span>
                </div>
                <div class="card-body p-3 p-md-4">
                    <div class="row g-3">
                        @foreach($kegiatanHariIni as $rapat)
                        <div class="col-12 col-md-6 col-lg-4">
                            <div class="p-3 rounded-3 border border-secondary-subtle bg-body h-100 d-flex flex-column">
                                <div class="d-flex align-items-center justify-content-between gap-2 mb-2 flex-wrap">
                                    <span class="badge bg-success-subtle text-success-emphasis fw-semibold">
                                        {{ $rapat->ruangan->nama_ruangan ?? 'Ruang Rapat' }}
                                    </span>
                                    <span class="badge bg-primary-subtle text-primary-emphasis">
                                        {{ \Illuminate\Support\Carbon::parse($rapat->waktu_mulai)->format('H:i') }} - {{ \Illuminate\Support\Carbon::parse($rapat->waktu_selesai)->format('H:i') }} WIB
                                    </span>
                                </div>
                                <h3 class="fs-6 fw-bold text-body-emphasis mb-2">
                                    {{ $rapat->nama_kegiatan }}
                                </h3>
                                <p class="text-body-secondary small mb-3 text-truncate-2 flex-grow-1">
                                    {{ $rapat->deskripsi ?? 'Tidak ada keterangan tambahan.' }}
                                </p>
                                <div class="pt-2 border-top border-secondary-subtle d-flex align-items-center justify-content-between small text-body-secondary mt-auto">
                                    <span>Bidang: <strong class="text-body-emphasis">{{ $rapat->bidang->keterangan ?? ($rapat->bidang->nama_bidang ?? '-') }}</strong></span>
                                    <span class="text-uppercase fw-semibold text-success">{{ $rapat->status ?? 'Terjadwal' }}</span>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        @endif

    </main>

    <!-- Footer Responsif Portal e-APIK -->
    <div class="container px-3 px-md-4 no-print">
        <footer class="row row-cols-1 row-cols-md-4 py-4 py-md-5 my-4 my-md-5 border-top border-secondary-subtle g-4">
            <div class="col">
                <a href="/" class="d-flex align-items-center mb-3 link-body-emphasis text-decoration-none" aria-label="e-APIK Bapperida">
                    <img src="{{ asset('img/logo/logo-eapik.png') }}" width="110" alt="Logo e-APIK">
                </a>
                <p class="text-body-secondary small mb-0">&copy; {{ date('Y') }} Bapperida Kota Pasuruan</p>
            </div>
            <div class="col d-none d-md-block"></div>
            <div class="col">
                <h5 class="fs-6 fw-bold">Link Terkait</h5>
                <ul class="nav flex-column small">
                    <li class="nav-item mb-2">
                        <a href="https://bapperida.pasuruankota.go.id" target="_blank" rel="noopener" class="nav-link p-0 text-body-secondary">Bapperida Kota Pasuruan</a>
                    </li>
                    <li class="nav-item mb-2">
                        <a href="https://pasuruankota.go.id" target="_blank" rel="noopener" class="nav-link p-0 text-body-secondary">Pemerintah Kota Pasuruan</a>
                    </li>
                </ul>
            </div>
            <div class="col">
                <h5 class="fs-6 fw-bold">Kontak Kami</h5>
                <ul class="nav flex-column small text-body-secondary">
                    <li class="nav-item mb-1">
                        Jl. Sultan Agung No. 32 Kota Pasuruan
                    </li>
                    <li class="nav-item">
                        Telp/Fax 0343-424064
                    </li>
                </ul>
            </div>
        </footer>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // 1. JAM DIGITAL REALTIME INDONESIA
            function updateLiveClock() {
                const now = new Date();
                const hariNames = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
                const bulanNames = [
                    'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
                ];

                const hari = hariNames[now.getDay()];
                const tgl = String(now.getDate()).padStart(2, '0');
                const bln = bulanNames[now.getMonth()];
                const thn = now.getFullYear();

                const jam = String(now.getHours()).padStart(2, '0');
                const mnt = String(now.getMinutes()).padStart(2, '0');
                const dtk = String(now.getSeconds()).padStart(2, '0');

                const clockEl = document.getElementById('liveClockDisplay');
                if (clockEl) {
                    clockEl.textContent = `${hari}, ${tgl} ${bln} ${thn} • ${jam}:${mnt}:${dtk} WIB`;
                }
            }
            setInterval(updateLiveClock, 1000);
            updateLiveClock();

            // 2. TOGGLE CARD VIEW VS TABLE VIEW
            const btnViewCard = document.getElementById('btnViewCard');
            const btnViewTable = document.getElementById('btnViewTable');
            const cardViewContainer = document.getElementById('cardViewContainer');
            const tableViewContainer = document.getElementById('tableViewContainer');

            if (btnViewCard && btnViewTable) {
                btnViewCard.addEventListener('click', function () {
                    btnViewCard.classList.add('active');
                    btnViewTable.classList.remove('active');
                    cardViewContainer.style.display = 'block';
                    tableViewContainer.style.display = 'none';
                });

                btnViewTable.addEventListener('click', function () {
                    btnViewTable.classList.add('active');
                    btnViewCard.classList.remove('active');
                    cardViewContainer.style.display = 'none';
                    tableViewContainer.style.display = 'block';
                });
            }

            // 3. FULLSCREEN MODE TOGGLE
            const btnFullscreen = document.getElementById('btnFullscreen');
            if (btnFullscreen) {
                btnFullscreen.addEventListener('click', function () {
                    if (!document.fullscreenElement) {
                        document.documentElement.requestFullscreen().catch(err => {
                            console.warn(`Gagal masuk mode layar penuh: ${err.message}`);
                        });
                    } else if (document.exitFullscreen) {
                        document.exitFullscreen();
                    }
                });
            }

            // 4. AUTO-REFRESH SETIAP 60 DETIK (Dapat Dijeda)
            let refreshSeconds = 60;
            let isAutoRefreshActive = true;
            const refreshText = document.getElementById('refreshText');
            const refreshDot = document.getElementById('refreshDot');
            const btnToggleAutoRefresh = document.getElementById('btnToggleAutoRefresh');

            setInterval(function () {
                if (!isAutoRefreshActive) return;

                refreshSeconds--;
                if (refreshText) {
                    refreshText.textContent = `Auto-Refresh (${refreshSeconds}s)`;
                }

                if (refreshSeconds <= 0) {
                    window.location.reload();
                }
            }, 1000);

            if (btnToggleAutoRefresh) {
                btnToggleAutoRefresh.addEventListener('click', function () {
                    isAutoRefreshActive = !isAutoRefreshActive;
                    if (isAutoRefreshActive) {
                        refreshDot.style.backgroundColor = 'var(--bs-success)';
                        refreshText.textContent = `Auto-Refresh (${refreshSeconds}s)`;
                        btnToggleAutoRefresh.classList.remove('btn-outline-danger');
                        btnToggleAutoRefresh.classList.add('btn-outline-secondary');
                    } else {
                        refreshDot.style.backgroundColor = 'var(--bs-danger)';
                        refreshText.textContent = 'Auto-Refresh (Dijeda)';
                        btnToggleAutoRefresh.classList.remove('btn-outline-secondary');
                        btnToggleAutoRefresh.classList.add('btn-outline-danger');
                    }
                });
            }

            // 5. LIVE SEARCH INSTAN DI SISI CLIENT
            const liveSearchInput = document.getElementById('liveSearchInput');
            if (liveSearchInput) {
                liveSearchInput.addEventListener('input', function (e) {
                    const keyword = e.target.value.toLowerCase().trim();
                    const items = document.querySelectorAll('.agenda-item-element');

                    items.forEach(item => {
                        const title = item.getAttribute('data-title') || '';
                        const tempat = item.getAttribute('data-tempat') || '';
                        const pengundang = item.getAttribute('data-pengundang') || '';
                        const petugas = item.getAttribute('data-petugas') || '';

                        if (title.includes(keyword) || tempat.includes(keyword) || pengundang.includes(keyword) || petugas.includes(keyword)) {
                            item.style.display = '';
                        } else {
                            item.style.display = 'none';
                        }
                    });
                });
            }
        });
    </script>
</body>

</html>