<?php
/** @var array $logs */
/** @var array|null $user */
/** @var float $tdeeVal */
/** @var float $masukVal */
/** @var float $sisaVal */
/** @var float $karboVal */
/** @var float $proteinVal */
/** @var float $lemakVal */
/** @var bool $adaDataRiwayat */

$rowThemes = [
    'gm-row-ungu',
    'gm-row-lavender',
    'gm-row-biru',
    'gm-row-langit',
    'gm-row-cyan',
];
?>

<link rel="stylesheet" href="<?= base_url('assets/css/riwayat_tabel.css') ?>?v=1.2">

<div class="card gm-card-pad-lg">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold mb-0">Riwayat Konsumsi Hari Ini</h5>

        <?= view('dashboard/partials/saran_gizi', [
            'user'           => $user,
            'tdee'           => $tdeeVal,
            'kaloriMasuk'    => $masukVal,
            'sisaKalori'     => $sisaVal,
            'karboVal'       => $karboVal,
            'proteinVal'     => $proteinVal,
            'lemakVal'       => $lemakVal,
            'adaDataRiwayat' => $adaDataRiwayat,
        ]) ?>
    </div>

    <div class="gm-modern-table-wrap">
        <table class="gm-modern-table">
            <thead>
                <tr>
                    <th>Makanan</th>
                    <th>Porsi</th>
                    <th>Kalori</th>
                    <th>Karbo</th>
                    <th>Protein</th>
                    <th>Lemak</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($logs)): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-5" style="background-color: #f8f9fb; border-radius: 12px; color: #6c757d; text-align: center;">
                            Belum ada makanan yang dicatat hari ini. Klik <strong>+ Input Makanan</strong> untuk mulai mencatat.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($logs as $index => $row): ?>
                        <?php $themeClass = $rowThemes[$index % count($rowThemes)]; ?>
                        <tr class="<?= esc($themeClass) ?>">
                            <td><?= esc($row['nama_makanan']) ?></td>
                            <td><?= esc($row['jumlah_porsi']) ?> &times; <?= esc($row['porsi_label']) ?></td>
                            <td>
                                <span class="gm-table-highlight">
                                    <?= number_format((float) $row['total_kalori'], 0, ',', '.') ?> Kkal
                                </span>
                            </td>
                            <td><?= number_format((float) $row['total_karbo'], 1) ?> g</td>
                            <td><?= number_format((float) $row['total_protein'], 1) ?> g</td>
                            <td><?= number_format((float) $row['total_lemak'], 1) ?> g</td>
                            <td>
                                <button type="button"
                                        class="btn btn-sm btn-outline-danger gm-confirm-trigger"
                                        data-confirm-url="<?= base_url('makanan/hapus/' . $row['id']) ?>"
                                        data-confirm-title="Konfirmasi Hapus"
                                        data-confirm-message="Hapus &quot;<?= esc($row['nama_makanan']) ?>&quot; dari riwayat konsumsi hari ini?"
                                        data-confirm-btn-text="Ya, Hapus"
                                        data-confirm-btn-class="btn-danger">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>