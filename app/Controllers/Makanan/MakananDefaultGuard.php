<?php

namespace App\Controllers\Makanan;

class MakananDefaultGuard
{
    public static function isDefault(string $namaMakanan): bool
    {
        $defaultNames = [
            'nasi putih',
            'telur ayam rebus',
            'tempe goreng',
            'ayam goreng dada',
            'mie instan rebus',
            'pisang ambon',
        ];

        return in_array(mb_strtolower(trim($namaMakanan)), $defaultNames, true);
    }
}