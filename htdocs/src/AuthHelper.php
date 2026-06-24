<?php

namespace App;

class AuthHelper
{
    public function verifyStudentPassword(string $inputPassword, string $hashedPassword): bool
    {
        return password_verify($inputPassword, $hashedPassword);
    }

    public function verifyAdminPassword(string $inputPassword, string $storedPassword): bool
    {
        return $inputPassword === $storedPassword;
    }

    public function hashPassword(string $password): string
    {
        return password_hash($password, PASSWORD_DEFAULT);
    }

    public function isStudentLoggedIn(array $session): bool
    {
        return isset($session['status'])
            && $session['status'] === 'login'
            && isset($session['nis']);
    }

    public function isAdminLoggedIn(array $session): bool
    {
        return isset($session['status'])
            && $session['status'] === 'login'
            && isset($session['admin_role'])
            && $session['admin_role'] === true;
    }

    public function buildStudentSession(array $userData): array
    {
        return [
            'nis'      => $userData['nis'],
            'nama'     => $userData['nama'],
            'kelas'    => $userData['kelas'],
            'username' => $userData['username'],
            'status'   => 'login',
        ];
    }

    public function buildAdminSession(array $adminData): array
    {
        return [
            'status'         => 'login',
            'admin_username' => $adminData['username'],
            'admin_role'     => true,
        ];
    }
}
