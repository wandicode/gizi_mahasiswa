<?= $this->include('layout/header') ?>

<link rel="stylesheet" href="<?= base_url('assets/css/riwayat_tabel.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/riwayat_bulan_tgl.css') ?>?v=1.1">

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

$hariHeader = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
?>

<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h4 class="fw-bold mb-0">Riwayat Harian</h4>
            <small class="text-muted">Pilih bulan, lalu klik tanggal berwarna hijau untuk melihat catatan konsumsi hari itu</small>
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
            <div class="gm-bulan-list">
                <?php foreach ($bulanList as $kunciBulan => $bulan): ?>
                    <?php
                    $idBulan     = 'bulan-' . $kunciBulan;
                    $tahun       = (int) ($bulan['tahun'] ?? substr((string) $kunciBulan, 0, 4));
                    $bulanAngka  = (int) ($bulan['bulan'] ?? substr((string) $kunciBulan, 5, 2));
                    $jumlahHari  = (int) ($bulan['jumlah_hari'] ?? 30);
                    $offsetSenin = (int) ($bulan['offset_senin'] ?? 0);
                    $hariData    = $bulan['hari'] ?? [];
                    $totalSel    = $offsetSenin + $jumlahHari;
                    $sisaAkhir   = $totalSel % 7 === 0 ? 0 : 7 - ($totalSel % 7);
                    ?>
                    <div class="gm-bulan">
                        <button type="button"
                                class="gm-bulan-btn"
                                aria-expanded="false"
                                aria-controls="<?= esc($idBulan) ?>">
                            <span><?= esc($bulan['label']) ?></span>
                            <span class="gm-chev" aria-hidden="true">&#9662;</span>
                        </button>

                        <div class="gm-bulan-panel" id="<?= esc($idBulan) ?>" hidden>
                            <div class="gm-kalender" role="grid" aria-label="Kalender <?= esc($bulan['label']) ?>">
                                <?php foreach ($hariHeader as $namaHari): ?>
                                    <div class="gm-kalender-dow" role="columnheader"><?= esc($namaHari) ?></div>
                                <?php endforeach; ?>

                                <?php for ($i = 0; $i < $offsetSenin; $i++): ?>
                                    <div class="gm-tgl-spacer" aria-hidden="true"></div>
                                <?php endfor; ?>

                                <?php for ($tglAngka = 1; $tglAngka <= $jumlahHari; $tglAngka++): ?>
                                    <?php
                                    $tglIso    = sprintf('%04d-%02d-%02d', $tahun, $bulanAngka, $tglAngka);
                                    $adaData   = isset($hariData[$tglIso]);
                                    $panelId   = 'hari-' . $tglIso;
                                    $titleTeks = $adaData
                                        ? ($hariData[$tglIso]['label'] . ' (Ada catatan)')
                                        : ($tglIso . ' (Kosong)');
                                    ?>
                                    <?php if ($adaData): ?>
                                        <button type="button"
                                                class="gm-tgl-btn is-has-data"
                                                data-tanggal="<?= esc($tglIso) ?>"
                                                title="<?= esc($titleTeks) ?>"
                                                aria-expanded="false"
                                                aria-controls="<?= esc($panelId) ?>">
                                            <?= $tglAngka ?>
                                        </button>
                                    <?php else: ?>
                                        <button type="button"
                                                class="gm-tgl-btn is-empty"
                                                data-tanggal="<?= esc($tglIso) ?>"
                                                title="<?= esc($titleTeks) ?>"
                                                aria-disabled="true"
                                                disabled>
                                            <?= $tglAngka ?>
                                        </button>
                                    <?php endif; ?>
                                <?php endfor; ?>

                                <?php for ($i = 0; $i < $sisaAkhir; $i++): ?>
                                    <div class="gm-tgl-spacer" aria-hidden="true"></div>
                                <?php endfor; ?>
                            </div>

                            <?php foreach ($hariData as $tgl => $hari): ?>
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
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="<?= base_url('assets/js/riwayat_harian.js') ?>?v=1.1"></script>

<?= $this->include('layout/footer') ?>