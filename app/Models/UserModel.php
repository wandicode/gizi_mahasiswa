<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table         = 'users';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'nama', 'nim', 'password', 'jenis_kelamin',
        'usia', 'berat_kg', 'tinggi_cm', 'aktivitas',
        'bmr', 'tdee'
    ];
}