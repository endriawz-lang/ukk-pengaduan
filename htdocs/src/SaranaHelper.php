<?php

namespace App;

class SaranaHelper
{
    private const PAGE_MAP = [
        1 => 'sarana_kelas',
        2 => 'sarana_perpustakaan',
        3 => 'sarana_labkomputer',
        4 => 'sarana_lapangan',
        5 => 'sarana_toilet',
    ];

    public function getRedirectPage(int $idKategori): string
    {
        return self::PAGE_MAP[$idKategori] ?? 'sarana_kelas';
    }

    public function getPageMap(): array
    {
        return self::PAGE_MAP;
    }

    public function buildRedirectUrl(int $idKategori, string $basePath = '/pengaduan-sarana/admin/index.php'): string
    {
        $page = $this->getRedirectPage($idKategori);
        return "$basePath?page=$page";
    }

    public function calculateTotal(int $jumlahBaik, int $jumlahRusakRingan, int $jumlahRusakBerat): int
    {
        return $jumlahBaik + $jumlahRusakRingan + $jumlahRusakBerat;
    }

    public function calculateDamagePercentage(int $jumlahRusakRingan, int $jumlahRusakBerat, int $total): float
    {
        if ($total <= 0) {
            return 0.0;
        }
        return round(($jumlahRusakRingan + $jumlahRusakBerat) / $total * 100, 2);
    }

    public function adjustAfterDamageReport(
        int $jumlahBaik,
        int $jumlahRusakRingan,
        int $jumlahRusakBerat,
        string $kondisi
    ): array {
        if ($kondisi === 'Rusak Ringan') {
            return [
                'jumlah_baik'          => max($jumlahBaik - 1, 0),
                'jumlah_rusak_ringan'  => $jumlahRusakRingan + 1,
                'jumlah_rusak_berat'   => $jumlahRusakBerat,
            ];
        }
        if ($kondisi === 'Rusak Berat') {
            return [
                'jumlah_baik'          => max($jumlahBaik - 1, 0),
                'jumlah_rusak_ringan'  => $jumlahRusakRingan,
                'jumlah_rusak_berat'   => $jumlahRusakBerat + 1,
            ];
        }
        return [
            'jumlah_baik'          => $jumlahBaik,
            'jumlah_rusak_ringan'  => $jumlahRusakRingan,
            'jumlah_rusak_berat'   => $jumlahRusakBerat,
        ];
    }
}
