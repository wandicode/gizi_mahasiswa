<?php
/** @var string $tgl */
/** @var array $hari */
/** @var array $kelompokLabel */
/** @var callable $normalisasiLabel */
/** @var array $rowThemes */

$hapusUrl = base_url('riwayat-harian/hapus/' . urlencode((string) $tgl));
?>

<div class="gm-hari-panel" id="hari-<?= esc($tgl) ?>" data-tanggal="<?= esc($tgl) ?>" hidden>
    <h6 class="gm-hari-judul"><?= esc($hari['label'] ?? '') ?></h6>

    <div class="gm-modern-table-wrap">
        <table class="gm-modern-table gm-table-hari">
            <thead>
                <tr>
                    <th>Makanan</th>
                    <th>Kategori</th>
                    <th>Porsi</th>
                    <th>Kalori</th>
                    <th>Karbo</th>
                    <th>Protein</th>
                    <th>Lemak</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach (($hari['logs'] ?? []) as $i => $log): ?>
                    <?php
                    $themeClass = $rowThemes[$i % count($rowThemes)];
                    $porsiTeks  = rtrim(rtrim(number_format((float) ($log['jumlah_porsi'] ?? 0), 2, '.', ''), '0'), '.');
                    $kunciKat   = (string) ($log['kelompok'] ?? 'lauk');
                    $namaKat    = $kelompokLabel[$kunciKat]
                        ?? ($normalisasiLabel($kunciKat) !== '' ? $normalisasiLabel($kunciKat) : ($kelompokLabel['lauk'] ?? 'Lauk'));
                    ?>
                    <tr class="<?= esc($themeClass) ?>">
                        <td><?= esc($log['nama_makanan'] ?? '') ?></td>
                        <td><?= esc($namaKat) ?></td>
                        <td><?= esc($porsiTeks) ?> &times; <?= esc($log['porsi_label'] ?? '') ?></td>
                        <td>
                            <span class="gm-table-highlight">
                                <?= number_format((float) ($log['total_kalori'] ?? 0), 0, ',', '.') ?> Kkal
                            </span>
                        </td>
                        <td><?= number_format((float) ($log['total_karbo'] ?? 0), 1) ?> g</td>
                        <td><?= number_format((float) ($log['total_protein'] ?? 0), 1) ?> g</td>
                        <td><?= number_format((float) ($log['total_lemak'] ?? 0), 1) ?> g</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="gm-hari-total">
        <span>Total: <?= number_format((float) ($hari['kal'] ?? 0), 0, ',', '.') ?> Kkal</span>
        <span>Karbo: <?= number_format((float) ($hari['karbo'] ?? 0), 1) ?> g</span>
        <span>Protein: <?= number_format((float) ($hari['protein'] ?? 0), 1) ?> g</span>
        <span>Lemak: <?= number_format((float) ($hari['lemak'] ?? 0), 1) ?> g</span>

        <a href="<?= esc($hapusUrl) ?>"
           class="btn btn-sm btn-outline-danger rounded-pill px-3 ms-auto gm-confirm-trigger"
           data-confirm-url="<?= esc($hapusUrl) ?>"
           data-confirm-title="Konfirmasi Hapus Riwayat"
           data-confirm-message="Hapus seluruh catatan pada tanggal <?= esc($tgl) ?>?"
           data-confirm-btn-text="Ya, Hapus"
           data-confirm-btn-class="btn-danger">
            Hapus Tanggal Ini
        </a>
    </div>
</div>