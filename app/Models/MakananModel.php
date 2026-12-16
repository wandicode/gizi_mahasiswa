<?php

namespace App\Models;

use App\Controllers\Makanan\MakananDefaultGuard;
use CodeIgniter\Model;

class MakananModel extends Model
{
    public const KELOMPOK = [
        'pokok'   => 'Bahan Makanan Pokok',
        'lauk'    => 'Lauk',
        'minuman' => 'Minuman',
        'cemilan' => 'Cemilan',
    ];

    protected $table         = 'makanan_tkpi';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'user_id', 'nama_makanan', 'kelompok', 'porsi_label', 'kalori',
        'karbo_g', 'protein_g', 'lemak_g'
    ];

    public function kelompokkanDanUrutkan(array $daftarMakanan): array
    {
        $hasil = [];
        foreach (array_keys(self::KELOMPOK) as $kunci) {
            $hasil[$kunci] = [];
        }

        foreach ($daftarMakanan as $item) {
            $nama = (string) ($item['nama_makanan'] ?? '');
            $kelompok = (string) ($item['kelompok'] ?? 'lauk');

            if (MakananDefaultGuard::isDefault($nama)) {
                $defaultKelompok = MakananDefaultGuard::defaultKelompok($nama);
                if ($defaultKelompok !== null) {
                    $kelompok = $defaultKelompok;
                    $item['kelompok'] = $defaultKelompok;
                }
            }

            if (!array_key_exists($kelompok, $hasil)) {
                $kelompok = 'lauk';
            }

            $hasil[$kelompok][] = $item;
        }

        foreach ($hasil as $kunci => $items) {
            $hasil[$kunci] = MakananDefaultGuard::sortByDefaultFirst($items);
        }

        return $hasil;
    }
}