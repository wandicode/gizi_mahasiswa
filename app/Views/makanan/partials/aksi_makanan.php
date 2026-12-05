<?php
/** @var int $idMakanan */
/** @var string $namaMakanan */
/** @var bool $bisaDikelola */
?>

<?php if ($bisaDikelola): ?>
    <div class="d-flex justify-content-end gap-2 mb-2">
        <button type="button"
                class="btn btn-sm btn-outline-primary"
                data-bs-toggle="modal"
                data-bs-target="#modalEditMakanan<?= (int) $idMakanan ?>">
            Edit
        </button>
        <button type="button"
                class="btn btn-sm btn-outline-danger gm-confirm-trigger"
                data-confirm-form="#formHapusMakanan<?= (int) $idMakanan ?>"
                data-confirm-title="Konfirmasi Hapus Makanan"
                data-confirm-message="Hapus makanan &quot;<?= esc($namaMakanan) ?>&quot;?"
                data-confirm-btn-text="Ya, Hapus"
                data-confirm-btn-class="btn-danger">
            Hapus
        </button>
    </div>
<?php endif; ?>