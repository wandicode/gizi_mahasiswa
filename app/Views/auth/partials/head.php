<?php
$cssFiles = $authCssFiles ?? [
    'assets/css/mascot.css',
    'assets/css/glass_bg_waves.css',
    'assets/css/auth/auth_blob.css',
    'assets/css/auth/auth_morph_btn.css',
    'assets/css/auth/auth_mascot.css',
    'assets/css/auth/auth_bg_overlay.css',
    'assets/css/auth/auth_glass_surface.css',
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= csrf_hash() ?>">
    <title><?= esc($title ?? 'GiziMahasiswa') ?></title>
    <script>try{if(localStorage.getItem('gm_theme_mode')==='dark')document.documentElement.classList.add('gm-dark-mode')}catch(e){}</script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <?php foreach ($cssFiles as $css): ?>
        <link rel="stylesheet" href="<?= base_url($css) ?>?v=<?= @filemtime(FCPATH . $css) ?>">
    <?php endforeach; ?>
</head>