<?php
/** @var array $item */
/** @var int $idMakanan */
/** @var string $namaMakanan */
/** @var bool $isDefaultItem */

$kalori  = (float) ($item['kalori'] ?? 0);
$karbo   = (float) ($item['karbo_g'] ?? 0);
$protein = (float) ($item['protein_g'] ?? 0);
$lemak   = (float) ($item['lemak_g'] ?? 0);
?>

<div class="gm-food-panel" id="panel-<?= $idMakanan ?>" hidden>
    <div class="fw-semibold<?= $isDefaultItem ? ' text-primary' : '' ?>">
        <?= esc($namaMakanan) ?>
    </div>
    <div class="text-muted small">Per <?= esc($item['porsi_label'] ?? '1 porsi') ?></div>

    <div class="gm-nutri">
        <div>Karbo<strong><?= number_format($karbo, 1) ?> g</strong></div>
        <div>Protein<strong><?= number_format($protein, 1) ?> g</strong></div>
        <div>Lemak<strong><?= number_format($lemak, 1) ?> g</strong></div>
        <div>Total<strong><?= number_format($kalori, 1, ',', '.') ?> kkal</strong></div>
    </div>

    <div class="d-flex align-items-center gap-2 mt-3">
        <label for="porsi_<?= $idMakanan ?>" class="small fw-semibold mb-0">Porsi</label>
        <input type="number"
               id="porsi_<?= $idMakanan ?>"
               name="porsi[<?= $idMakanan ?>]"
               value=""
               placeholder="1"
               min="0"
               step="any"
               class="form-control form-control-sm text-center"
               style="width: 76px;">
        <button type="submit"
                formaction="<?= base_url('makanan/tambah-log/' . $idMakanan) ?>"
                class="btn btn-success btn-sm rounded-pill px-3 ms-auto gm-btn-tambah">
            Tambahkan
        </button>
    </div>

    <div class="pt-2 mt-3 border-top">
        <?= view('makanan/partials/aksi_makanan', [
            'idMakanan'   => $idMakanan,
            'namaMakanan' => $namaMakanan,
            'isDefault'   => $isDefaultItem,
        ]) ?>
    </div>
</div>