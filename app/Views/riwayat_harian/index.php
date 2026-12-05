<?= $this->include('layout/header') ?>

<link rel="stylesheet" href="<?= base_url('assets/css/riwayat_tabel.css') ?>">

<?php
$rowThemes = [
    'gm-row-ungu',
    'gm-row-lavender',
    'gm-row-biru',
    'gm-row-langit',
    'gm-row-cyan',
];
?>

<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h4 class="fw-bold mb-0">Riwayat Harian</h4>
            <small class="text-muted">Rekap catatan konsumsi setiap hari yang tersimpan</small>
        </div>

        <a href="<?= base_url('/') ?>" class="btn btn-outline-secondary rounded-pill px-4">
            &larr; Kembali ke Dashboard
        </a>
    </div>

    <?= view('dashboard/partials/toast_notifikasi', ['pesan' => $pesan ?? null]) ?>

    <div class="card gm-card-pad-lg border-0 shadow-sm rounded-4">
        <div class="gm-modern-table-wrap">
            <table class="gm-modern-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Total Kalori</th>
                        <th>Karbohidrat</th>
                        <th>Protein</th>
                        <th>Lemak</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($riwayatHarian)): ?>
                        <tr>
                            <td colspan="6" style="background-color: #f8f9fb; border-radius: 12px; color: #6c757d; text-align: center; padding: 2.25rem 1rem;">
                                Belum ada data riwayat harian yang tersimpan.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($riwayatHarian as $index => $item): ?>
                            <?php
                            $themeClass  = $rowThemes[$index % count($rowThemes)];
                            $tglItem     = $item['tanggal'] ?? '-';
                            $kaloriItem  = (float) ($item['total_kalori'] ?? 0);
                            $karboItem   = (float) ($item['total_karbo'] ?? 0);
                            $proteinItem = (float) ($item['total_protein'] ?? 0);
                            $lemakItem   = (float) ($item['total_lemak'] ?? 0);
                            $hapusUrl    = base_url('riwayat-harian/hapus/' . urlencode($tglItem));
                            ?>
                            <tr class="<?= esc($themeClass) ?>">
                                <td><?= esc($tglItem) ?></td>
                                <td>
                                    <span class="gm-table-highlight">
                                        <?= number_format($kaloriItem, 0, ',', '.') ?> Kkal
                                    </span>
                                </td>
                                <td><?= number_format($karboItem, 1) ?> g</td>
                                <td><?= number_format($proteinItem, 1) ?> g</td>
                                <td><?= number_format($lemakItem, 1) ?> g</td>
                                <td>
                                    <a href="<?= esc($hapusUrl) ?>"
                                       class="btn btn-sm btn-outline-danger rounded-pill px-3 gm-confirm-trigger"
                                       data-confirm-url="<?= esc($hapusUrl) ?>"
                                       data-confirm-title="Konfirmasi Hapus Riwayat"
                                       data-confirm-message="Hapus seluruh catatan pada tanggal <?= esc($tglItem) ?>?"
                                       data-confirm-btn-text="Ya, Hapus"
                                       data-confirm-btn-class="btn-danger">
                                        Hapus
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->include('layout/footer') ?>