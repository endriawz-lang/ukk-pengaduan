<?php

namespace Tests;

use App\AuthHelper;
use PHPUnit\Framework\TestCase;

class AuthHelperTest extends TestCase
{
    private AuthHelper $auth;

    protected function setUp(): void
    {
        $this->auth = new AuthHelper();
    }

    // --- Student Password Verification ---

    public function testVerifyStudentPasswordCorrect(): void
    {
        $hash = password_hash('secret123', PASSWORD_DEFAULT);
        $this->assertTrue($this->auth->verifyStudentPassword('secret123', $hash));
    }

    public function testVerifyStudentPasswordIncorrect(): void
    {
        $hash = password_hash('secret123', PASSWORD_DEFAULT);
        $this->assertFalse($this->auth->verifyStudentPassword('wrong', $hash));
    }

    public function testVerifyStudentPasswordEmpty(): void
    {
        $hash = password_hash('secret123', PASSWORD_DEFAULT);
        $this->assertFalse($this->auth->verifyStudentPassword('', $hash));
    }

    // --- Admin Password Verification (plaintext comparison) ---

    public function testVerifyAdminPasswordCorrect(): void
    {
        $this->assertTrue($this->auth->verifyAdminPassword('admin123', 'admin123'));
    }

    public function testVerifyAdminPasswordIncorrect(): void
    {
        $this->assertFalse($this->auth->verifyAdminPassword('admin123', 'wrong'));
    }

    public function testVerifyAdminPasswordCaseSensitive(): void
    {
        $this->assertFalse($this->auth->verifyAdminPassword('Admin123', 'admin123'));
    }

    // --- Hash Password ---

    public function testHashPasswordProducesVerifiableHash(): void
    {
        $hash = $this->auth->hashPassword('mypassword');
        $this->assertTrue(password_verify('mypassword', $hash));
    }

    public function testHashPasswordProducesDifferentHashesForSameInput(): void
    {
        $hash1 = $this->auth->hashPassword('mypassword');
        $hash2 = $this->auth->hashPassword('mypassword');
        $this->assertNotEquals($hash1, $hash2);
    }

    // --- Student Login Check ---

    public function testIsStudentLoggedInWithValidSession(): void
    {
        $session = ['status' => 'login', 'nis' => '12345', 'nama' => 'Test'];
        $this->assertTrue($this->auth->isStudentLoggedIn($session));
    }

    public function testIsStudentLoggedInWithMissingStatus(): void
    {
        $session = ['nis' => '12345'];
        $this->assertFalse($this->auth->isStudentLoggedIn($session));
    }

    public function testIsStudentLoggedInWithWrongStatus(): void
    {
        $session = ['status' => 'logout', 'nis' => '12345'];
        $this->assertFalse($this->auth->isStudentLoggedIn($session));
    }

    public function testIsStudentLoggedInWithMissingNis(): void
    {
        $session = ['status' => 'login'];
        $this->assertFalse($this->auth->isStudentLoggedIn($session));
    }

    public function testIsStudentLoggedInWithEmptySession(): void
    {
        $this->assertFalse($this->auth->isStudentLoggedIn([]));
    }

    // --- Admin Login Check ---

    public function testIsAdminLoggedInWithValidSession(): void
    {
        $session = ['status' => 'login', 'admin_role' => true, 'admin_username' => 'admin'];
        $this->assertTrue($this->auth->isAdminLoggedIn($session));
    }

    public function testIsAdminLoggedInWithMissingAdminRole(): void
    {
        $session = ['status' => 'login'];
        $this->assertFalse($this->auth->isAdminLoggedIn($session));
    }

    public function testIsAdminLoggedInWithFalseAdminRole(): void
    {
        $session = ['status' => 'login', 'admin_role' => false];
        $this->assertFalse($this->auth->isAdminLoggedIn($session));
    }

    public function testIsAdminLoggedInWithStudentSession(): void
    {
        $session = ['status' => 'login', 'nis' => '12345'];
        $this->assertFalse($this->auth->isAdminLoggedIn($session));
    }

    // --- Build Student Session ---

    public function testBuildStudentSessionStructure(): void
    {
        $userData = [
            'nis'      => '12345',
            'nama'     => 'Budi Santoso',
            'kelas'    => 'XII-RPL-1',
            'username' => 'budi123',
            'password' => 'hashed',
        ];

        $session = $this->auth->buildStudentSession($userData);

        $this->assertEquals('12345', $session['nis']);
        $this->assertEquals('Budi Santoso', $session['nama']);
        $this->assertEquals('XII-RPL-1', $session['kelas']);
        $this->assertEquals('budi123', $session['username']);
        $this->assertEquals('login', $session['status']);
        $this->assertArrayNotHasKey('password', $session);
    }

    // --- Build Admin Session ---

    public function testBuildAdminSessionStructure(): void
    {
        $adminData = ['username' => 'admin', 'password' => 'secret'];
        $session = $this->auth->buildAdminSession($adminData);

        $this->assertEquals('login', $session['status']);
        $this->assertEquals('admin', $session['admin_username']);
        $this->assertTrue($session['admin_role']);
        $this->assertArrayNotHasKey('password', $session);
    }
}
