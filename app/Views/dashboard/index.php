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
/** @var bool $adaDataRiwayat */
/** @var string $statusBadge */
/** @var string $statusClass */
/** @var string $refleksiHarian */
/** @var array $saranKonsumsi */
/** @var array $saranGayaHidup */
/** @var array $targetHarian */
/** @var string $jamLabel */
/** @var string|null $pesan */

$tdeeVal    = (float) ($tdee ?? 0);
$masukVal   = (float) ($kaloriMasuk ?? 0);
$sisaVal    = (float) ($sisaKalori ?? 0);
$persenVal  = min(100, max(0, (float) ($persen ?? 0)));
$bmrVal     = (float) ($user['bmr'] ?? 0);

$karboVal   = (float) ($rekap['karbo'] ?? 0);
$proteinVal = (float) ($rekap['protein'] ?? 0);
$lemakVal   = (float) ($rekap['lemak'] ?? 0);
$totalMakro = $karboVal + $proteinVal + $lemakVal;
$sisaGrafik = max(0.0, $tdeeVal - $masukVal);

$adaRiwayat = (bool) ($adaDataRiwayat ?? (!empty($logs) && $masukVal > 0));
$sapaanHalo = 'Halo, ' . ($user['nama'] ?? session()->get('nama') ?? 'Mahasiswa');
?>

<?= view('dashboard/partials/toast_notifikasi', ['pesan' => $pesan ?? null]) ?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h4 class="fw-bold mb-0">
            <span id="gmHaloTyping"
                  class="gm-typing-greeting"
                  data-typing-text="<?= esc($sapaanHalo, 'attr') ?>"><?= esc($sapaanHalo) ?></span>
        </h4>
        <small class="text-muted gm-halo-meta">
            <span class="gm-meta-item">NIM: <strong><?= esc($user['nim'] ?? session()->get('nim') ?? '-') ?></strong></span>
            <span class="gm-meta-sep" aria-hidden="true">&bull;</span>
            <span class="gm-meta-item">Rekap harian</span>
            <span class="gm-meta-sep" aria-hidden="true">&bull;</span>
            <span class="gm-meta-item gm-meta-date"><?= esc($tanggal) ?></span>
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
        'adaDataRiwayat' => $adaRiwayat,
    ]) ?>
</div>

<?= view('dashboard/partials/modal_saran_gizi', [
    'adaDataRiwayat' => $adaRiwayat,
    'statusClass'    => $statusClass ?? 'bg-secondary-subtle text-secondary',
    'statusBadge'    => $statusBadge ?? '',
    'bmrVal'         => $bmrVal,
    'tdeeVal'        => $tdeeVal,
    'masukVal'       => $masukVal,
    'sisaVal'        => $sisaVal,
    'karboVal'       => $karboVal,
    'proteinVal'     => $proteinVal,
    'lemakVal'       => $lemakVal,
    'refleksiHarian' => $refleksiHarian ?? '',
    'saranKonsumsi'  => $saranKonsumsi ?? [],
    'saranGayaHidup' => $saranGayaHidup ?? [],
    'targetHarian'   => $targetHarian ?? [],
    'jamLabel'       => $jamLabel ?? '',
]) ?>

<?= $this->include('layout/footer') ?>