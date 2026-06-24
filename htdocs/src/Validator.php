<?php

namespace App;

class Validator
{
    private const ALLOWED_IMAGE_EXTENSIONS = ['jpg', 'jpeg', 'png', 'gif'];
    private const MAX_FILE_SIZE = 5 * 1024 * 1024; // 5MB

    public function validateLoginInput(string $username, string $password): ?string
    {
        if (empty($username) || empty($password)) {
            return 'empty_fields';
        }
        return null;
    }

    public function validateRegistrationInput(
        string $nis,
        string $nama,
        string $kelas,
        string $username,
        string $password,
        string $konfirmasiPassword
    ): ?string {
        if (empty($nis) || empty($nama) || empty($kelas) || empty($username) || empty($password)) {
            return 'empty_fields';
        }

        if ($password !== $konfirmasiPassword) {
            return 'password_mismatch';
        }

        return null;
    }

    public function validateResetPasswordInput(string $password, string $confirm): ?string
    {
        if ($password !== $confirm) {
            return 'password_mismatch';
        }
        return null;
    }

    public function validateReportInput(
        string $nis,
        int $idKategoriLaporan,
        int $idKategoriPrasarana,
        string $isiAspirasi,
        string $tanggalAspirasi
    ): ?string {
        if (empty($nis) || empty($idKategoriLaporan) || empty($idKategoriPrasarana)
            || empty($isiAspirasi) || empty($tanggalAspirasi)) {
            return 'empty_fields';
        }
        return null;
    }

    public function validateReportCategory(int $idKategoriLaporan, ?int $idSarana, string $saranaText): ?string
    {
        if ($idKategoriLaporan == 1 || $idKategoriLaporan == 3) {
            if ($idSarana === null || $idSarana <= 0) {
                return 'empty_fields';
            }
        } elseif ($idKategoriLaporan == 2) {
            if (empty($saranaText)) {
                return 'empty_fields';
            }
        } else {
            return 'empty_fields';
        }
        return null;
    }

    public function validateFileExtension(string $filename): bool
    {
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        return in_array($ext, self::ALLOWED_IMAGE_EXTENSIONS);
    }

    public function validateFileSize(int $size): bool
    {
        return $size <= self::MAX_FILE_SIZE;
    }

    public function validateSaranaInput(
        int $idKategori,
        string $prasarana,
        string $jenisSarana,
        int $jumlahBaik,
        int $jumlahRusakRingan,
        int $jumlahRusakBerat
    ): bool {
        return $idKategori > 0
            && $prasarana !== ''
            && $jenisSarana !== ''
            && $jumlahBaik >= 0
            && $jumlahRusakRingan >= 0
            && $jumlahRusakBerat >= 0;
    }

    public function validateSaranaEditInput(
        int $idSarana,
        int $jumlahBaik,
        int $jumlahRusakRingan,
        int $jumlahRusakBerat
    ): bool {
        return $idSarana > 0
            && $jumlahBaik >= 0
            && $jumlahRusakRingan >= 0
            && $jumlahRusakBerat >= 0;
    }

    public function getAllowedImageExtensions(): array
    {
        return self::ALLOWED_IMAGE_EXTENSIONS;
    }

    public function getMaxFileSize(): int
    {
        return self::MAX_FILE_SIZE;
    }
}
