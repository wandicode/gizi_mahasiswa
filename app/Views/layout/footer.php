</main>

            <footer class="bg-white border-top py-3 px-4 mt-auto text-center text-muted small">
                <div class="container-fluid">
                    Aplikasi Edukasi &amp; Pemantauan Kebutuhan Gizi Harian Mahasiswa
                </div>
            </footer>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Global GiziMahasiswa -->
<div class="modal fade" id="gmGlobalConfirmModal" tabindex="-1" aria-labelledby="gmGlobalConfirmLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold" id="gmGlobalConfirmLabel">Konfirmasi Tindakan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body pt-2">
                <p class="mb-0 text-secondary" id="gmGlobalConfirmMessage">
                    Apakah Anda yakin ingin melanjutkan tindakan ini?
                </p>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-secondary rounded-3 px-3" data-bs-dismiss="modal">Batal</button>
                <a href="#" id="gmGlobalConfirmBtn" class="btn btn-danger rounded-3 px-4">Ya, Lanjutkan</a>
            </div>
        </div>
    </div>
</div>

<?php
$gmFooterAssetVer = static function (string $relativePath, string $fallback = '1.0'): string {
    $fullPath = rtrim(FCPATH, "/\\") . DIRECTORY_SEPARATOR . ltrim(str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $relativePath), DIRECTORY_SEPARATOR);
    return is_file($fullPath) ? (string) filemtime($fullPath) : $fallback;
};
?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url('assets/js/gm_layout.js') ?>?v=<?= esc($gmFooterAssetVer('assets/js/gm_layout.js', '1.5')) ?>"></script>
<script src="<?= base_url('assets/js/mascot.js') ?>?v=<?= esc($gmFooterAssetVer('assets/js/mascot.js', '1.0')) ?>"></script>
<script src="<?= base_url('assets/js/halo_typing.js') ?>?v=<?= esc($gmFooterAssetVer('assets/js/halo_typing.js', '1.3')) ?>"></script>
</body>
</html>