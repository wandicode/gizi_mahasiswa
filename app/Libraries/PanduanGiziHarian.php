<?php

namespace App\Libraries;

use App\Controllers\Panduan\SaranGayaHidup;
use App\Controllers\Panduan\SaranKonsumsi;

class PanduanGiziHarian
{
    private SaranKonsumsi $saranKonsumsi;
    private SaranGayaHidup $saranGayaHidup;

    public function __construct(
        ?SaranKonsumsi $saranKonsumsi = null,
        ?SaranGayaHidup $saranGayaHidup = null
    ) {
        $this->saranKonsumsi = $saranKonsumsi ?? new SaranKonsumsi();
        $this->saranGayaHidup = $saranGayaHidup ?? new SaranGayaHidup();
    }

    private function angka(float $nilai, int $desimal = 0): string
    {
        return number_format($nilai, $desimal, ',', '.');
    }

    private function gabung(array $daftar): string
    {
        $jumlah = count($daftar);
        if ($jumlah === 0) {
            return '';
        }
        if ($jumlah === 1) {
            return $daftar[0];
        }
        $akhir = array_pop($daftar);
        return implode(', ', $daftar) . ' dan ' . $akhir;
    }

    /** Perkiraan porsi kebutuhan energi yang sudah seharusnya terpenuhi pada jam tertentu. */
    private function perkiraanHarapan(int $jam): float
    {
        if ($jam < 10) {
            return 0.15;
        }
        if ($jam < 13) {
            return 0.35;
        }
        if ($jam < 16) {
            return 0.55;
        }
        if ($jam < 19) {
            return 0.75;
        }
        if ($jam < 21) {
            return 0.90;
        }
        return 1.00;
    }

    /** @return array{0:string,1:string,2:string} [label, kelas badge, kode] */
    private function nilaiStatus(float $nilai, float $bawah, float $atas, float $harapan): array
    {
        if ($nilai > $atas) {
            return ['Melebihi acuan', 'bg-danger-subtle text-danger', 'lebih'];
        }
        if ($nilai >= $bawah) {
            return ['Dalam rentang', 'bg-success-subtle text-success', 'cukup'];
        }
        if ($harapan < 0.90) {
            return ['Belum tercapai', 'bg-secondary-subtle text-secondary', 'belum'];
        }
        return ['Masih kurang', 'bg-warning-subtle text-warning-emphasis', 'kurang'];
    }

    public function bangun(
        array $user,
        float $tdee,
        float $kaloriMasuk,
        float $karbo,
        float $protein,
        float $lemak,
        bool $adaDataRiwayat
    ): array {
        $hasil = [
            'statusBadge'    => '',
            'statusClass'    => 'bg-secondary-subtle text-secondary',
            'refleksiHarian' => '',
            'saranKonsumsi'  => [],
            'saranGayaHidup' => [],
            'targetHarian'   => [],
            'jamLabel'       => date('H:i'),
        ];

        if (!$adaDataRiwayat) {
            return $hasil;
        }

        $bmr       = (float) ($user['bmr'] ?? 0);
        $berat     = (float) ($user['berat_kg'] ?? 0);
        $aktivitas = (string) ($user['aktivitas'] ?? 'light');

        $jam         = (int) date('G');
        $jamLabel    = $hasil['jamLabel'];
        $harapan     = $this->perkiraanHarapan($jam);
        $hariSelesai = $jam >= 21;

        // Profil belum lengkap: arahkan pengguna
        if ($tdee <= 0) {
            $hasil['statusBadge']    = 'Profil Belum Lengkap';
            $hasil['refleksiHarian'] = 'Target kalori (TDEE) Anda belum tersedia, sehingga panduan belum dapat disesuaikan dengan kebutuhan Anda. Lengkapi data pada halaman Profil terlebih dahulu.';
            $hasil['saranKonsumsi'][]  = 'Buka menu Profil, isi jenis kelamin, usia, berat badan, tinggi badan, dan tingkat aktivitas, lalu simpan.';
            $hasil['saranGayaHidup'][] = 'Sambil menunggu, usahakan makan teratur, minum air putih yang cukup, dan tidur 7–9 jam per malam.';
            return $hasil;
        }

        $rasio        = $kaloriMasuk / $tdee;
        $persen       = (int) round($rasio * 100);
        $sisa         = $tdee - $kaloriMasuk;
        $batasMinimal = $harapan * 0.85;

        if ($rasio > 1.10) {
            $kondisi = 'lebih';
        } elseif ($rasio >= $batasMinimal) {
            $kondisi = 'sesuai';
        } else {
            $kondisi = 'kurang';
        }

        // ---------- Acuan harian (berdasarkan TDEE, berat badan, aktivitas) ----------
        $karboBawah = ($tdee * 0.45) / 4;
        $karboAtas  = ($tdee * 0.65) / 4;
        $lemakBawah = ($tdee * 0.20) / 9;
        $lemakAtas  = ($tdee * 0.35) / 9;

        $perKgAktivitas = [
            'sedentary' => [0.8, 1.0],
            'light'     => [0.8, 1.2],
            'moderate'  => [1.0, 1.4],
            'active'    => [1.2, 1.6],
        ];
        $perKg = $perKgAktivitas[$aktivitas] ?? [0.8, 1.2];

        if ($berat > 0) {
            $proteinBawah = $berat * $perKg[0];
            $proteinAtas  = $berat * $perKg[1];
        } else {
            $proteinBawah = ($tdee * 0.10) / 4;
            $proteinAtas  = ($tdee * 0.20) / 4;
        }
        $proteinBawah = max($proteinBawah, ($tdee * 0.10) / 4);
        $proteinAtas  = min($proteinAtas, ($tdee * 0.35) / 4);
        if ($proteinAtas < $proteinBawah) {
            $proteinAtas = $proteinBawah;
        }

        $sKarbo   = $this->nilaiStatus($karbo, $karboBawah, $karboAtas, $harapan);
        $sProtein = $this->nilaiStatus($protein, $proteinBawah, $proteinAtas, $harapan);
        $sLemak   = $this->nilaiStatus($lemak, $lemakBawah, $lemakAtas, $harapan);

        $lebihList  = [];
        $kurangList = [];
        foreach ([['karbohidrat', $sKarbo], ['protein', $sProtein], ['lemak', $sLemak]] as $pasangan) {
            if ($pasangan[1][2] === 'lebih') {
                $lebihList[] = $pasangan[0];
            }
            if ($pasangan[1][2] === 'kurang') {
                $kurangList[] = $pasangan[0];
            }
        }

        if (!empty($lebihList)) {
            $kalimatKomposisi = 'Perhatikan ' . $this->gabung($lebihList) . ' yang sudah melebihi acuan harian.';
        } elseif (!empty($kurangList)) {
            $kalimatKomposisi = 'Perhatikan ' . $this->gabung($kurangList) . ' yang masih kurang dari acuan harian.';
        } elseif ($harapan >= 0.90) {
            $kalimatKomposisi = 'Komposisi karbohidrat, protein, dan lemak sudah berada dalam rentang acuan.';
        } else {
            $kalimatKomposisi = 'Komposisi karbohidrat, protein, dan lemak sejauh ini masih dalam batas wajar untuk jam ini.';
        }

        // ---------- Status dan refleksi ----------
        $awal = 'Sampai pukul ' . $jamLabel . ', ';

        if ($kondisi === 'lebih') {
            $hasil['statusBadge'] = 'Melebihi Target (+' . $this->angka($kaloriMasuk - $tdee) . ' Kkal)';
            $hasil['statusClass'] = 'bg-danger-subtle text-danger';
            $refleksi = $awal . 'kalori masuk ' . $this->angka($kaloriMasuk) . ' Kkal sudah melewati target TDEE ' . $this->angka($tdee)
                . ' Kkal (' . $persen . '% dari target, lebih ' . $this->angka($kaloriMasuk - $tdee) . ' Kkal). '
                . 'Satu hari yang sedikit melebihi target bukan masalah besar; yang terpenting adalah keseimbangan dalam beberapa hari.';
        } elseif ($kondisi === 'sesuai') {
            $hasil['statusBadge'] = $hariSelesai ? 'Sesuai Target' : 'Sesuai Perkembangan Hari Ini';
            $hasil['statusClass'] = 'bg-success-subtle text-success';
            $refleksi = $awal . 'kalori masuk ' . $this->angka($kaloriMasuk) . ' Kkal (' . $persen . '% dari TDEE ' . $this->angka($tdee) . ' Kkal). '
                . ($hariSelesai
                    ? 'Asupan energi hari ini sudah sesuai dengan kebutuhan Anda.'
                    : 'Perkembangannya sesuai untuk jam ini, dengan sisa ' . $this->angka(max(0, $sisa)) . ' Kkal untuk waktu makan berikutnya.');
        } else {
            if ($bmr > 0 && $kaloriMasuk < $bmr && $jam >= 19) {
                $hasil['statusBadge'] = 'Di Bawah BMR (' . $this->angka($bmr) . ' Kkal)';
                $hasil['statusClass'] = 'bg-warning-subtle text-warning-emphasis';
                $refleksi = $awal . 'kalori masuk ' . $this->angka($kaloriMasuk) . ' Kkal masih di bawah BMR Anda (' . $this->angka($bmr)
                    . ' Kkal), yaitu energi minimum untuk fungsi dasar tubuh. Asupan yang terus di bawah BMR dapat membuat tubuh cepat lelah dan sulit berkonsentrasi.';
            } else {
                $hasil['statusBadge'] = 'Masih Kurang dari Perkiraan';
                $hasil['statusClass'] = 'bg-info-subtle text-info-emphasis';
                $refleksi = $awal . 'kalori masuk ' . $this->angka($kaloriMasuk) . ' Kkal (' . $persen . '% dari TDEE) masih di bawah perkiraan untuk jam ini. '
                    . 'Masih tersisa ' . $this->angka(max(0, $sisa)) . ' Kkal dari target TDEE ' . $this->angka($tdee) . ' Kkal.';
            }
        }
        $hasil['refleksiHarian'] = $refleksi . ' ' . $kalimatKomposisi;

        // ---------- Tabel target hari ini ----------
        if ($kondisi === 'lebih') {
            $labelKalori = 'Melebihi target';
            $kelasKalori = 'bg-danger-subtle text-danger';
        } elseif ($kondisi === 'sesuai') {
            $labelKalori = 'Sesuai';
            $kelasKalori = 'bg-success-subtle text-success';
        } elseif ($harapan < 0.90) {
            $labelKalori = 'Belum tercapai';
            $kelasKalori = 'bg-secondary-subtle text-secondary';
        } else {
            $labelKalori = 'Masih kurang';
            $kelasKalori = 'bg-warning-subtle text-warning-emphasis';
        }

        $hasil['targetHarian'] = [
            [
                'nama'   => 'Kalori',
                'nilai'  => $this->angka($kaloriMasuk) . ' Kkal',
                'acuan'  => 'Target ' . $this->angka($tdee) . ' Kkal',
                'status' => $labelKalori,
                'kelas'  => $kelasKalori,
            ],
            [
                'nama'   => 'Karbohidrat',
                'nilai'  => $this->angka($karbo, 1) . ' g',
                'acuan'  => $this->angka($karboBawah) . '–' . $this->angka($karboAtas) . ' g',
                'status' => $sKarbo[0],
                'kelas'  => $sKarbo[1],
            ],
            [
                'nama'   => 'Protein',
                'nilai'  => $this->angka($protein, 1) . ' g',
                'acuan'  => $this->angka($proteinBawah) . '–' . $this->angka($proteinAtas) . ' g',
                'status' => $sProtein[0],
                'kelas'  => $sProtein[1],
            ],
            [
                'nama'   => 'Lemak',
                'nilai'  => $this->angka($lemak, 1) . ' g',
                'acuan'  => $this->angka($lemakBawah) . '–' . $this->angka($lemakAtas) . ' g',
                'status' => $sLemak[0],
                'kelas'  => $sLemak[1],
            ],
        ];

        $formatAngka = fn(float $nilai, int $desimal = 0): string => $this->angka($nilai, $desimal);

        $hasil['saranKonsumsi'] = $this->saranKonsumsi->buat(
            $kondisi,
            $tdee,
            $kaloriMasuk,
            $sisa,
            $karbo,
            $karboBawah,
            $karboAtas,
            $protein,
            $proteinBawah,
            $proteinAtas,
            $lemak,
            $lemakBawah,
            $lemakAtas,
            $berat,
            $harapan,
            $jam,
            $hariSelesai,
            $formatAngka
        );

        $hasil['saranGayaHidup'] = $this->saranGayaHidup->buat(
            $kondisi,
            $aktivitas,
            $berat,
            $jam,
            $formatAngka
        );

        return $hasil;
    }
}