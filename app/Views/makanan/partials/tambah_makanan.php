<?php
/** @var string|null $actionUrl */
$actionUrl = $actionUrl ?? base_url('makanan/tambah');
?>

<button type="button"
        class="btn btn-success rounded-pill px-3"
        data-bs-toggle="modal"
        data-bs-target="#modalTambahMakanan">
    + Tambah Makanan
</button>

<div class="modal fade gm-modal-scrollable"
     id="modalTambahMakanan"
     tabindex="-1"
     aria-labelledby="modalTambahMakananLabel"
     aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 rounded-4 shadow">
            <div class="modal-header border-0 pb-0">
                <div>
                    <span class="badge bg-success-subtle text-success rounded-pill mb-1">Data Makanan</span>
                    <h5 class="modal-title fw-bold" id="modalTambahMakananLabel">Tambah Makanan Baru</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <form action="<?= esc($actionUrl) ?>" method="post" class="d-flex flex-column overflow-hidden">
                <?= csrf_field() ?>

                <div class="modal-body pt-3">
                    <div class="mb-3">
                        <label for="nama_makanan" class="form-label small fw-semibold">Nama Makanan</label>
                        <input type="text"
                               class="form-control"
                               id="nama_makanan"
                               name="nama_makanan"
                               placeholder="Contoh: Pepes Ikan Tongkol"
                               required>
                    </div>

                    <div class="mb-3">
                        <label for="kelompok" class="form-label small fw-semibold">Kategori Jenis</label>
                        <select class="form-select" id="kelompok" name="kelompok" required>
                            <option value="">-- Pilih Kategori Jenis --</option>
                            <?php foreach (\App\Models\MakananModel::KELOMPOK as $kunci => $label): ?>
                                <option value="<?= esc($kunci) ?>"><?= esc($label) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label for="satuan" class="form-label small fw-semibold">Kategori Porsi</label>
                            <select class="form-select" id="satuan" name="satuan" required>
                                <option value="">-- Pilih Satuan --</option>
                                <option value="bungkus">bungkus</option>
                                <option value="potong">potong</option>
                                <option value="butir">butir</option>
                                <option value="gelas">gelas</option>
                                <option value="sendok">sendok</option>
                                <option value="buah">buah</option>
                            </select>
                        </div>

                        <div class="col-6">
                            <label for="berat_gram" class="form-label small fw-semibold">Berat (gram, opsional)</label>
                            <input type="number"
                                   step="any"
                                   min="0"
                                   class="form-control"
                                   id="berat_gram"
                                   name="berat_gram"
                                   placeholder="Contoh: 100">
                        </div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-4">
                            <label for="karbo_g" class="form-label small fw-semibold">Karbohidrat (g)</label>
                            <input type="number"
                                   step="any"
                                   min="0"
                                   class="form-control"
                                   id="karbo_g"
                                   name="karbo_g"
                                   value="0"
                                   required>
                        </div>

                        <div class="col-4">
                            <label for="protein_g" class="form-label small fw-semibold">Protein (g)</label>
                            <input type="number"
                                   step="any"
                                   min="0"
                                   class="form-control"
                                   id="protein_g"
                                   name="protein_g"
                                   value="0"
                                   required>
                        </div>

                        <div class="col-4">
                            <label for="lemak_g" class="form-label small fw-semibold">Lemak (g)</label>
                            <input type="number"
                                   step="any"
                                   min="0"
                                   class="form-control"
                                   id="lemak_g"
                                   name="lemak_g"
                                   value="0"
                                   required>
                        </div>
                    </div>

                    <div class="row g-2 align-items-center">
                        <div class="col-7">
                            <label for="kalori" class="form-label small fw-semibold">Kalori Manual (Kkal, opsional)</label>
                            <input type="number"
                                   step="any"
                                   min="0"
                                   class="form-control"
                                   id="kalori"
                                   name="kalori"
                                   placeholder="Kosongkan agar dihitung otomatis">
                        </div>

                        <div class="col-5">
                            <div class="p-2 rounded-3 bg-light text-center mt-md-3">
                                <div class="small text-muted">Total Kkal</div>
                                <div id="previewTotalKkal" class="fw-bold text-success fs-6">0 Kkal</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success rounded-pill px-4">Simpan Makanan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const karboEl   = document.getElementById('karbo_g');
    const proteinEl = document.getElementById('protein_g');
    const lemakEl   = document.getElementById('lemak_g');
    const kaloriEl  = document.getElementById('kalori');
    const previewEl = document.getElementById('previewTotalKkal');

    function parseAngka(val) {
        if (val === null || val === undefined) return 0;
        const bersih = String(val).trim().replace(',', '.');
        const num = parseFloat(bersih);
        return Number.isNaN(num) ? 0 : num;
    }

    function updateTotalKkal() {
        if (!previewEl) return;

        const rawManual = kaloriEl ? kaloriEl.value.trim() : '';
        if (rawManual !== '') {
            const manualKal = parseAngka(rawManual);
            if (manualKal > 0) {
                previewEl.textContent = manualKal.toLocaleString('id-ID', { maximumFractionDigits: 1 }) + ' Kkal';
                return;
            }
        }

        const k = parseAngka(karboEl ? karboEl.value : 0);
        const p = parseAngka(proteinEl ? proteinEl.value : 0);
        const l = parseAngka(lemakEl ? lemakEl.value : 0);
        const total = (4 * k) + (4 * p) + (9 * l);

        previewEl.textContent = total.toLocaleString('id-ID', { maximumFractionDigits: 1 }) + ' Kkal';
    }

    [karboEl, proteinEl, lemakEl, kaloriEl].forEach(function (el) {
        if (el) {
            el.addEventListener('input', updateTotalKkal);
            el.addEventListener('change', updateTotalKkal);
        }
    });

    updateTotalKkal();
});
</script>