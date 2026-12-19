<?php

namespace App\Models;

use CodeIgniter\Model;

class LogMakananModel extends Model
{
    protected $table         = 'log_makanan';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'user_id',
        'makanan_id',
        'nama_makanan_snapshot',
        'kelompok_snapshot',
        'porsi_label_snapshot',
        'jumlah_porsi',
        'total_kalori',
        'total_karbo',
        'total_protein',
        'total_lemak',
        'tanggal',
    ];

    public function getRekapHarian(int $userId, string $tanggal): array
    {
        $row = $this->select('
                COALESCE(SUM(total_kalori), 0) AS kal,
                COALESCE(SUM(total_karbo), 0) AS karbo,
                COALESCE(SUM(total_protein), 0) AS protein,
                COALESCE(SUM(total_lemak), 0) AS lemak
            ')
            ->where('user_id', $userId)
            ->where('tanggal', $tanggal)
            ->first();

        return $row ?? ['kal' => 0, 'karbo' => 0, 'protein' => 0, 'lemak' => 0];
    }

    public function getLogHarian(int $userId, string $tanggal): array
    {
        return $this->select('
                log_makanan.id,
                COALESCE(NULLIF(log_makanan.nama_makanan_snapshot, \'\'), makanan_tkpi.nama_makanan, \'Makanan terhapus\') AS nama_makanan,
                COALESCE(NULLIF(log_makanan.porsi_label_snapshot, \'\'), makanan_tkpi.porsi_label, \'\') AS porsi_label,
                log_makanan.jumlah_porsi,
                log_makanan.total_kalori,
                log_makanan.total_karbo,
                log_makanan.total_protein,
                log_makanan.total_lemak
            ')
            ->join('makanan_tkpi', 'makanan_tkpi.id = log_makanan.makanan_id', 'left')
            ->where('log_makanan.user_id', $userId)
            ->where('log_makanan.tanggal', $tanggal)
            ->orderBy('log_makanan.id', 'DESC')
            ->findAll();
    }
}