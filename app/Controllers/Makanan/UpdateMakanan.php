<?php

namespace App\Controllers\Makanan;

use App\Controllers\BaseController;
use App\Models\MakananModel;

class UpdateMakanan extends BaseController
{
    public function index($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to(base_url('login'));
        }

        $makananModel = new MakananModel();
        $item = $makananModel->find((int) $id);

        if (!$item) {
            session()->setFlashdata('pesan', 'Data makanan tidak ditemukan.');
            return redirect()->to(base_url('makanan'));
        }

        $userId = (int) session()->get('user_id');

        if (MakananDefaultGuard::isDefault((string) $item['nama_makanan']) || (int) ($item['user_id'] ?? 0) !== $userId) {
            session()->setFlashdata('pesan', 'Makanan bawaan atau milik akun lain tidak dapat diubah.');
            return redirect()->to(base_url('makanan'));
        }

        $namaMakanan = trim((string) $this->request->getPost('nama_makanan'));
        $satuan      = trim((string) $this->request->getPost('satuan'));
        $beratGram   = trim((string) $this->request->getPost('berat_gram'));
        $kaloriInput = $this->request->getPost('kalori');
        $karbo       = max(0.0, (float) $this->request->getPost('karbo_g'));
        $protein     = max(0.0, (float) $this->request->getPost('protein_g'));
        $lemak       = max(0.0, (float) $this->request->getPost('lemak_g'));

        $allowedSatuan = ['bungkus', 'potong', 'butir', 'gelas', 'sendok', 'buah'];

        if ($namaMakanan === '' || !in_array($satuan, $allowedSatuan, true)) {
            session()->setFlashdata('pesan', 'Lengkapi nama makanan dan pilih kategori porsi yang valid.');
            return redirect()->to(base_url('makanan'));
        }

        $kaloriHitung = (4 * $karbo) + (4 * $protein) + (9 * $lemak);
        $kalori = ($kaloriInput !== null && $kaloriInput !== '' && (float) $kaloriInput > 0)
            ? (float) $kaloriInput
            : $kaloriHitung;

        if ($kalori <= 0) {
            session()->setFlashdata('pesan', 'Isi nilai makro atau total Kkal lebih dari 0.');
            return redirect()->to(base_url('makanan'));
        }

        $porsiLabel = "1 {$satuan}";
        if ($beratGram !== '' && (float) $beratGram > 0) {
            $beratClean = rtrim(rtrim(number_format((float) $beratGram, 1, '.', ''), '0'), '.');
            $porsiLabel .= " ({$beratClean}g)";
        }

        $makananModel->update((int) $id, [
            'nama_makanan' => $namaMakanan,
            'porsi_label'  => $porsiLabel,
            'kalori'       => round($kalori, 1),
            'karbo_g'      => round($karbo, 2),
            'protein_g'    => round($protein, 2),
            'lemak_g'      => round($lemak, 2),
        ]);

        session()->setFlashdata('pesan', "Makanan \"{$namaMakanan}\" berhasil diperbarui.");
        return redirect()->to(base_url('makanan'));
    }
}