<?php

namespace App\Controllers;

use App\Controllers\Makanan\MakananDefaultGuard;
use App\Models\LogMakananModel;

class RiwayatHarian extends BaseController
{
    private function normalisasiKelompok(string $kelompok): string
    {
        $bersih = trim($kelompok);
        if (mb_strtolower($bersih) === 'bahan makanan pokok') {
            return 'Makanan Pokok';
        }

        return $bersih;
    }

    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to(base_url('login'));
        }

        $logModel = new LogMakananModel();
        $userId   = (int) session()->get('user_id');

        $baris = $logModel
            ->select('
                log_makanan.id,
                log_makanan.tanggal,
                log_makanan.jumlah_porsi,
                log_makanan.total_kalori,
                log_makanan.total_karbo,
                log_makanan.total_protein,
                log_makanan.total_lemak,
                makanan_tkpi.nama_makanan,
                makanan_tkpi.porsi_label,
                makanan_tkpi.kelompok
            ')
            ->join('makanan_tkpi', 'makanan_tkpi.id = log_makanan.makanan_id')
            ->where('log_makanan.user_id', $userId)
            ->orderBy('log_makanan.tanggal', 'DESC')
            ->orderBy('log_makanan.id', 'ASC')
            ->findAll();

        $namaBulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        $bulanList = [];
        foreach ($baris as $r) {
            $namaMakanan = (string) ($r['nama_makanan'] ?? '');
            if (MakananDefaultGuard::isDefault($namaMakanan)) {
                $katDefault = MakananDefaultGuard::defaultKelompok($namaMakanan);
                if ($katDefault !== null) {
                    $r['kelompok'] = $katDefault;
                }
            }

            $r['kelompok'] = $this->normalisasiKelompok((string) ($r['kelompok'] ?? ''));

            $tgl = (string) $r['tanggal'];
            $ts  = strtotime($tgl);
            $kb  = date('Y-m', $ts);

            if (!isset($bulanList[$kb])) {
                $bulanList[$kb] = [
                    'label' => $namaBulan[(int) date('n', $ts)] . ' ' . date('Y', $ts),
                    'hari'  => [],
                ];
            }

            if (!isset($bulanList[$kb]['hari'][$tgl])) {
                $bulanList[$kb]['hari'][$tgl] = [
                    'tanggal' => $tgl,
                    'hari'    => (int) date('j', $ts),
                    'label'   => (int) date('j', $ts) . ' ' . $namaBulan[(int) date('n', $ts)] . ' ' . date('Y', $ts),
                    'logs'    => [],
                    'kal'     => 0.0,
                    'karbo'   => 0.0,
                    'protein' => 0.0,
                    'lemak'   => 0.0,
                ];
            }

            $bulanList[$kb]['hari'][$tgl]['logs'][]  = $r;
            $bulanList[$kb]['hari'][$tgl]['kal']     += (float) $r['total_kalori'];
            $bulanList[$kb]['hari'][$tgl]['karbo']   += (float) $r['total_karbo'];
            $bulanList[$kb]['hari'][$tgl]['protein'] += (float) $r['total_protein'];
            $bulanList[$kb]['hari'][$tgl]['lemak']   += (float) $r['total_lemak'];
        }

        foreach ($bulanList as &$bulan) {
            ksort($bulan['hari']);
        }
        unset($bulan);

        return view('riwayat_harian/index', [
            'title'     => 'Riwayat Harian',
            'bulanList' => $bulanList,
            'pesan'     => session()->getFlashdata('pesan'),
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