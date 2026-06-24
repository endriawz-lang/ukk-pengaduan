<?php

namespace App;

class ReportHelper
{
    public function buildAspirationText(int $idKategoriLaporan, string $saranaText, string $isiAspirasi): string
    {
        if ($idKategoriLaporan == 2 && !empty($saranaText)) {
            return "[PENGAJUAN BARANG: $saranaText] " . $isiAspirasi;
        }
        return $isiAspirasi;
    }

    public function generatePhotoFilename(string $originalFilename): string
    {
        $ext = strtolower(pathinfo($originalFilename, PATHINFO_EXTENSION));
        return date('Ymd_His') . '_' . bin2hex(random_bytes(8)) . '.' . $ext;
    }

    public function determineDamageUpdateType(string $kondisi): ?string
    {
        if ($kondisi === 'Rusak Ringan') {
            return 'rusak_ringan';
        }
        if ($kondisi === 'Rusak Berat') {
            return 'rusak_berat';
        }
        return null;
    }

    public function shouldUpdateSarana(int $idKategoriLaporan): bool
    {
        return $idKategoriLaporan === 1;
    }

    public function getStatusBadgeClass(string $status): string
    {
        switch ($status) {
            case 'Selesai':
                return 'success';
            case 'Proses':
                return 'warning';
            default:
                return 'secondary';
        }
    }

    public function canCompleteReport(?string $feedback): bool
    {
        return !empty($feedback);
    }

    public function truncateText(string $text, int $maxLength): string
    {
        if (strlen($text) > $maxLength) {
            return substr($text, 0, $maxLength) . '...';
        }
        return $text;
    }
}
