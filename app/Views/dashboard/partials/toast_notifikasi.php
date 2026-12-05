<?php
/** @var string|null $pesan */
$flashPesan   = $pesan ?? session()->getFlashdata('pesan');
$flashSuccess = session()->getFlashdata('success');
$flashError   = session()->getFlashdata('error');

$notifications = [];

if (!empty($flashError)) {
    $notifications[] = [
        'text'     => (string) $flashError,
        'modifier' => 'gm-auto-toast--danger',
        'icon'     => '!',
    ];
}

if (!empty($flashSuccess)) {
    $notifications[] = [
        'text'     => (string) $flashSuccess,
        'modifier' => '',
        'icon'     => '✓',
    ];
}

if (!empty($flashPesan)) {
    $pesanStr  = (string) $flashPesan;
    $isDanger  = stripos($pesanStr, 'gagal') !== false || stripos($pesanStr, 'error') !== false;
    $isWarning = !$isDanger && (
        stripos($pesanStr, 'isi jumlah porsi') !== false ||
        stripos($pesanStr, 'belum') !== false ||
        stripos($pesanStr, 'peringatan') !== false
    );

    if ($isDanger) {
        $modifier = 'gm-auto-toast--danger';
        $icon     = '!';
    } elseif ($isWarning) {
        $modifier = 'gm-auto-toast--warning';
        $icon     = '!';
    } else {
        $modifier = '';
        $icon     = '✓';
    }

    $notifications[] = [
        'text'     => $pesanStr,
        'modifier' => $modifier,
        'icon'     => $icon,
    ];
}
?>

<?php if (!empty($notifications)): ?>
    <div class="gm-toast-container" aria-live="polite" aria-atomic="true">
        <?php foreach ($notifications as $notif): ?>
            <div class="gm-auto-toast <?= esc($notif['modifier']) ?>" data-auto-dismiss="1500" role="status">
                <span class="gm-auto-toast-icon"><?= esc($notif['icon']) ?></span>
                <span><?= esc($notif['text']) ?></span>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>