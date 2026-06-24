<?php

namespace Tests;

use App\SessionHelper;
use PHPUnit\Framework\TestCase;

class SessionHelperTest extends TestCase
{
    private SessionHelper $helper;

    protected function setUp(): void
    {
        $this->helper = new SessionHelper();
    }

    // --- Destroy Session Data ---

    public function testDestroySessionDataClearsArray(): void
    {
        $session = ['status' => 'login', 'nis' => '12345'];
        $this->helper->destroySessionData($session);
        $this->assertEmpty($session);
    }

    // --- Reset User ---

    public function testSetResetUser(): void
    {
        $session = [];
        $this->helper->setResetUser($session, 'john123');
        $this->assertEquals('john123', $session['reset_user']);
    }

    public function testHasResetUserTrue(): void
    {
        $session = ['reset_user' => 'john123'];
        $this->assertTrue($this->helper->hasResetUser($session));
    }

    public function testHasResetUserFalse(): void
    {
        $session = [];
        $this->assertFalse($this->helper->hasResetUser($session));
    }

    public function testGetResetUser(): void
    {
        $session = ['reset_user' => 'john123'];
        $this->assertEquals('john123', $this->helper->getResetUser($session));
    }

    public function testGetResetUserReturnsNullWhenMissing(): void
    {
        $session = [];
        $this->assertNull($this->helper->getResetUser($session));
    }

    public function testClearResetUser(): void
    {
        $session = ['reset_user' => 'john123', 'other' => 'data'];
        $this->helper->clearResetUser($session);
        $this->assertArrayNotHasKey('reset_user', $session);
        $this->assertArrayHasKey('other', $session);
    }

    // --- Error Messages ---

    public function testSetError(): void
    {
        $session = [];
        $this->helper->setError($session, 'Something went wrong');
        $this->assertEquals('Something went wrong', $session['error']);
    }

    public function testGetError(): void
    {
        $session = ['error' => 'Bad input'];
        $this->assertEquals('Bad input', $this->helper->getError($session));
    }

    public function testGetErrorReturnsNullWhenMissing(): void
    {
        $this->assertNull($this->helper->getError([]));
    }

    // --- Success Messages ---

    public function testSetSuccess(): void
    {
        $session = [];
        $this->helper->setSuccess($session, 'Berhasil!');
        $this->assertEquals('Berhasil!', $session['success']);
    }

    public function testGetSuccess(): void
    {
        $session = ['success' => 'Done'];
        $this->assertEquals('Done', $this->helper->getSuccess($session));
    }

    public function testGetSuccessReturnsNullWhenMissing(): void
    {
        $this->assertNull($this->helper->getSuccess([]));
    }

    // --- Clear Flash Messages ---

    public function testClearFlashMessages(): void
    {
        $session = ['error' => 'err', 'success' => 'ok', 'nis' => '12345'];
        $this->helper->clearFlashMessages($session);
        $this->assertArrayNotHasKey('error', $session);
        $this->assertArrayNotHasKey('success', $session);
        $this->assertArrayHasKey('nis', $session);
    }

    public function testClearFlashMessagesOnEmptySession(): void
    {
        $session = [];
        $this->helper->clearFlashMessages($session);
        $this->assertEmpty($session);
    }
}
