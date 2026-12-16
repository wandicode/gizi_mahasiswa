<?php

namespace App\Controllers\Panduan;

class SaranGayaHidup
{
    /**
     * @param callable(float, int=): string $angka
     */
    public function buat(
        string $kondisi,
        string $aktivitas,
        float $berat,
        int $jam,
        callable $angka
    ): array {
        $gaya = [];

        if ($kondisi === 'kurang') {
            $gaya[] = 'Hindari melewatkan waktu makan saat sibuk kuliah atau mengerjakan tugas; siapkan camilan praktis seperti buah, roti, atau susu.';
        } elseif ($kondisi === 'lebih') {
            $gaya[] = 'Tambahkan gerak ringan seperti jalan santai 15–30 menit setelah makan, tanpa memaksakan diri.';
        } else {
            $gaya[] = 'Pertahankan jam makan yang teratur (3 kali makan utama dan 1–2 selingan) agar energi dan konsentrasi stabil.';
        }

        $teksAktivitas = [
            'sedentary' => 'Tingkat aktivitas Anda tercatat sangat jarang berolahraga: mulai dengan jalan kaki 15–20 menit per hari, lalu naikkan bertahap menuju 150 menit aktivitas sedang per minggu (acuan WHO).',
            'light'     => 'Aktivitas ringan Anda sudah baik: pertahankan olahraga 1–3 hari per minggu dan tambah durasinya sedikit demi sedikit.',
            'moderate'  => 'Dengan olahraga sedang, pastikan ada sumber karbohidrat dan protein dalam 1–2 jam setelah berolahraga, dan sisakan 1–2 hari istirahat per minggu.',
            'active'    => 'Dengan olahraga berat, jangan menekan asupan energi terlalu rendah; pastikan karbohidrat, protein, dan cairan cukup serta beri waktu pemulihan.',
        ];
        $gaya[] = $teksAktivitas[$aktivitas] ?? $teksAktivitas['light'];

        if ($berat > 0) {
            $liter = round(($berat * 33) / 1000, 1);
            $gelas = (int) round(($berat * 33) / 250);
            $gaya[] = 'Kebutuhan cairan Anda diperkirakan sekitar ' . $angka($liter, 1) . ' liter per hari (±' . $gelas
                . ' gelas 250 ml), lebih banyak saat cuaca panas atau setelah berolahraga; utamakan air putih.';
        } else {
            $gaya[] = 'Minum air putih sekitar 8 gelas per hari, lebih banyak saat cuaca panas atau setelah berolahraga.';
        }

        $gaya[] = 'Usahakan tidur 7–9 jam per malam dengan jam yang konsisten, karena kurang tidur dapat memengaruhi nafsu makan dan konsentrasi belajar.';

        if ($jam >= 20) {
            $gaya[] = 'Beri jeda sekitar 2–3 jam antara makan terakhir dan waktu tidur agar tidur lebih nyenyak.';
        }

        $gaya[] = 'Ingat batas harian gula, garam, dan minyak (G4-G1-L5): gula maksimal 4 sendok makan, garam 1 sendok teh, dan minyak 5 sendok makan.';

        return $gaya;
    }
}