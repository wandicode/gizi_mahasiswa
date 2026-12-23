<?php
$hasSuccess   = !empty($pesan);
$authCssFiles = [
    'assets/css/mascot.css',
    'assets/css/glass_bg_waves.css',
    'assets/css/auth/auth_blob.css',
    'assets/css/auth/auth_morph_btn.css',
    'assets/css/auth/auth_mascot.css',
    'assets/css/auth/auth_bg_overlay.css',
    'assets/css/auth/auth_glass_surface.css',
];
?>
<?= view('auth/partials/head', [
    'title'        => $title ?? 'Masuk - GiziMahasiswa',
    'authCssFiles' => $authCssFiles,
]) ?>
<body class="gm-auth-body">
    <main class="gm-auth-container">
        <section class="gm-blob-stage" aria-label="Form Masuk GiziMahasiswa">
            <div class="gm-blob-layer gm-blob-layer--back" aria-hidden="true"></div>
            <div class="gm-blob-layer gm-blob-layer--glass" aria-hidden="true"></div>

            <div class="gm-auth-content">
                <div class="gm-auth-mascot-wrap">
                    <?= view('dashboard/partials/mascot_chart', [
                        'mascotId'     => 'auth_login',
                        'mascotAria'   => 'Maskot GiziMahasiswa',
                        'mascotBubble' => 'Selamat datang! Isi NIM & password dulu ya 👋',
                    ]) ?>
                </div>

                <h1 class="gm-auth-heading">Masuk</h1>
                <p class="gm-auth-brand">GiziMahasiswa</p>
                <p class="gm-auth-desc">Masuk menggunakan <strong>NIM</strong> dan <strong>Password</strong></p>

                <?php if (!empty($error)): ?>
                    <div class="gm-auth-alert gm-auth-alert--danger" role="alert">
                        <?= esc($error) ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($pesan)): ?>
                    <div class="gm-auth-alert gm-auth-alert--success" role="alert">
                        <?= esc($pesan) ?>
                    </div>
                <?php endif; ?>

                <form method="post" action="<?= base_url('auth/login') ?>" class="gm-auth-form" id="gmLoginForm" autocomplete="off">
                    <?= csrf_field() ?>

                    <?= view('auth/partials/field_row', [
                        'id'           => 'nim',
                        'label'        => 'NIM',
                        'placeholder'  => 'Masukkan NIM',
                        'value'        => old('nim'),
                        'autocomplete' => 'off',
                        'autofocus'    => true,
                        'icon'         => '<rect x="3" y="5" width="18" height="14" rx="2"></rect><circle cx="8.5" cy="12" r="2"></circle><path d="M13 10h5M13 14h4"></path>',
                    ]) ?>

                    <?= view('auth/partials/field_row', [
                        'id'           => 'password',
                        'type'         => 'password',
                        'label'        => 'Password',
                        'placeholder'  => 'Masukkan password',
                        'autocomplete' => 'off',
                        'icon'         => '<rect x="3" y="11" width="18" height="11" rx="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path>',
                    ]) ?>

                    <button type="submit"
                            class="gm-submit-pill gm-morph-btn <?= $hasSuccess ? 'is-success' : '' ?>"
                            id="gmLoginSubmitBtn"
                            data-min-loading-ms="850"
                            data-redirect-delay-ms="550"
                            data-fallback-redirect="<?= base_url() ?>">
                        <span class="gm-morph-spinner" aria-hidden="true"></span>
                        <svg class="gm-morph-check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                        <span class="gm-morph-label" data-default-text="Masuk" data-success-text="Berhasil"><?= $hasSuccess ? 'Berhasil' : 'Masuk' ?></span>
                    </button>
                </form>

                <p class="gm-auth-footer">
                    Belum punya akun?
                    <a href="<?= base_url('auth/register') ?>" class="gm-auth-link">Buat Akun</a>
                </p>
            </div>
        </section>
    </main>

    <script src="<?= base_url('assets/js/mascot.js') ?>"></script>
    <script src="<?= base_url('assets/js/auth_morph.js') ?>?v=1.1"></script>
    <script>
        document.addEventListener('click', (e) => {
            const btn = e.target.closest('.gm-toggle-pass');
            if (!btn) return;
            const input = document.getElementById(btn.dataset.target);
            if (!input) return;
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.setAttribute('aria-pressed', show ? 'true' : 'false');
        });
    </script>
</body>
</html>