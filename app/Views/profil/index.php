<?= $this->include('layout/header') ?>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card p-4">
            <h4 class="fw-bold mb-1">Profil &amp; Kalkulator BMR / TDEE</h4>
            <p class="text-muted small mb-4">Dihitung otomatis menggunakan rumus <strong>Mifflin-St Jeor</strong>.</p>

            <form method="post" action="<?= base_url('profil') ?>">
                <?= csrf_field() ?>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-select" required>
                            <option value="L" <?= (($user['jenis_kelamin'] ?? 'L') === 'L') ? 'selected' : '' ?>>Laki-laki (L)</option>
                            <option value="P" <?= (($user['jenis_kelamin'] ?? '') === 'P') ? 'selected' : '' ?>>Perempuan (P)</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Usia (tahun)</label>
                        <input type="number" name="usia" class="form-control" min="10" max="100"
                               value="<?= esc($user['usia'] ?? 21) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Berat Badan (kg)</label>
                        <input type="number" step="0.1" name="berat_kg" class="form-control" min="25" max="250"
                               value="<?= esc($user['berat_kg'] ?? 60) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tinggi Badan (cm)</label>
                        <input type="number" step="0.1" name="tinggi_cm" class="form-control" min="100" max="250"
                               value="<?= esc($user['tinggi_cm'] ?? 170) ?>" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Tingkat Aktivitas Harian</label>
                        <?php $akt = $user['aktivitas'] ?? 'light'; ?>
                        <select name="aktivitas" class="form-select" required>
                            <option value="sedentary" <?= $akt === 'sedentary' ? 'selected' : '' ?>>Sedentary (Jarang olahraga / banyak duduk - 1.2)</option>
                            <option value="light" <?= $akt === 'light' ? 'selected' : '' ?>>Light (Olahraga ringan 1-3x/minggu - 1.375)</option>
                            <option value="moderate" <?= $akt === 'moderate' ? 'selected' : '' ?>>Moderate (Olahraga sedang 3-5x/minggu - 1.55)</option>
                            <option value="active" <?= $akt === 'active' ? 'selected' : '' ?>>Active (Olahraga berat 6-7x/minggu - 1.725)</option>
                        </select>
                    </div>
                </div>

                <!-- NOTIFIKASI -->
                <?= view('dashboard/partials/toast_notifikasi', ['pesan' => $pesan ?? null]) ?>
                <!-- !!!!!!!!!!!!!!!!!NOTIFIIKASI END -->

                <!-- TOMBOL SIMPAN DAN HITUNG -->
                <div class="profil-footer-aksi d-flex flex-column flex-sm-row justify-content-between align-items-stretch align-items-sm-center gap-3 mt-4 pt-3 border-top">
                    <div class="profil-hasil-singkat">
                        <span class="text-muted small d-block">Hasil Saat Ini:</span>
                        <span class="small fw-bold">BMR: <?= number_format((float) ($user['bmr'] ?? 0), 0, ',', '.') ?> Kkal</span>
                        <span class="text-muted mx-1">&bull;</span>
                        <span class="small fw-bold text-success">TDEE: <?= number_format((float) ($user['tdee'] ?? 0), 0, ',', '.') ?> Kkal</span>
                    </div>
                    <div class="d-flex align-items-center justify-content-end gap-2">
                        <a href="<?= base_url('/') ?>" class="btn btn-light btn-sm px-3 py-2 rounded-pill text-nowrap">Kembali</a>
                        <button type="submit" class="btn btn-success btn-sm px-3 py-2 rounded-pill text-nowrap">Simpan &amp; Hitung</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->include('layout/footer') ?>