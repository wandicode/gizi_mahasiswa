<?= $this->include('layout/header') ?>

<link rel="stylesheet" href="<?= base_url('assets/css/kelompok.css') ?>?v=1.1">
<link rel="stylesheet" href="<?= base_url('assets/css/glass_food_panel.css') ?>?v=1.0">

<?php
/** @var array $daftarMakanan */
/** @var array $perKelompok */
/** @var array $kelompokLabel */
/** @var string|null $keyword */
/** @var string|null $pesan */
/** @var string|null $error */

$normalisasiLabel = static function (string $label): string {
    $bersih = trim($label);
    if (mb_strtolower($bersih) === 'bahan makanan pokok') {
        return 'Makanan Pokok';
    }

    return $bersih;
};

$makananModel  = new \App\Models\MakananModel();
$daftarMakanan = $daftarMakanan ?? [];
$rawKelompok   = $kelompokLabel ?? \App\Models\MakananModel::KELOMPOK;
$kelompokLabel = [];
foreach ($rawKelompok as $kunci => $label) {
    $kelompokLabel[$kunci] = $normalisasiLabel((string) $label);
}
$keyword       = $keyword ?? '';
$userId        = (int) (session()->get('user_id') ?? 0);

$defaultNames = \App\Controllers\Makanan\MakananDefaultGuard::defaultNames();

// Normalisasi kategori default & urutkan item default di atas
$normalizedList = [];
foreach ($daftarMakanan as $row) {
    $namaRow = (string) ($row['nama_makanan'] ?? '');
    if (\App\Controllers\Makanan\MakananDefaultGuard::isDefault($namaRow)) {
        $katDefault = \App\Controllers\Makanan\MakananDefaultGuard::defaultKelompok($namaRow);
        if ($katDefault !== null) {
            $row['kelompok'] = $normalisasiLabel((string) $katDefault);
        }
    } elseif (isset($row['kelompok'])) {
        $row['kelompok'] = $normalisasiLabel((string) $row['kelompok']);
    }
    $normalizedList[] = $row;
}

$perKelompok = !empty($perKelompok)
    ? $makananModel->kelompokkanDanUrutkan(array_merge(...array_values($perKelompok)))
    : $makananModel->kelompokkanDanUrutkan($normalizedList);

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
            Klik nama makanan, lalu klik <strong>Tambahkan</strong> atau isi porsi dan klik <strong>Simpan Progres</strong> &bull;
            <a href="https://andrafarm.com/_andra.php?_i=daftar-tkpi&amp;jobs=&amp;perhal=40&amp;urut=1&amp;asc=0000000000&amp;sby=&amp;no1=2&amp;no2=80&amp;kk=0#Tabel%20TKPI"
               target="_blank"
               rel="noopener noreferrer"
               class="text-decoration-none">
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
                   value="<?= esc($keyword) ?>"
                   class="form-control"
                   placeholder="Cari nama makanan...">
            <button type="submit" class="btn btn-outline-secondary">Cari</button>
        </form>
    </div>
</div>

<?= view('makanan/partials/daftar_makanan', [
    'perKelompok'   => $perKelompok,
    'kelompokLabel' => $kelompokLabel,
    'userId'        => $userId,
    'defaultNames'  => $defaultNames,
    'keyword'       => $keyword,
]) ?>

<?= view('makanan/partials/modal_kelola_makanan', [
    'daftarMakanan' => $normalizedList,
    'userId'        => $userId,
    'defaultNames'  => $defaultNames,
    'satuanList'    => $satuanList,
    'kelompokLabel' => $kelompokLabel,
]) ?>

<?= $this->include('layout/footer') ?>