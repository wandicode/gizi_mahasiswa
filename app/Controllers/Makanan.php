<?php

namespace App\Controllers;

use App\Models\MakananModel;
use App\Models\LogMakananModel;

class Makanan extends BaseController
{
    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to(base_url('login'));
        }

        $makananModel = new MakananModel();
        $logModel     = new LogMakananModel();
        $userId       = (int) session()->get('user_id');

        if (strtolower($this->request->getMethod()) === 'post') {
            $inputPorsi = (array) $this->request->getPost('porsi');
            $tanggal    = date('Y-m-d');
            $tersimpan  = 0;

            foreach ($inputPorsi as $makananId => $jumlahPorsi) {
                $makananId   = (int) $makananId;
                $jumlahPorsi = (float) $jumlahPorsi;

                if ($jumlahPorsi <= 0) {
                    continue;
                }

                $item = $makananModel->find($makananId);
                if ($item) {
                    $logModel->insert([
                        'user_id'       => $userId,
                        'makanan_id'    => $makananId,
                        'jumlah_porsi'  => $jumlahPorsi,
                        'total_kalori'  => round((float) $item['kalori'] * $jumlahPorsi, 1),
                        'total_karbo'   => round((float) $item['karbo_g'] * $jumlahPorsi, 1),
                        'total_protein' => round((float) $item['protein_g'] * $jumlahPorsi, 1),
                        'total_lemak'   => round((float) $item['lemak_g'] * $jumlahPorsi, 1),
                        'tanggal'       => $tanggal,
                    ]);
                    $tersimpan++;
                }
            }

            if ($tersimpan > 0) {
                session()->setFlashdata('pesan', "Progres tersimpan! {$tersimpan} jenis makanan berhasil dicatat ke log hari ini.");
                return redirect()->to(base_url());
            }

            session()->setFlashdata('pesan', 'Isi jumlah porsi (lebih dari 0) pada makanan yang dipilih sebelum klik Simpan Progres.');
            return redirect()->to(base_url('makanan'));
        }

        $keyword = trim((string) $this->request->getGet('q'));

        $builder = $makananModel
            ->groupStart()
                ->where('user_id', null)
                ->orWhere('user_id', $userId)
            ->groupEnd();

        if ($keyword !== '') {
            $builder->like('nama_makanan', $keyword);
        }

        $daftarMakanan = $builder->orderBy('nama_makanan', 'ASC')->findAll();

        // Kelompokkan makanan berdasarkan kolom "kelompok"
        $kelompokLabel = MakananModel::KELOMPOK;
        $perKelompok   = array_fill_keys(array_keys($kelompokLabel), []);

        foreach ($daftarMakanan as $item) {
            $kunci = (string) ($item['kelompok'] ?? 'lauk');
            if (!isset($perKelompok[$kunci])) {
                $kunci = 'lauk';
            }
            $perKelompok[$kunci][] = $item;
        }

        return view('makanan/index', [
            'title'         => 'Input Konsumsi Makanan (TKPI)',
            'daftarMakanan' => $daftarMakanan,
            'perKelompok'   => $perKelompok,
            'kelompokLabel' => $kelompokLabel,
            'keyword'       => $keyword,
            'pesan'         => session()->getFlashdata('pesan'),
        ]);
    }
}