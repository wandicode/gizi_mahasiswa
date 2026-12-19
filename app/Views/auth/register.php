<?php
$errors       = session()->getFlashdata('errors') ?? ($errors ?? []);
$hasSuccess   = !empty(session()->getFlashdata('success')) || !empty($pesan);
$authCssFiles = [
    'assets/css/mascot.css',
    'assets/css/glass_bg_waves.css',
    'assets/css/auth/auth_blob.css',
    'assets/css/auth/auth_morph_btn.css',
    'assets/css/auth/auth_mascot.css',
    'assets/css/auth/auth_bg_overlay.css',
    'assets/css/auth/auth_glass_surface.css',
    'assets/css/auth/auth_register_steps.css',
];
?>
<?= view('auth/partials/head', [
    'title'        => $title ?? 'Buat Akun - GiziMahasiswa',
    'authCssFiles' => $authCssFiles,
]) ?>
<body class="gm-auth-body">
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
                <p class="gm-auth-desc" id="gmStepDesc">Langkah 1 dari 2: isi <strong>Nama</strong> dan <strong>NIM</strong></p>

                <?php if (!empty($errors)): ?>
                    <div class="gm-auth-alert gm-auth-alert--danger" role="alert">
                        <ul class="gm-error-list">
                            <?php foreach ((array) $errors as $err): ?>
                                <li><?= esc($err) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <div class="gm-auth-alert gm-auth-alert--danger d-none" id="gmNimStatus" role="status"></div>

                <form method="post" action="<?= base_url('auth/register') ?>" class="gm-auth-form" id="gmRegisterForm" data-check-nim-url="<?= base_url('auth/check-nim') ?>" novalidate>
                    <?= csrf_field() ?>

                    <div class="gm-step-panel" data-step="1" id="gmStep1">
                        <?= view('auth/partials/field_row', [
                            'id'          => 'nama',
                            'label'       => 'Nama',
                            'placeholder' => 'Masukkan nama',
                            'value'       => old('nama'),
                            'autofocus'   => true,
                            'icon'        => '<circle cx="12" cy="8" r="4"></circle><path d="M5 20c0-3.2 3.1-5.5 7-5.5s7 2.3 7 5.5"></path>',
                        ]) ?>
                        <?= view('auth/partials/field_row', [
                            'id'          => 'nim',
                            'label'       => 'NIM',
                            'placeholder' => 'Masukkan NIM',
                            'value'       => old('nim'),
                            'icon'        => '<rect x="3" y="5" width="18" height="14" rx="2"></rect><circle cx="8.5" cy="12" r="2"></circle><path d="M13 10h5M13 14h4"></path>',
                        ]) ?>
                        <button type="button" class="gm-submit-pill gm-next-btn" id="gmNextBtn" disabled>Next</button>
                    </div>

                    <div class="gm-step-panel d-none" data-step="2" id="gmStep2">
                        <?= view('auth/partials/field_row', [
                            'id'          => 'password',
                            'type'        => 'password',
                            'label'       => 'Password',
                            'placeholder' => 'Minimal 6 karakter',
                            'minlength'   => 6,
                            'icon'        => '<rect x="3" y="11" width="18" height="11" rx="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path>',
                        ]) ?>
                        <?= view('auth/partials/field_row', [
                            'id'          => 'password_confirmation',
                            'type'        => 'password',
                            'label'       => 'Konfirmasi Password',
                            'placeholder' => 'Ulangi password (min. 6 karakter)',
                            'minlength'   => 6,
                            'icon'        => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path><polyline points="9 12 11 14 15 10"></polyline>',
                        ]) ?>

                        <div class="gm-step-actions">
                            <button type="button" class="gm-back-btn" id="gmBackBtn" aria-label="Kembali ke langkah 1" title="Kembali">
                                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="15 18 9 12 15 6"></polyline></svg>
                            </button>
                            <button type="submit" class="gm-submit-pill gm-morph-btn <?= $hasSuccess ? 'is-success' : '' ?>" id="gmRegisterSubmitBtn" data-min-loading-ms="850" data-redirect-delay-ms="550" data-fallback-redirect="<?= base_url('login') ?>">
                                <span class="gm-morph-spinner" aria-hidden="true"></span>
                                <svg class="gm-morph-check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg>
                                <span class="gm-morph-label" data-default-text="Buat Akun" data-success-text="Berhasil"><?= $hasSuccess ? 'Berhasil' : 'Buat Akun' ?></span>
                            </button>
                        </div>
                    </div>
                </form>

                <p class="gm-auth-footer">Sudah punya akun? <a href="<?= base_url('login') ?>" class="gm-auth-link">Masuk di sini</a></p>
            </div>
        </section>
    </main>

    <script src="<?= base_url('assets/js/mascot.js') ?>"></script>
    <script src="<?= base_url('assets/js/auth_register_steps.js') ?>?v=1.0"></script>
    <script src="<?= base_url('assets/js/auth_morph.js') ?>?v=1.1"></script>
</body>
</html>