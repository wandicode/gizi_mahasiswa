<?= $this->include('layout/header') ?>

<?php
/** @var array $daftarMakanan */
/** @var string|null $keyword */
/** @var string|null $pesan */
/** @var string|null $error */

$daftarMakanan = $daftarMakanan ?? [];
$userId        = (int) (session()->get('user_id') ?? 0);

$defaultNames = [
    'nasi putih',
    'telur ayam rebus',
    'tempe goreng',
    'ayam goreng dada',
    'mie instan rebus',
    'pisang ambon',
];

$satuanList = ['bungkus', 'potong', 'butir', 'gelas', 'sendok', 'buah'];
?>

<?= view('dashboard/partials/toast_notifikasi', [
    'pesan' => $pesan ?? null,
    'error' => $error ?? null,
]) ?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h4 class="fw-bold mb-0">Pencarian &amp; Input Makanan (TKPI)</h4>
        <small class="text-muted">
            Isi jumlah porsi lalu klik <strong>Simpan Progres</strong> &bull;
            <a href="https://www.panganku.org/" target="_blank" rel="noopener noreferrer" class="text-decoration-none">
                Referensi TKPI &#8599;
            </a>
        </small>
    </div>

    <div class="d-flex flex-wrap align-items-center gap-2">
        <?= view('makanan/partials/tambah_makanan', [
            'actionUrl' => base_url('makanan/tambah'),
        ]) ?>

        <form action="<?= base_url('makanan') ?>" method="get" class="d-flex gap-2">
            <input type="text"
                   name="q"
                   value="<?= esc($keyword ?? '') ?>"
                   class="form-control"
                   placeholder="Cari nama makanan...">
            <button type="submit" class="btn btn-outline-secondary">Cari</button>
        </form>
    </div>
</div>

<?= view('makanan/partials/daftar_makanan', [
    'daftarMakanan' => $daftarMakanan,
    'userId'        => $userId,
    'defaultNames'  => $defaultNames,
]) ?>

<?= view('makanan/partials/modal_kelola_makanan', [
    'daftarMakanan' => $daftarMakanan,
    'userId'        => $userId,
    'defaultNames'  => $defaultNames,
    'satuanList'    => $satuanList,
]) ?>

<?= $this->include('layout/footer') ?>