<?php
$uriSegment = service('uri')->getSegment(1);
$namaUser   = $user['nama'] ?? session()->get('nama') ?? 'Mahasiswa';
$nimUser    = $user['nim'] ?? session()->get('nim') ?? '-';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Gizi Mahasiswa') ?></title>

    <script>
        (function () {
            try {
                if (localStorage.getItem('gm_theme_mode') === 'dark') {
                    document.documentElement.classList.add('gm-dark-mode');
                }
            } catch (e) {}
        })();
    </script>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/custom.css') ?>?v=2.1" rel="stylesheet">
    <link href="<?= base_url('assets/css/theme_mode.css') ?>?v=1.2" rel="stylesheet">
    <link href="<?= base_url('assets/css/mascot.css') ?>?v=1.0" rel="stylesheet">
    
<!-------------------------- CSS MASKOT TENGAH DIAGRAM ------------------------------>
    <link href="<?= base_url('assets/css/mascot_chart.css') ?>?v=1.0" rel="stylesheet">
</head>
<body>
<div class="gm-shell">
    <header class="gm-topbar d-flex align-items-center justify-content-between px-3 px-lg-4">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-link text-white p-1 d-lg-none text-decoration-none fs-4"
                    type="button"
                    id="btnToggleSidebar"
                    aria-label="Buka Menu Navigasi">
                &#9776;
            </button>

            <a href="<?= base_url() ?>" class="text-white text-decoration-none fw-bold fs-5 d-flex align-items-center gap-2">
                <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-white text-primary fw-bold"
                      style="width: 32px; height: 32px; font-size: 0.95rem;">
                    GM
                </span>
                <span>GiziMahasiswa</span>
            </a>
        </div>

        <div class="d-flex align-items-center gap-3">
            <button type="button"
                    id="gmThemeToggleBtn"
                    class="gm-theme-toggle"
                    title="Ganti Mode Terang / Gelap"
                    aria-label="Ganti Mode Terang / Gelap"
                    aria-pressed="false">
                <svg id="gmIconMoon" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
                </svg>
                <svg id="gmIconSun" viewBox="0 0 24 24" style="display: none;" aria-hidden="true">
                    <circle cx="12" cy="12" r="5"></circle>
                    <line x1="12" y1="1" x2="12" y2="3"></line>
                    <line x1="12" y1="21" x2="12" y2="23"></line>
                    <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line>
                    <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line>
                    <line x1="1" y1="12" x2="3" y2="12"></line>
                    <line x1="21" y1="12" x2="23" y2="12"></line>
                    <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line>
                    <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>
                </svg>
            </button>

            <div class="dropdown">
                <button class="btn btn-link text-white text-decoration-none dropdown-toggle d-flex align-items-center gap-2 p-0"
                        type="button"
                        data-bs-toggle="dropdown"
                        aria-expanded="false">
                    <span class="d-none d-sm-inline small fw-semibold"><?= esc($namaUser) ?></span>
                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-white text-primary fw-bold"
                          style="width: 34px; height: 34px;">
                        <?= esc(mb_strtoupper(mb_substr($namaUser, 0, 1))) ?>
                    </span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3 mt-2">
                    <li class="px-3 py-2 border-bottom">
                        <div class="fw-bold small text-dark"><?= esc($namaUser) ?></div>
                        <div class="text-muted" style="font-size: 0.75rem;">NIM: <?= esc($nimUser) ?></div>
                    </li>
                    <li><a class="dropdown-item py-2 small" href="<?= base_url() ?>">Dashboard</a></li>
                    <li><a class="dropdown-item py-2 small" href="<?= base_url('profil') ?>">Profil</a></li>
                    <li><a class="dropdown-item py-2 small" href="<?= base_url('riwayat-harian') ?>">Riwayat Harian</a></li>
                    <li><a class="dropdown-item py-2 small" href="<?= base_url('makanan') ?>">Input Makanan</a></li>
                    <li><hr class="dropdown-divider my-1"></li>
                    <li><a class="dropdown-item py-2 small text-danger" href="<?= base_url('logout') ?>">Keluar</a></li>
                </ul>
            </div>
        </div>
    </header>

    <div class="gm-body-wrap">
        <aside class="gm-sidebar" id="gmSidebar">
            <div class="d-flex align-items-center gap-2 px-2 pb-3 mb-2 border-bottom border-light border-opacity-10">
                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold flex-shrink-0"
                     style="width: 40px; height: 40px;">
                    <?= esc(mb_strtoupper(mb_substr($namaUser, 0, 1))) ?>
                </div>
                <div class="overflow-hidden">
                    <div class="fw-semibold text-white small text-truncate"><?= esc($namaUser) ?></div>
                    <div class="text-truncate" style="font-size: 0.75rem; color: rgba(255,255,255,0.65);">
                        NIM <?= esc($nimUser) ?>
                    </div>
                </div>
            </div>

            <div class="gm-nav-label">Menu Utama</div>
            <nav class="nav flex-column">
                <a class="nav-link <?= ($uriSegment === '') ? 'active' : '' ?>"
                   href="<?= base_url() ?>">
                    Dashboard
                </a>
                <a class="nav-link <?= ($uriSegment === 'makanan') ? 'active' : '' ?>"
                   href="<?= base_url('makanan') ?>">
                    Input Makanan
                </a>
                <a class="nav-link <?= ($uriSegment === 'riwayat-harian') ? 'active' : '' ?>"
                   href="<?= base_url('riwayat-harian') ?>">
                    Riwayat Harian
                </a>
                <a class="nav-link <?= ($uriSegment === 'profil') ? 'active' : '' ?>"
                   href="<?= base_url('profil') ?>">
                    Profil
                </a>
            </nav>

<!------------------------------MASKOT SIDEBAR------------------------------------------>

            <div class="gm-mascot-box" id="gmMascotBox_sidebar">
                <div class="gm-mascot-bubble" id="gmMascotBubble_sidebar">Halo! Sentuh aku ya</div>

                <button type="button"
                        class="gm-mascot-btn"
                        id="gmMascotBtn_sidebar"
                        aria-label="Sentuh karakter maskot GiziMahasiswa di sidebar">
                    <svg class="gm-mascot-svg" id="gmMascotSvg_sidebar" viewBox="0 0 120 120">
                        <path d="M60 22 C52 10, 36 12, 36 24 C46 25, 54 24, 60 22 Z" fill="#22c55e" />
                        <path d="M60 22 C68 10, 84 12, 84 24 C74 25, 66 24, 60 22 Z" fill="#4ade80" />
                        <line x1="60" y1="22" x2="60" y2="30" stroke="#16a34a" stroke-width="3" stroke-linecap="round" />

                        <circle cx="60" cy="64" r="34" fill="#3b82f6" />
                        <circle cx="60" cy="64" r="34" fill="none" stroke="#93c5fd" stroke-width="2.5" opacity="0.55" />

                        <ellipse cx="38" cy="70" rx="5.5" ry="3.5" fill="#fb7185" opacity="0.75" />
                        <ellipse cx="82" cy="70" rx="5.5" ry="3.5" fill="#fb7185" opacity="0.75" />

                        <g class="gm-eye-normal">
                            <circle cx="47" cy="60" r="4.5" fill="#ffffff" />
                            <circle cx="48" cy="60" r="2.2" fill="#0f172a" />
                            <circle cx="73" cy="60" r="4.5" fill="#ffffff" />
                            <circle cx="74" cy="60" r="2.2" fill="#0f172a" />
                        </g>

                        <g class="gm-eye-happy">
                            <path d="M42 61 Q47 54 52 61" fill="none" stroke="#ffffff" stroke-width="3" stroke-linecap="round" />
                            <path d="M68 61 Q73 54 78 61" fill="none" stroke="#ffffff" stroke-width="3" stroke-linecap="round" />
                        </g>

                        <g class="gm-eye-shock">
                            <circle cx="47" cy="60" r="6" fill="#ffffff" />
                            <circle cx="47" cy="60" r="2.3" fill="#0f172a" />
                            <circle cx="73" cy="60" r="6" fill="#ffffff" />
                            <circle cx="73" cy="60" r="2.3" fill="#0f172a" />
                        </g>

                        <path class="gm-mouth-normal"
                              d="M52 72 Q60 78 68 72"
                              fill="none"
                              stroke="#ffffff"
                              stroke-width="2.8"
                              stroke-linecap="round" />

                        <path class="gm-mouth-happy"
                              d="M50 71 Q60 83 70 71 Z"
                              fill="#ffffff" />

                        <ellipse class="gm-mouth-shock"
                                 cx="60"
                                 cy="74"
                                 rx="5"
                                 ry="6.5"
                                 fill="#ffffff" />
                    </svg>
                </button>
                <div class="gm-mascot-shadow"></div>
            </div>
<!--------------------------------MASKOT SIDEBAR------------------------------------------>
        </aside>

        <div class="gm-main-content">
            <main>