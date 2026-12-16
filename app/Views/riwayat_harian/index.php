<?= $this->include('layout/header') ?>

<link rel="stylesheet" href="<?= base_url('assets/css/riwayat_tabel.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/riwayat_bulan_tgl.css') ?>?v=1.0">

<?php
/** @var array $bulanList */
/** @var string|null $pesan */

$bulanList = $bulanList ?? [];

$normalisasiLabel = static function (string $label): string {
    $bersih = trim($label);
    if (mb_strtolower($bersih) === 'bahan makanan pokok') {
        return 'Makanan Pokok';
    }

    return $bersih;
};

$kelompokLabel = [];
foreach (\App\Models\MakananModel::KELOMPOK as $kunci => $label) {
    $kelompokLabel[$kunci] = $normalisasiLabel((string) $label);
}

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
            <small class="text-muted">Pilih bulan, lalu pilih tanggal untuk melihat catatan konsumsi hari itu</small>
        </div>

        <a href="<?= base_url('/') ?>" class="btn btn-outline-secondary rounded-pill px-4">
            &larr; Kembali ke Dashboard
        </a>
    </div>

    <?= view('dashboard/partials/toast_notifikasi', ['pesan' => $pesan ?? null]) ?>

    <div class="card gm-card-pad-lg border-0 shadow-sm rounded-4">
        <?php if (empty($bulanList)): ?>
            <div class="text-center text-muted py-4">
                Belum ada data riwayat harian yang tersimpan.
            </div>
        <?php else: ?>
            <?php foreach ($bulanList as $kunciBulan => $bulan): ?>
                <?php $idBulan = 'bulan-' . $kunciBulan; ?>
                <div class="gm-bulan">
                    <button type="button"
                            class="gm-bulan-btn"
                            aria-expanded="false"
                            aria-controls="<?= esc($idBulan) ?>">
                        <span><?= esc($bulan['label']) ?></span>
                        <span class="gm-chev" aria-hidden="true">&#9662;</span>
                    </button>

                    <div class="gm-bulan-panel" id="<?= esc($idBulan) ?>" hidden>
                        <div class="gm-kalender">
                            <?php foreach ($bulan['hari'] as $tgl => $hari): ?>
                                <button type="button"
                                        class="gm-tgl-btn"
                                        title="<?= esc($hari['label']) ?>"
                                        aria-expanded="false"
                                        aria-controls="hari-<?= esc($tgl) ?>">
                                    <?= (int) $hari['hari'] ?>
                                </button>
                            <?php endforeach; ?>
                        </div>

                        <?php foreach ($bulan['hari'] as $tgl => $hari): ?>
                            <?= view('riwayat_harian/partials/panel_hari', [
                                'tgl'              => $tgl,
                                'hari'             => $hari,
                                'kelompokLabel'    => $kelompokLabel,
                                'normalisasiLabel' => $normalisasiLabel,
                                'rowThemes'        => $rowThemes,
                            ]) ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<script src="<?= base_url('assets/js/riwayat_harian.js') ?>?v=1.0"></script>

<?= $this->include('layout/footer') ?>