<?php

namespace App\Controllers;

use App\Models\LogMakananModel;

class RiwayatHarian extends BaseController
{
    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to(base_url('login'));
        }

        $logModel = new LogMakananModel();
        $userId   = (int) session()->get('user_id');

        $riwayatHarian = $logModel
            ->select("
                tanggal,
                COALESCE(SUM(total_kalori), 0) AS total_kalori,
                COALESCE(SUM(total_karbo), 0) AS total_karbo,
                COALESCE(SUM(total_protein), 0) AS total_protein,
                COALESCE(SUM(total_lemak), 0) AS total_lemak
            ")
            ->where('user_id', $userId)
            ->groupBy('tanggal')
            ->orderBy('tanggal', 'DESC')
            ->findAll();

        return view('riwayat_harian/index', [
            'title'         => 'Riwayat Harian',
            'riwayatHarian' => $riwayatHarian,
            'pesan'         => session()->getFlashdata('pesan'),
        ]);
    }

    public function hapus(string $tanggal)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to(base_url('login'));
        }

        $logModel   = new LogMakananModel();
        $userId     = (int) session()->get('user_id');
        $tglDecoded = urldecode($tanggal);

        $logModel
            ->where('user_id', $userId)
            ->where('tanggal', $tglDecoded)
            ->delete();

        session()->setFlashdata('pesan', "Riwayat harian tanggal {$tglDecoded} berhasil dihapus.");

        return redirect()->to(base_url('riwayat-harian'));
    }
}