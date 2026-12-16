<?php
/** @var array $daftarMakanan */
/** @var int $userId */
/** @var array $defaultNames */
/** @var array $satuanList */
/** @var array $kelompokLabel */

$kelompokLabel = $kelompokLabel ?? \App\Models\MakananModel::KELOMPOK;
?>

<?php foreach ($daftarMakanan as $item): ?>
    <?php
    $idMakanan     = (int) ($item['id'] ?? 0);
    $namaMakanan   = (string) ($item['nama_makanan'] ?? '');
    $porsiLabel    = (string) ($item['porsi_label'] ?? '');
    $isDefaultItem = in_array(mb_strtolower(trim($namaMakanan)), $defaultNames, true);
    $bisaHapus     = !$isDefaultItem;

    $kelompokItem = (string) ($item['kelompok'] ?? 'lauk');
    if ($isDefaultItem) {
        $defKat = \App\Controllers\Makanan\MakananDefaultGuard::defaultKelompok($namaMakanan);
        if ($defKat !== null) {
            $kelompokItem = $defKat;
        }
    }
    if (!array_key_exists($kelompokItem, $kelompokLabel)) {
        $kelompokItem = 'lauk';
    }

    $satuanTerpilih = '';
    $beratTerisi    = '';
    if (preg_match('/^1\s+([a-z]+)(?:\s*\(([0-9.]+)g\))?$/i', trim($porsiLabel), $matchPorsi)) {
        $kandidatSatuan = mb_strtolower($matchPorsi[1]);
        if (in_array($kandidatSatuan, $satuanList, true)) {
            $satuanTerpilih = $kandidatSatuan;
        }
        if (!empty($matchPorsi[2])) {
            $beratTerisi = $matchPorsi[2];
        }
    }
    ?>

    <?php if ($bisaHapus): ?>
        <form id="formHapusMakanan<?= $idMakanan ?>"
              action="<?= base_url('makanan/hapus/' . $idMakanan) ?>"
              method="post"
              class="d-none">
            <?= csrf_field() ?>
        </form>
    <?php endif; ?>

    <div class="modal fade gm-modal-edit-makanan" id="modalEditMakanan<?= $idMakanan ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content border-0 rounded-4 shadow">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">Edit Makanan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form action="<?= base_url('makanan/update/' . $idMakanan) ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="modal-body pt-3">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Nama Makanan</label>
                            <input type="text"
                                   name="nama_makanan"
                                   value="<?= esc($namaMakanan) ?>"
                                   class="form-control"
                                   <?= $isDefaultItem ? 'readonly' : 'required' ?>>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Kategori Jenis</label>
                            <?php if ($isDefaultItem): ?>
                                <input type="hidden" name="kelompok" value="<?= esc($kelompokItem) ?>">
                                <select class="form-select" disabled>
                                    <?php foreach ($kelompokLabel as $kunci => $label): ?>
                                        <option value="<?= esc($kunci) ?>" <?= $kelompokItem === $kunci ? 'selected' : '' ?>>
                                            <?= esc($label) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            <?php else: ?>
                                <select name="kelompok" class="form-select" required>
                                    <option value="">-- Pilih Kategori Jenis --</option>
                                    <?php foreach ($kelompokLabel as $kunci => $label): ?>
                                        <option value="<?= esc($kunci) ?>" <?= $kelompokItem === $kunci ? 'selected' : '' ?>>
                                            <?= esc($label) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            <?php endif; ?>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label small fw-semibold">Kategori Porsi</label>
                                <select name="satuan" class="form-select" required>
                                    <option value="">-- Pilih Satuan --</option>
                                    <?php foreach ($satuanList as $sat): ?>
                                        <option value="<?= $sat ?>" <?= $satuanTerpilih === $sat ? 'selected' : '' ?>>
                                            <?= $sat ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-semibold">Berat (gram, opsional)</label>
                                <input type="number"
                                       step="any"
                                       min="0"
                                       name="berat_gram"
                                       value="<?= esc($beratTerisi) ?>"
                                       class="form-control">
                            </div>
                        </div>
                        <div class="row g-2">
                            <div class="col-6">
                                <label class="form-label small fw-semibold">Karbohidrat (g)</label>
                                <input type="number"
                                       step="any"
                                       min="0"
                                       name="karbo_g"
                                       value="<?= esc((string) ($item['karbo_g'] ?? 0)) ?>"
                                       class="form-control gm-edit-karbo"
                                       required>
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-semibold">Protein (g)</label>
                                <input type="number"
                                       step="any"
                                       min="0"
                                       name="protein_g"
                                       value="<?= esc((string) ($item['protein_g'] ?? 0)) ?>"
                                       class="form-control gm-edit-protein"
                                       required>
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-semibold">Lemak (g)</label>
                                <input type="number"
                                       step="any"
                                       min="0"
                                       name="lemak_g"
                                       value="<?= esc((string) ($item['lemak_g'] ?? 0)) ?>"
                                       class="form-control gm-edit-lemak"
                                       required>
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-semibold">Kalori (Kkal)</label>
                                <input type="number"
                                       step="any"
                                       min="0"
                                       name="kalori"
                                       value="<?= esc((string) ($item['kalori'] ?? '')) ?>"
                                       class="form-control gm-edit-kalori">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endforeach; ?>

<script src="<?= base_url('assets/js/modal_kelola_makanan.js') ?>?v=1.0"></script>