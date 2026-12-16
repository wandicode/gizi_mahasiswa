<?php

namespace App\Controllers\Makanan;

class MakananDefaultGuard
{
    // HANYA 9 makanan default resmi
    public const DEFAULT_ITEMS = [
        'nasi putih'       => 'pokok',
        'ayam goreng dada' => 'lauk',
        'tempe goreng'     => 'lauk',
        'susu sapi'        => 'minuman',
        'teh manis'        => 'minuman',
        'apel'             => 'cemilan',
        'jeruk'            => 'cemilan',
        'jagung rebus'     => 'cemilan',
        'roti tawar'       => 'cemilan',
    ];

    public static function defaultNames(): array
    {
        return array_keys(self::DEFAULT_ITEMS);
    }

    public static function normalizeName(string $namaMakanan): string
    {
        return mb_strtolower(trim($namaMakanan));
    }

    public static function isDefault(string $namaMakanan): bool
    {
        return array_key_exists(self::normalizeName($namaMakanan), self::DEFAULT_ITEMS);
    }

    public static function defaultKelompok(string $namaMakanan): ?string
    {
        $normalized = self::normalizeName($namaMakanan);

        return self::DEFAULT_ITEMS[$normalized] ?? null;
    }

    public static function sortByDefaultFirst(array $items): array
    {
        $names = self::defaultNames();

        usort($items, static function (array $a, array $b) use ($names): int {
            $normA = self::normalizeName((string) ($a['nama_makanan'] ?? ''));
            $normB = self::normalizeName((string) ($b['nama_makanan'] ?? ''));

            $posA = array_search($normA, $names, true);
            $posB = array_search($normB, $names, true);

            $isDefA = $posA !== false;
            $isDefB = $posB !== false;

            // Makanan default selalu di urutan awal
            if ($isDefA && $isDefB) {
                return $posA <=> $posB;
            }
            if ($isDefA) {
                return -1;
            }
            if ($isDefB) {
                return 1;
            }

            $idA = (int) ($a['id'] ?? 0);
            $idB = (int) ($b['id'] ?? 0);

            return $idA <=> $idB;
        });

        return $items;
    }
}