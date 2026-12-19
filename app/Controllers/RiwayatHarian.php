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
                COALESCE(NULLIF(log_makanan.nama_makanan_snapshot, \'\'), makanan_tkpi.nama_makanan, \'Makanan terhapus\') AS nama_makanan,
                COALESCE(NULLIF(log_makanan.porsi_label_snapshot, \'\'), makanan_tkpi.porsi_label, \'\') AS porsi_label,
                COALESCE(NULLIF(log_makanan.kelompok_snapshot, \'\'), makanan_tkpi.kelompok, \'lauk\') AS kelompok
            ')
            ->join('makanan_tkpi', 'makanan_tkpi.id = log_makanan.makanan_id', 'left')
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
            if ($ts === false) {
                continue;
            }

            $tahun      = (int) date('Y', $ts);
            $bulanAngka = (int) date('n', $ts);
            $kb         = sprintf('%04d-%02d', $tahun, $bulanAngka);

            if (!isset($bulanList[$kb])) {
                $awalBulanTs = mktime(0, 0, 0, $bulanAngka, 1, $tahun);
                $jumlahHari  = (int) date('t', $awalBulanTs);
                // 1 = Senin ... 7 = Minggu
                $offsetSenin = ((int) date('N', $awalBulanTs)) - 1;

                $bulanList[$kb] = [
                    'key'          => $kb,
                    'tahun'        => $tahun,
                    'bulan'        => $bulanAngka,
                    'label'        => $namaBulan[$bulanAngka] . ' ' . $tahun,
                    'jumlah_hari'  => $jumlahHari,
                    'offset_senin' => $offsetSenin,
                    'hari'         => [],
                ];
            }

            if (!isset($bulanList[$kb]['hari'][$tgl])) {
                $bulanList[$kb]['hari'][$tgl] = [
                    'tanggal' => $tgl,
                    'hari'    => (int) date('j', $ts),
                    'label'   => (int) date('j', $ts) . ' ' . $namaBulan[$bulanAngka] . ' ' . $tahun,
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

        krsort($bulanList);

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

        $tglDecoded = urldecode($tanggal);
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tglDecoded)) {
            session()->setFlashdata('pesan', 'Format tanggal tidak valid.');
            return redirect()->to(base_url('riwayat-harian'));
        }

        $logModel = new LogMakananModel();
        $userId   = (int) session()->get('user_id');

        $logModel
            ->where('user_id', $userId)
            ->where('tanggal', $tglDecoded)
            ->delete();

        session()->setFlashdata('pesan', "Riwayat harian tanggal {$tglDecoded} berhasil dihapus.");

        return redirect()->to(base_url('riwayat-harian'));
    }
}