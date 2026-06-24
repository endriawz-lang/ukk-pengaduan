<?php
/**
 * Authentication helper functions.
 * Centralizes session checks for student and admin roles.
 */

/**
 * Require student login. Redirects to login page if not authenticated.
 *
 * @param string $redirect Relative URL to redirect to on failure
 */
function require_student_auth($redirect = '../login.php') {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (!isset($_SESSION['status']) || $_SESSION['status'] !== "login") {
        header("Location: $redirect");
        exit();
    }

    if (!isset($_SESSION['nis'])) {
        header("Location: $redirect");
        exit();
    }
}

/**
 * Require admin login. Redirects to admin login page if not authenticated.
 *
 * @param string $redirect Relative URL to redirect to on failure
 */
function require_admin_auth($redirect = 'login_admin.php') {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (!isset($_SESSION['status']) || $_SESSION['status'] !== 'login' || !isset($_SESSION['admin_role'])) {
        if (function_exists('destroy_session')) {
            destroy_session();
        } else {
            session_unset();
            session_destroy();
        }
        header("Location: $redirect");
        exit();
    }
}

/**
 * Check if a student is currently logged in (without redirecting).
 *
 * @return bool
 */
function is_student_logged_in() {
    return isset($_SESSION['status']) && $_SESSION['status'] === "login" && isset($_SESSION['nis']);
}

/**
 * Check if an admin is currently logged in (without redirecting).
 *
 * @return bool
 */
function is_admin_logged_in() {
    return isset($_SESSION['status']) && $_SESSION['status'] === 'login' && isset($_SESSION['admin_role']);
}
?>
