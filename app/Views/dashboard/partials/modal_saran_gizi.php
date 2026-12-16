<?php
/** @var bool $adaDataRiwayat */
/** @var string $statusClass */
/** @var string $statusBadge */
/** @var float $bmrVal */
/** @var float $tdeeVal */
/** @var float $masukVal */
/** @var float $sisaVal */
/** @var float $karboVal */
/** @var float $proteinVal */
/** @var float $lemakVal */
/** @var string $refleksiHarian */
/** @var array $saranKonsumsi */
/** @var array $saranGayaHidup */
/** @var array $targetHarian */
/** @var string $jamLabel */

if (!($adaDataRiwayat ?? false)) {
    return;
}
?>

<div class="modal fade" id="modalSaranGizi" tabindex="-1" aria-labelledby="modalSaranGiziLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-header border-0 pb-0">
                <div>
                    <span class="badge <?= esc($statusClass ?? 'bg-secondary-subtle text-secondary') ?> rounded-pill mb-1">
                        <?= esc($statusBadge ?? '') ?>
                    </span>
                    <h5 class="modal-title fw-bold" id="modalSaranGiziLabel">Panduan &amp; Refleksi Harian</h5>
                    <?php if (!empty($jamLabel)): ?>
                        <div class="text-muted small">Dihitung pada pukul <?= esc($jamLabel) ?></div>
                    <?php endif; ?>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <div class="modal-body pt-3">
                <div class="row g-2 mb-3 text-center small">
                    <div class="col-6 col-md-2">
                        <div class="p-2 rounded-3 bg-light">
                            <div class="text-muted">BMR</div>
                            <div class="fw-bold text-info"><?= number_format((float) ($bmrVal ?? 0), 0, ',', '.') ?></div>
                        </div>
                    </div>
                    <div class="col-6 col-md-2">
                        <div class="p-2 rounded-3 bg-light">
                            <div class="text-muted">TDEE</div>
                            <div class="fw-bold text-primary"><?= number_format((float) ($tdeeVal ?? 0), 0, ',', '.') ?></div>
                        </div>
                    </div>
                    <div class="col-6 col-md-2">
                        <div class="p-2 rounded-3 bg-light">
                            <div class="text-muted">Masuk</div>
                            <div class="fw-bold text-success"><?= number_format((float) ($masukVal ?? 0), 0, ',', '.') ?></div>
                        </div>
                    </div>
                    <div class="col-6 col-md-2">
                        <div class="p-2 rounded-3 bg-light">
                            <div class="text-muted">Sisa</div>
                            <div class="fw-bold <?= ((float) ($sisaVal ?? 0)) < 0 ? 'text-danger' : 'text-dark' ?>">
                                <?= number_format((float) ($sisaVal ?? 0), 0, ',', '.') ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="p-2 rounded-3 bg-light">
                            <div class="text-muted">K / P / L</div>
                            <div class="fw-bold text-dark">
                                <?= number_format((float) ($karboVal ?? 0), 0) ?>g /
                                <?= number_format((float) ($proteinVal ?? 0), 0) ?>g /
                                <?= number_format((float) ($lemakVal ?? 0), 0) ?>g
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <h6 class="fw-bold mb-1">Refleksi Singkat</h6>
                    <p class="text-secondary small mb-0"><?= esc($refleksiHarian ?? '') ?></p>
                </div>

                <?php if (!empty($targetHarian)): ?>
                    <div class="mb-3">
                        <h6 class="fw-bold mb-2">Target Hari Ini</h6>
                        <div class="table-responsive">
                            <table class="table table-sm align-middle small mb-1">
                                <thead class="text-muted">
                                    <tr>
                                        <th>Zat</th>
                                        <th class="text-end">Hasil</th>
                                        <th class="text-end">Acuan</th>
                                        <th class="text-end">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($targetHarian as $baris): ?>
                                        <tr>
                                            <td class="fw-semibold"><?= esc($baris['nama']) ?></td>
                                            <td class="text-end"><?= esc($baris['nilai']) ?></td>
                                            <td class="text-end text-muted"><?= esc($baris['acuan']) ?></td>
                                            <td class="text-end">
                                                <span class="badge <?= esc($baris['kelas']) ?> rounded-pill">
                                                    <?= esc($baris['status']) ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="mb-3">
                    <h6 class="fw-bold text-success mb-2">Saran Konsumsi</h6>
                    <ul class="small text-secondary mb-0 ps-3">
                        <?php foreach (($saranKonsumsi ?? []) as $itemSaran): ?>
                            <li class="mb-1"><?= esc($itemSaran) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <div class="mb-3">
                    <h6 class="fw-bold text-primary mb-2">Saran Gaya Hidup</h6>
                    <ul class="small text-secondary mb-0 ps-3">
                        <?php foreach (($saranGayaHidup ?? []) as $itemGaya): ?>
                            <li class="mb-1"><?= esc($itemGaya) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <p class="text-muted fst-italic mb-0" style="font-size: 0.75rem;">
                    Panduan ini bersifat edukasi umum untuk mahasiswa yang sehat dan bukan pengganti saran dokter atau ahli gizi.
                    Rentang acuan memakai persentase energi (karbohidrat 45–65%, lemak 20–35%) dan protein menurut berat badan serta tingkat aktivitas.
                    Nilai gizi makanan pada aplikasi masih berupa perkiraan.
                </p>
            </div>

            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-success rounded-pill px-4" data-bs-dismiss="modal">Mengerti</button>
            </div>
        </div>
    </div>
</div>