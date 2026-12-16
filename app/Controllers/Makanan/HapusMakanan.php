<?php

namespace App\Controllers\Makanan;

use App\Controllers\BaseController;
use App\Models\MakananModel;

class HapusMakanan extends BaseController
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

        if (MakananDefaultGuard::isDefault((string) $item['nama_makanan'])) {
            session()->setFlashdata('pesan', 'Makanan default hanya bisa diedit dan tidak dapat dihapus.');
            return redirect()->to(base_url('makanan'));
        }

        $nama = $item['nama_makanan'];
        $makananModel->delete((int) $id);

        session()->setFlashdata('pesan', "Makanan \"{$nama}\" berhasil dihapus.");
        return redirect()->to(base_url('makanan'));
    }
}