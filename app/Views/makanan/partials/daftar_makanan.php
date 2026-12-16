<?php
/** @var array $perKelompok */
/** @var array $kelompokLabel */
/** @var int $userId */
/** @var string|null $keyword */

$keyword = $keyword ?? '';

$makananDefaultList = [
    'nasi putih',
    'ayam goreng dada',
    'tempe goreng',
    'susu sapi',
    'teh manis',
    'apel',
    'jeruk',
    'jagung rebus',
    'roti tawar',
];

$isDefaultNama = static function (string $nama) use ($makananDefaultList): bool {
    return in_array(mb_strtolower(trim($nama)), $makananDefaultList, true);
};

$normalisasiLabelKelompok = static function (string $label): string {
    $bersih = trim($label);
    if (mb_strtolower($bersih) === 'bahan makanan pokok') {
        return 'Makanan Pokok';
    }
    return $bersih;
};

$adaData = false;
foreach ($perKelompok as $listItem) {
    if (!empty($listItem)) {
        $adaData = true;
        break;
    }
}
?>

<form action="<?= base_url('makanan') ?>" method="post" id="formInputMakanan">
    <?= csrf_field() ?>

    <?php if (!$adaData): ?>
        <div class="card p-4 text-center text-muted mb-4">
            Data makanan tidak ditemukan. Coba kata kunci lain atau klik <strong>+ Tambah Makanan</strong>.
        </div>
    <?php else: ?>
        <?php foreach ($kelompokLabel as $kunci => $label): ?>
            <?php
            $labelTampil = $normalisasiLabelKelompok((string) $label);
            $items = $perKelompok[$kunci] ?? [];

            usort($items, static function (array $a, array $b) use ($makananDefaultList): int {
                $normA = mb_strtolower(trim((string) ($a['nama_makanan'] ?? '')));
                $normB = mb_strtolower(trim((string) ($b['nama_makanan'] ?? '')));

                $posA = array_search($normA, $makananDefaultList, true);
                $posB = array_search($normB, $makananDefaultList, true);

                $isDefA = $posA !== false;
                $isDefB = $posB !== false;

                if ($isDefA && $isDefB) {
                    return $posA <=> $posB;
                }
                if ($isDefA) {
                    return -1;
                }
                if ($isDefB) {
                    return 1;
                }

                return ((int) ($a['id'] ?? 0)) <=> ((int) ($b['id'] ?? 0));
            });

            if ($keyword !== '' && empty($items)) {
                continue;
            }
            ?>
            <section class="gm-grup" id="kelompok-<?= esc($kunci) ?>">
                <div class="gm-grup-head">
                    <h6 class="gm-grup-judul">
                        <?= esc($labelTampil) ?>
                        <span class="gm-grup-jumlah"><?= count($items) ?> makanan</span>
                    </h6>

                    <div class="gm-grup-cari">
                        <input type="text"
                               class="form-control form-control-sm"
                               placeholder="Cari di <?= esc($labelTampil) ?>..."
                               aria-label="Cari di <?= esc($labelTampil) ?>"
                               autocomplete="off">
                        <button type="button" class="btn btn-sm btn-outline-secondary gm-grup-cari-btn">Cari</button>
                    </div>
                </div>

                <?php if (empty($items)): ?>
                    <p class="gm-grup-kosong">Belum ada makanan di kelompok ini.</p>
                <?php else: ?>
                    <div class="gm-food-grid">
                        <?php foreach ($items as $item): ?>
                            <?php
                            $idMakanan     = (int) ($item['id'] ?? 0);
                            $namaMakanan   = (string) ($item['nama_makanan'] ?? '');
                            $isDefaultItem = $isDefaultNama($namaMakanan);
                            ?>
                            <div class="gm-food" data-nama="<?= esc(mb_strtolower($namaMakanan), 'attr') ?>">
                                <button type="button"
                                        class="gm-food-btn<?= $isDefaultItem ? ' is-default' : '' ?>"
                                        title="<?= esc($namaMakanan, 'attr') ?>"
                                        aria-expanded="false"
                                        aria-controls="panel-<?= $idMakanan ?>">
                                    <?= esc($namaMakanan) ?>
                                </button>

                                <?= view('makanan/partials/panel_item_makanan', [
                                    'item'          => $item,
                                    'idMakanan'     => $idMakanan,
                                    'namaMakanan'   => $namaMakanan,
                                    'isDefaultItem' => $isDefaultItem,
                                ]) ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <p class="gm-grup-kosong mt-2" hidden>Tidak ada makanan yang cocok di kelompok ini.</p>
                <?php endif; ?>
            </section>
        <?php endforeach; ?>

        <div class="d-flex justify-content-end gap-2 mb-4">
            <a href="<?= base_url('/') ?>" class="btn btn-light rounded-pill px-4">Kembali</a>
            <button type="submit" class="btn btn-success rounded-pill px-4">Simpan Progres</button>
        </div>
    <?php endif; ?>
</form>

<script src="<?= base_url('assets/js/daftar_makanan.js') ?>?v=1.0"></script>