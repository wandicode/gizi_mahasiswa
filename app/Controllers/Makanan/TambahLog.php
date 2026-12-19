<?php

namespace App\Controllers\Makanan;

use App\Controllers\BaseController;
use App\Models\LogMakananModel;
use App\Models\MakananModel;

class TambahLog extends BaseController
{
    public function index($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to(base_url('login'));
        }

        $id           = (int) $id;
        $userId       = (int) session()->get('user_id');
        $makananModel = new MakananModel();
        $logModel     = new LogMakananModel();

        $item = $makananModel->find($id);

        // Makanan harus bawaan (user_id kosong) atau milik pengguna sendiri
        if (!$item || ((int) ($item['user_id'] ?? 0) !== 0 && (int) $item['user_id'] !== $userId)) {
            session()->setFlashdata('pesan', 'Data makanan tidak ditemukan.');
            return redirect()->to(base_url('makanan'));
        }

        $inputPorsi  = (array) $this->request->getPost('porsi');
        $jumlahPorsi = (float) ($inputPorsi[$id] ?? 0);
        if ($jumlahPorsi <= 0) {
            $jumlahPorsi = 1.0;
        }

        $logModel->insert([
            'user_id'               => $userId,
            'makanan_id'            => $id,
            'nama_makanan_snapshot' => (string) $item['nama_makanan'],
            'kelompok_snapshot'      => (string) ($item['kelompok'] ?? 'lauk'),
            'porsi_label_snapshot'   => (string) ($item['porsi_label'] ?? ''),
            'jumlah_porsi'          => $jumlahPorsi,
            'total_kalori'          => round((float) $item['kalori'] * $jumlahPorsi, 1),
            'total_karbo'           => round((float) $item['karbo_g'] * $jumlahPorsi, 1),
            'total_protein'         => round((float) $item['protein_g'] * $jumlahPorsi, 1),
            'total_lemak'           => round((float) $item['lemak_g'] * $jumlahPorsi, 1),
            'tanggal'               => date('Y-m-d'),
        ]);

        $porsiTeks = rtrim(rtrim(number_format($jumlahPorsi, 2, '.', ''), '0'), '.');
        session()->setFlashdata('pesan', "\"{$item['nama_makanan']}\" ({$porsiTeks} porsi) ditambahkan ke daftar hari ini.");

        $kelompok = (string) ($item['kelompok'] ?? 'lauk');
        if (!array_key_exists($kelompok, MakananModel::KELOMPOK)) {
            $kelompok = 'lauk';
        }

        return redirect()->to(base_url('makanan') . '#kelompok-' . $kelompok);
    }
}