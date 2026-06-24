<?php

namespace App;

class SessionHelper
{
    public function destroySessionData(array &$session): void
    {
        $session = [];
    }

    public function setResetUser(array &$session, string $username): void
    {
        $session['reset_user'] = $username;
    }

    public function hasResetUser(array $session): bool
    {
        return isset($session['reset_user']);
    }

    public function getResetUser(array $session): ?string
    {
        return $session['reset_user'] ?? null;
    }

    public function clearResetUser(array &$session): void
    {
        unset($session['reset_user']);
    }

    public function setError(array &$session, string $message): void
    {
        $session['error'] = $message;
    }

    public function setSuccess(array &$session, string $message): void
    {
        $session['success'] = $message;
    }

    public function getError(array $session): ?string
    {
        return $session['error'] ?? null;
    }

    public function getSuccess(array $session): ?string
    {
        return $session['success'] ?? null;
    }

    public function clearFlashMessages(array &$session): void
    {
        unset($session['error'], $session['success']);
    }
}
