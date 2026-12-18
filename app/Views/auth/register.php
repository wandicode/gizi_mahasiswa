<?php
$errors     = session()->getFlashdata('errors') ?? ($errors ?? []);
$hasSuccess = !empty(session()->getFlashdata('success')) || !empty($pesan);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Buat Akun - GiziMahasiswa') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/mascot.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/auth_blob.css') ?>?v=morph5">
    <link rel="stylesheet" href="<?= base_url('assets/css/auth_mascot.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/auth_glass.css') ?>?v=<?= @filemtime(FCPATH . 'assets/css/auth_glass.css') ?>">
</head>
<body class="gm-auth-body">
    <div class="gm-auth-bg" aria-hidden="true">
        <span class="gm-bg-orb gm-bg-orb--top"></span>
        <span class="gm-bg-orb gm-bg-orb--bottom"></span>
    </div>

    <main class="gm-auth-container">
        <section class="gm-blob-stage" aria-label="Form Buat Akun GiziMahasiswa">
            <div class="gm-blob-layer gm-blob-layer--back" aria-hidden="true"></div>
            <div class="gm-blob-layer gm-blob-layer--glass" aria-hidden="true"></div>

            <div class="gm-auth-content">
                <div class="gm-auth-mascot-wrap">
                    <?= view('dashboard/partials/mascot_chart', [
                        'mascotId'     => 'auth_register',
                        'mascotAria'   => 'Maskot GiziMahasiswa',
                        'mascotBubble' => 'Yuk daftar dulu biar asupan gizimu terpantau 🥗',
                    ]) ?>
                </div>

                <h1 class="gm-auth-heading">Buat Akun</h1>
                <p class="gm-auth-brand">GiziMahasiswa</p>
                <p class="gm-auth-desc">Buat akun baru menggunakan <strong>Nama</strong> dan <strong>NIM</strong></p>

                <?php if (!empty($errors)): ?>
                    <div class="gm-auth-alert gm-auth-alert--danger" role="alert">
                        <ul class="gm-error-list">
                            <?php if (is_array($errors)): ?>
                                <?php foreach ($errors as $err): ?>
                                    <li><?= esc($err) ?></li>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <li><?= esc($errors) ?></li>
                            <?php endif; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="post" action="<?= base_url('auth/register') ?>" class="gm-auth-form" id="gmRegisterForm">
                    <?= csrf_field() ?>

                    <div class="gm-field-row">
                        <label for="nama" class="gm-icon-badge" aria-label="Nama">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="8" r="4"></circle>
                                <path d="M5 20c0-3.2 3.1-5.5 7-5.5s7 2.3 7 5.5"></path>
                            </svg>
                        </label>
                        <div class="gm-pill-wrap">
                            <input
                                type="text"
                                id="nama"
                                name="nama"
                                class="gm-pill-input"
                                placeholder="Masukkan nama lengkap"
                                value="<?= old('nama') ?>"
                                required
                                autofocus
                            >
                        </div>
                    </div>

                    <div class="gm-field-row">
                        <label for="nim" class="gm-icon-badge" aria-label="NIM">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="5" width="18" height="14" rx="2"></rect>
                                <circle cx="8.5" cy="12" r="2"></circle>
                                <path d="M13 10h5"></path>
                                <path d="M13 14h4"></path>
                            </svg>
                        </label>
                        <div class="gm-pill-wrap">
                            <input
                                type="text"
                                id="nim"
                                name="nim"
                                class="gm-pill-input"
                                placeholder="Masukkan NIM"
                                value="<?= old('nim') ?>"
                                required
                            >
                        </div>
                    </div>

                    <button type="submit"
                            class="gm-submit-pill gm-morph-btn <?= $hasSuccess ? 'is-success' : '' ?>"
                            id="gmRegisterSubmitBtn"
                            data-min-loading-ms="850"
                            data-redirect-delay-ms="550"
                            data-fallback-redirect="<?= base_url('login') ?>">
                        <span class="gm-morph-spinner" aria-hidden="true"></span>
                        <svg class="gm-morph-check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                        <span class="gm-morph-label" data-default-text="Buat Akun" data-success-text="Berhasil"><?= $hasSuccess ? 'Berhasil' : 'Buat Akun' ?></span>
                    </button>
                </form>

                <p class="gm-auth-footer">
                    Sudah punya akun?
                    <a href="<?= base_url('login') ?>" class="gm-auth-link">Masuk di sini</a>
                </p>
            </div>
        </section>
    </main>

    <!-- Aksi maskot & animasi tombol auth -->
    <script src="<?= base_url('assets/js/mascot.js') ?>"></script>
    <script src="<?= base_url('assets/js/auth_morph.js') ?>?v=1.0"></script>
</body>
</html>