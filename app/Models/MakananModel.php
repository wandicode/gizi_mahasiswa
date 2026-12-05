<?php

namespace App\Models;

use CodeIgniter\Model;

class MakananModel extends Model
{
    protected $table         = 'makanan_tkpi';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'user_id', 'nama_makanan', 'porsi_label', 'kalori',
        'karbo_g', 'protein_g', 'lemak_g'
    ];
}