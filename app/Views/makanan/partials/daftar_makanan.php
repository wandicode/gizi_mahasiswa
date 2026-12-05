<?php
/** @var array $daftarMakanan */
/** @var int $userId */
/** @var array $defaultNames */
?>

<form action="<?= base_url('makanan') ?>" method="post">
    <?= csrf_field() ?>

    <div class="row g-3 mb-4">
        <?php if (empty($daftarMakanan)): ?>
            <div class="col-12">
                <div class="card p-4 text-center text-muted">
                    Data makanan tidak ditemukan. Coba kata kunci lain atau klik <strong>+ Tambah Makanan</strong>.
                </div>
            </div>
        <?php else: ?>
            <?php foreach ($daftarMakanan as $item): ?>
                <?php
                $idMakanan   = (int) ($item['id'] ?? 0);
                $namaMakanan = (string) ($item['nama_makanan'] ?? '');
                $kalori      = (float) ($item['kalori'] ?? 0);
                $karbo       = (float) ($item['karbo_g'] ?? 0);
                $protein     = (float) ($item['protein_g'] ?? 0);
                $lemak       = (float) ($item['lemak_g'] ?? 0);
                $itemUserId  = (int) ($item['user_id'] ?? 0);

                $bisaDikelola = $userId > 0
                    && $itemUserId === $userId
                    && !in_array(mb_strtolower(trim($namaMakanan)), $defaultNames, true);
                ?>
                <div class="col-md-4">
                    <div class="card p-3 h-100 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                <h6 class="fw-bold mb-0"><?= esc($namaMakanan) ?></h6>
                                <span class="badge bg-success-subtle text-success rounded-pill px-2 py-1">
                                    <?= number_format($kalori, 0, ',', '.') ?> Kkal
                                </span>
                            </div>

                            <div class="text-muted small mb-2">
                                Per <?= esc($item['porsi_label'] ?? '1 porsi') ?>
                            </div>

                            <div class="small text-secondary mb-3">
                                Karbo: <strong><?= number_format($karbo, 2) ?>g</strong> &bull;
                                Protein: <strong><?= number_format($protein, 2) ?>g</strong> &bull;
                                Lemak: <strong><?= number_format($lemak, 2) ?>g</strong>
                            </div>
                        </div>

                        <div>
                            <?= view('makanan/partials/aksi_makanan', [
                                'idMakanan'    => $idMakanan,
                                'namaMakanan'  => $namaMakanan,
                                'bisaDikelola' => $bisaDikelola,
                            ]) ?>

                            <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                <label for="porsi_<?= $idMakanan ?>" class="small fw-semibold mb-0">
                                    Jumlah Porsi
                                </label>
                                <input type="number"
                                       id="porsi_<?= $idMakanan ?>"
                                       name="porsi[<?= $idMakanan ?>]"
                                       value="0"
                                       min="0"
                                       step="any"
                                       class="form-control text-center"
                                       style="width: 90px;">
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <?php if (!empty($daftarMakanan)): ?>
        <div class="d-flex justify-content-end gap-2">
            <a href="<?= base_url('/') ?>" class="btn btn-light rounded-pill px-4">Kembali</a>
            <button type="submit" class="btn btn-success rounded-pill px-4">Simpan Progres</button>
        </div>
    <?php endif; ?>
</form>