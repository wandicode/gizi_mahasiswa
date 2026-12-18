<?php

namespace App\Controllers\Makanan;

use App\Controllers\BaseController;
use App\Models\MakananModel;

class TambahMakanan extends BaseController
{
    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to(base_url('login'));
        }

        $namaMakanan = trim((string) $this->request->getPost('nama_makanan'));
        $kelompok    = trim((string) $this->request->getPost('kelompok'));
        $satuan      = trim((string) $this->request->getPost('satuan'));
        $beratGram   = trim((string) $this->request->getPost('berat_gram'));
        $kaloriInput = $this->request->getPost('kalori');
        $karbo       = max(0.0, (float) $this->request->getPost('karbo_g'));
        $protein     = max(0.0, (float) $this->request->getPost('protein_g'));
        $lemak       = max(0.0, (float) $this->request->getPost('lemak_g'));

        $allowedSatuan = ['bungkus', 'potong', 'butir', 'gelas', 'sendok', 'buah'];

        if (!array_key_exists($kelompok, MakananModel::KELOMPOK)) {
            session()->setFlashdata('pesan', 'Pilih kategori jenis makanan terlebih dahulu.');
            return redirect()->to(base_url('makanan'));
        }

        if ($namaMakanan === '' || !in_array($satuan, $allowedSatuan, true)) {
            session()->setFlashdata('pesan', 'Lengkapi nama makanan dan pilih kategori porsi yang valid.');
            return redirect()->to(base_url('makanan'));
        }

        $kaloriHitung = (4 * $karbo) + (4 * $protein) + (9 * $lemak);
        $kalori       = ($kaloriInput !== null && $kaloriInput !== '' && (float) $kaloriInput > 0)
            ? (float) $kaloriInput
            : $kaloriHitung;

        if ($kalori <= 0) {
            session()->setFlashdata('pesan', 'Isi nilai karbohidrat, protein, lemak, atau total Kkal lebih dari 0.');
            return redirect()->to(base_url('makanan'));
        }

        $porsiLabel = "1 {$satuan}";
        if ($beratGram !== '' && (float) $beratGram > 0) {
            $beratClean = rtrim(rtrim(number_format((float) $beratGram, 1, '.', ''), '0'), '.');
            $porsiLabel .= " ({$beratClean}g)";
        }

        $userId = (int) session()->get('user_id');

        $makananModel = new MakananModel();
        $insertedId   = $makananModel->insert([
            'user_id'      => $userId > 0 ? $userId : null,
            'nama_makanan' => $namaMakanan,
            'kelompok'     => $kelompok,
            'porsi_label'  => $porsiLabel,
            'kalori'       => round($kalori, 1),
            'karbo_g'      => round($karbo, 2),
            'protein_g'    => round($protein, 2),
            'lemak_g'      => round($lemak, 2),
        ]);

        if ($insertedId === false) {
            session()->setFlashdata('pesan', 'Gagal menyimpan makanan baru ke database.');
            return redirect()->to(base_url('makanan'));
        }

        session()->setFlashdata('pesan', "Makanan \"{$namaMakanan}\" ({$porsiLabel}) berhasil ditambahkan ke daftar.");
        return redirect()->to(base_url('makanan') . '#kelompok-' . $kelompok);
    }
}