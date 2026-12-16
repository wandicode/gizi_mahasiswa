<?php

namespace App\Controllers\Panduan;

class SaranKonsumsi
{
    /**
     * @param callable(float, int=): string $angka
     */
    public function buat(
        string $kondisi,
        float $tdee,
        float $kaloriMasuk,
        float $sisa,
        float $karbo,
        float $karboBawah,
        float $karboAtas,
        float $protein,
        float $proteinBawah,
        float $proteinAtas,
        float $lemak,
        float $lemakBawah,
        float $lemakAtas,
        float $berat,
        float $harapan,
        int $jam,
        bool $hariSelesai,
        callable $angka
    ): array {
        $saran = [];

        if ($kondisi === 'kurang') {
            $saran[] = 'Sisa kebutuhan energi hari ini sekitar ' . $angka(max(0, $sisa)) . ' Kkal. Penuhi dengan '
                . $this->saranSisaEnergi($sisa) . '.'
                . ($hariSelesai ? ' Karena sudah larut, pilih porsi ringan yang bergizi dan beri jeda dari waktu tidur.' : '');
        } elseif ($kondisi === 'lebih') {
            $saran[] = 'Kalori melebihi target sekitar ' . $angka($kaloriMasuk - $tdee) . ' Kkal. Tidak perlu melewatkan waktu makan berikutnya sebagai pengganti; '
                . 'cukup pilih porsi lebih ringan, perbanyak sayur dan air putih, serta kurangi gorengan dan minuman manis.';
        } else {
            $saran[] = $hariSelesai
                ? 'Asupan energi hari ini sudah sesuai target; pertahankan pola makan teratur seperti ini.'
                : 'Energi sejauh ini sesuai perkiraan. Sisa sekitar ' . $angka(max(0, $sisa)) . ' Kkal cukup untuk '
                    . $this->saranSisaEnergi($sisa) . ' agar mencapai target hari ini.';
        }

        $teksBerat = ($berat > 0) ? ', untuk berat badan ' . $angka($berat) . ' kg' : '';
        $acuanProtein = $angka($proteinBawah) . '–' . $angka($proteinAtas) . ' g';
        if ($protein > $proteinAtas) {
            $saran[] = 'Protein ' . $angka($protein, 1) . ' g sudah di atas acuan harian (' . $acuanProtein . $teksBerat
                . '): tidak perlu tambahan lauk berprotein, dan pastikan cukup minum air putih.';
        } elseif ($protein < $proteinBawah) {
            $kurang = (float) ceil($proteinBawah - $protein);
            $saran[] = 'Protein ' . $angka($protein, 1) . ' g, acuan hari ini ' . $acuanProtein . $teksBerat
                . '. Masih perlu ±' . $angka($kurang) . ' g lagi: ' . $this->saranSumberProtein($kurang) . '.';
        } else {
            $saran[] = 'Protein ' . $angka($protein, 1) . ' g sudah mencukupi (acuan ' . $acuanProtein . $teksBerat . ').';
        }

        $acuanKarbo = $angka($karboBawah) . '–' . $angka($karboAtas) . ' g';
        if ($karbo > $karboAtas) {
            $saran[] = 'Karbohidrat ' . $angka($karbo, 1) . ' g melebihi acuan (' . $acuanKarbo
                . '): kurangi porsi nasi, mi, atau minuman manis, lalu ganti sebagian dengan sayur dan lauk berprotein.';
        } elseif ($karbo < $karboBawah) {
            $saran[] = 'Karbohidrat ' . $angka($karbo, 1) . ' g, acuan ' . $acuanKarbo . '. '
                . ($harapan < 0.90 ? 'Rencanakan' : 'Tambahkan')
                . ' sumber karbohidrat seperti nasi (±40 g per centong), ubi, atau roti agar energi lebih stabil.';
        } else {
            $saran[] = 'Karbohidrat ' . $angka($karbo, 1) . ' g berada dalam rentang acuan (' . $acuanKarbo . ').';
        }

        $acuanLemak = $angka($lemakBawah) . '–' . $angka($lemakAtas) . ' g';
        if ($lemak > $lemakAtas) {
            $saran[] = 'Lemak ' . $angka($lemak, 1) . ' g melebihi acuan (maksimal ±' . $angka($lemakAtas)
                . ' g): kurangi gorengan, santan kental, dan makanan berminyak; pilih cara masak rebus, kukus, atau panggang.';
        } elseif ($lemak < $lemakBawah && $jam >= 19) {
            $saran[] = 'Lemak ' . $angka($lemak, 1) . ' g masih rendah (acuan ' . $acuanLemak
                . '): tambahkan sumber lemak sehat dalam porsi wajar, misalnya ikan, telur, atau kacang.';
        }

        $saran[] = 'Aplikasi ini belum menghitung serat, vitamin, dan mineral. Pada setiap makan utama, usahakan separuh piring berisi sayur dan buah, '
            . 'dan separuh lainnya makanan pokok dan lauk (pedoman Isi Piringku).';

        return $saran;
    }

    private function saranSisaEnergi(float $sisa): string
    {
        if ($sisa >= 700) {
            return 'sekitar 1–2 kali makan utama lagi (±400–600 Kkal per makan)';
        }
        if ($sisa >= 350) {
            return 'satu kali makan utama';
        }
        if ($sisa >= 150) {
            return 'satu makan ringan atau camilan sehat (±150–250 Kkal)';
        }
        return 'air putih atau camilan kecil seperti buah';
    }

    private function saranSumberProtein(float $kurang): string
    {
        if ($kurang <= 8) {
            return '1–2 potong tempe goreng (±6 g protein per potong)';
        }
        if ($kurang <= 25) {
            return '1 potong ayam atau ikan bakar (±20–24 g) atau 3 butir telur rebus (±19 g)';
        }
        return '2 porsi lauk berprotein, misalnya ayam atau ikan bakar ditambah telur rebus atau tempe';
    }
}