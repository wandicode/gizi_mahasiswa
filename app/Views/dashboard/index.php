<?= $this->include('layout/header') ?>

<?php
/** @var array|null $user */
/** @var array|null $rekap */
/** @var array $logs */
/** @var float $tdee */
/** @var float $kaloriMasuk */
/** @var float $sisaKalori */
/** @var float|int $persen */
/** @var string $tanggal */
/** @var string|null $pesan */

$tdeeVal    = (float) ($tdee ?? 0);
$masukVal   = (float) ($kaloriMasuk ?? 0);
$sisaVal    = (float) ($sisaKalori ?? 0);
$persenVal  = min(100, max(0, (float) ($persen ?? 0)));

$karboVal   = (float) ($rekap['karbo'] ?? 0);
$proteinVal = (float) ($rekap['protein'] ?? 0);
$lemakVal   = (float) ($rekap['lemak'] ?? 0);
$totalMakro = $karboVal + $proteinVal + $lemakVal;
$sisaGrafik = max(0.0, $tdeeVal - $masukVal);

$bmrVal         = (float) ($user['bmr'] ?? 0);
$beratVal       = (float) ($user['berat_kg'] ?? 0);
$adaDataRiwayat = !empty($logs) && $masukVal > 0;

$batasRendahTdee = $tdeeVal * 0.80;
$batasAtasTdee   = $tdeeVal * 1.05;

$targetProteinHarian = ($beratVal > 0)
    ? round($beratVal * 1.2, 0)
    : (($bmrVal > 0) ? round(($bmrVal * 0.15) / 4, 0) : 60);

$saranKonsumsi  = [];
$saranGayaHidup = [];
$refleksiHarian = '';
$statusBadge    = '';
$statusClass    = 'bg-secondary-subtle text-secondary';

if ($adaDataRiwayat) {
    if ($bmrVal > 0 && $masukVal < $bmrVal) {
        $statusBadge     = 'Di Bawah BMR (' . number_format($bmrVal, 0, ',', '.') . ' Kkal)';
        $statusClass     = 'bg-warning-subtle text-warning-emphasis';
        $refleksiHarian  = 'Kalori masuk (' . number_format($masukVal, 0, ',', '.') . ' Kkal) masih di bawah BMR Anda (' . number_format($bmrVal, 0, ',', '.') . ' Kkal) dan target TDEE (' . number_format($tdeeVal, 0, ',', '.') . ' Kkal). Asupan di bawah BMR berisiko membuat tubuh cepat lelah dan kurang fokus.';
        $saranKonsumsi[] = 'Kalori masuk masih di bawah BMR (' . number_format($masukVal, 0, ',', '.') . ' vs ' . number_format($bmrVal, 0, ',', '.') . ' Kkal): tambahkan porsi makan bergizi seimbang agar kebutuhan energi dasar tubuh tercukupi.';
    } elseif ($tdeeVal > 0 && $masukVal < $batasRendahTdee) {
        $statusBadge     = 'Menuju Target (BMR ' . number_format($bmrVal, 0, ',', '.') . ' Kkal)';
        $statusClass     = 'bg-info-subtle text-info-emphasis';
        $refleksiHarian  = 'Asupan kalori saat ini (' . number_format($masukVal, 0, ',', '.') . ' Kkal) sudah melewati BMR (' . number_format($bmrVal, 0, ',', '.') . ' Kkal), namun masih di bawah 80% target TDEE (' . number_format($batasRendahTdee, 0, ',', '.') . ' Kkal).';
        $saranKonsumsi[] = 'Kalori berada di tahap awal menuju TDEE: lengkapi waktu makan berikutnya dengan porsi yang cukup sesuai jadwal aktivitas Anda.';
    } elseif ($tdeeVal > 0 && $masukVal <= $batasAtasTdee) {
        $statusBadge     = 'Sesuai Target (BMR ' . number_format($bmrVal, 0, ',', '.') . ' Kkal)';
        $statusClass     = 'bg-success-subtle text-success';
        $refleksiHarian  = 'Kalori masuk (' . number_format($masukVal, 0, ',', '.') . ' Kkal) berada di rentang ideal terhadap target TDEE (' . number_format($tdeeVal, 0, ',', '.') . ' Kkal) dengan acuan BMR ' . number_format($bmrVal, 0, ',', '.') . ' Kkal. Pertahankan konsistensi ini.';
        $saranKonsumsi[] = 'Kalori harian berada di zona target (80%–105% TDEE): jaga pola makan teratur agar kestabilan energi tetap terjaga.';
    } else {
        $statusBadge     = 'Surplus Kalori (BMR ' . number_format($bmrVal, 0, ',', '.') . ' Kkal)';
        $statusClass     = 'bg-danger-subtle text-danger';
        $refleksiHarian  = 'Kalori masuk (' . number_format($masukVal, 0, ',', '.') . ' Kkal) sudah melewati batas atas target TDEE (' . number_format($batasAtasTdee, 0, ',', '.') . ' Kkal) pada BMR ' . number_format($bmrVal, 0, ',', '.') . ' Kkal. Tinjau kembali porsi makan atau camilan hari ini.';
        $saranKonsumsi[] = 'Kalori melebihi batas target TDEE: batasi tambahan porsi berkalori tinggi dan camilan manis/berminyak pada sisa hari ini.';
    }

    if ($karboVal < 100) {
        $saranKonsumsi[] = 'Karbohidrat masih rendah (' . number_format($karboVal, 1) . ' g, di bawah 100 g): cukupkan karbohidrat seperti nasi, kentang, atau roti sebagai sumber energi utama.';
    } elseif ($karboVal > 250) {
        $saranKonsumsi[] = 'Karbohidrat cukup tinggi (' . number_format($karboVal, 1) . ' g, di atas 250 g): imbangi dengan sayur/serat dan lauk berprotein agar energi lebih stabil.';
    } else {
        $saranKonsumsi[] = 'Karbohidrat berada di kisaran moderat (' . number_format($karboVal, 1) . ' g, antara 100–250 g): pertahankan porsi terukur sesuai aktivitas.';
    }

    if ($proteinVal < 40) {
        $saranKonsumsi[] = 'Protein masih rendah (' . number_format($proteinVal, 1) . ' g, di bawah 40 g): tambahkan sumber protein seperti telur, tempe/tahu, ikan, atau ayam.';
    } elseif ($proteinVal < $targetProteinHarian) {
        $saranKonsumsi[] = 'Protein ' . number_format($proteinVal, 1) . ' g masih di bawah acuan harian (' . number_format($targetProteinHarian, 0) . ' g): tambah satu porsi lauk berprotein.';
    } elseif ($proteinVal > 75) {
        $saranKonsumsi[] = 'Protein sudah cukup tinggi (' . number_format($proteinVal, 1) . ' g, di atas 75 g): pastikan diiringi minum air putih yang cukup.';
    }

    if ($lemakVal < 25) {
        $saranKonsumsi[] = 'Lemak masih rendah (' . number_format($lemakVal, 1) . ' g, di bawah 25 g): pastikan tetap ada sumber lemak sehat dalam porsi wajar.';
    } elseif ($lemakVal > 65) {
        $saranKonsumsi[] = 'Lemak sudah melewati batas tinggi (' . number_format($lemakVal, 1) . ' g, di atas 65 g): kurangi gorengan atau santan kental dan pilih cara masak rebus, kukus, atau panggang.';
    }

    if ($bmrVal >= 1700) {
        $saranGayaHidup[] = 'BMR Anda relatif tinggi (' . number_format($bmrVal, 0, ',', '.') . ' Kkal): jaga tidur cukup (7–8 jam) dan hidrasi teratur agar metabolisme dan fokus harian terjaga.';
    } else {
        $saranGayaHidup[] = 'Jaga jam tidur yang konsisten serta minum air putih secara berkala sepanjang hari untuk membantu menjaga kestabilan metabolisme.';
    }

    if ($masukVal > $batasAtasTdee || $lemakVal > 65 || $karboVal > 250) {
        $saranGayaHidup[] = 'Tambahkan gerak ringan seperti jalan santai 15–20 menit atau peregangan ringan, serta kurangi duduk terlalu lama.';
    } else {
        $saranGayaHidup[] = 'Selipkan peregangan ringan di sela aktivitas duduk dan hindari melewatkan waktu makan utama.';
    }
}
?>

<?php if (!empty($pesan)): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= esc($pesan) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
<?php endif; ?>

<!-- NOTIFIKASI -->
<?= view('dashboard/partials/toast_notifikasi', ['pesan' => $pesan ?? null]) ?>
<!-- !!!!!!!!!!!!!!!!!NOTIFIIKASI END -->

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h4 class="fw-bold mb-0">Halo, <?= esc($user['nama'] ?? session()->get('nama') ?? 'Mahasiswa') ?></h4>
        <small class="text-muted">
            NIM: <strong><?= esc($user['nim'] ?? session()->get('nim') ?? '-') ?></strong> &bull;
            Rekap konsumsi harian &bull; <?= esc($tanggal) ?>
        </small>
    </div>

    <div class="d-flex align-items-center gap-2">
        <?= $this->include('dashboard/partials/kamus_istilah') ?>

        <a href="<?= base_url('makanan') ?>" class="btn btn-success px-4 rounded-pill">
            + Input Makanan
        </a>
    </div>
</div>

<div class="gm-section-gap">
    <?= view('dashboard/partials/ringkasan_kalori', [
        'tdeeVal'   => $tdeeVal,
        'bmrVal'    => $bmrVal,
        'masukVal'  => $masukVal,
        'sisaVal'   => $sisaVal,
        'persenVal' => $persenVal,
    ]) ?>

    <?= view('dashboard/partials/diagram_gizi', [
        'karboVal'   => $karboVal,
        'proteinVal' => $proteinVal,
        'lemakVal'   => $lemakVal,
        'totalMakro' => $totalMakro,
        'masukVal'   => $masukVal,
        'tdeeVal'    => $tdeeVal,
        'sisaGrafik' => $sisaGrafik,
    ]) ?>

    <?= view('dashboard/partials/riwayat_konsumsi', [
        'logs'           => $logs ?? [],
        'user'           => $user,
        'tdeeVal'        => $tdeeVal,
        'masukVal'       => $masukVal,
        'sisaVal'        => $sisaVal,
        'karboVal'       => $karboVal,
        'proteinVal'     => $proteinVal,
        'lemakVal'       => $lemakVal,
        'adaDataRiwayat' => $adaDataRiwayat,
    ]) ?>
</div>

<?php if ($adaDataRiwayat): ?>
<div class="modal fade" id="modalSaranGizi" tabindex="-1" aria-labelledby="modalSaranGiziLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-header border-0 pb-0">
                <div>
                    <span class="badge <?= esc($statusClass) ?> rounded-pill mb-1"><?= esc($statusBadge) ?></span>
                    <h5 class="modal-title fw-bold" id="modalSaranGiziLabel">Panduan &amp; Refleksi Harian</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <div class="modal-body pt-3">
                <div class="row g-2 mb-3 text-center small">
                    <div class="col-6 col-md-2">
                        <div class="p-2 rounded-3 bg-light">
                            <div class="text-muted">BMR</div>
                            <div class="fw-bold text-info"><?= number_format($bmrVal, 0, ',', '.') ?></div>
                        </div>
                    </div>
                    <div class="col-6 col-md-2">
                        <div class="p-2 rounded-3 bg-light">
                            <div class="text-muted">TDEE</div>
                            <div class="fw-bold text-primary"><?= number_format($tdeeVal, 0, ',', '.') ?></div>
                        </div>
                    </div>
                    <div class="col-6 col-md-2">
                        <div class="p-2 rounded-3 bg-light">
                            <div class="text-muted">Masuk</div>
                            <div class="fw-bold text-success"><?= number_format($masukVal, 0, ',', '.') ?></div>
                        </div>
                    </div>
                    <div class="col-6 col-md-2">
                        <div class="p-2 rounded-3 bg-light">
                            <div class="text-muted">Sisa</div>
                            <div class="fw-bold <?= $sisaVal < 0 ? 'text-danger' : 'text-dark' ?>">
                                <?= number_format($sisaVal, 0, ',', '.') ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="p-2 rounded-3 bg-light">
                            <div class="text-muted">K / P / L</div>
                            <div class="fw-bold text-dark">
                                <?= number_format($karboVal, 0) ?>g /
                                <?= number_format($proteinVal, 0) ?>g /
                                <?= number_format($lemakVal, 0) ?>g
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <h6 class="fw-bold text-dark mb-1">Refleksi Singkat</h6>
                    <p class="text-secondary small mb-0"><?= esc($refleksiHarian) ?></p>
                </div>

                <div class="mb-3">
                    <h6 class="fw-bold text-success mb-2">Saran Konsumsi</h6>
                    <ul class="small text-secondary mb-0 ps-3">
                        <?php foreach ($saranKonsumsi as $itemSaran): ?>
                            <li class="mb-1"><?= esc($itemSaran) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <div>
                    <h6 class="fw-bold text-primary mb-2">Saran Gaya Hidup</h6>
                    <ul class="small text-secondary mb-0 ps-3">
                        <?php foreach ($saranGayaHidup as $itemGaya): ?>
                            <li class="mb-1"><?= esc($itemGaya) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>

            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-success rounded-pill px-4" data-bs-dismiss="modal">Mengerti</button>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<?= $this->include('layout/footer') ?>