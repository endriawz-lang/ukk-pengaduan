<?php
/**
 * Login processing helper.
 * Centralizes the shared login flow (validate inputs, query DB, verify password).
 */

/**
 * Process a login attempt against a given database table.
 *
 * @param mysqli $conn           Database connection
 * @param string $table          Table name to query (e.g. 'siswa', 'admin')
 * @param string $username_field Column name for the username (e.g. 'username')
 * @param string $username       Submitted username value
 * @param string $password       Submitted password value
 * @param string $redirect_error Base URL for error redirects (e.g. 'login.php')
 * @param bool   $use_password_hash Whether to use password_verify() (true) or plain comparison (false)
 * @return array|null            Associative row data on success, or null (function exits on failure)
 */
function process_login($conn, $table, $username_field, $username, $password, $redirect_error, $use_password_hash = true) {
    // Validate empty fields
    if (empty($username) || empty($password)) {
        header("Location: {$redirect_error}?error=3");
        exit();
    }

    // Escape and query
    $safe_username = mysqli_real_escape_string($conn, $username);
    $query = mysqli_query($conn, "SELECT * FROM $table WHERE $username_field='$safe_username'");

    if (!$query) {
        die("Query Error: " . mysqli_error($conn));
    }

    if (mysqli_num_rows($query) > 0) {
        $data = mysqli_fetch_assoc($query);

        // Verify password
        $password_valid = $use_password_hash
            ? password_verify($password, $data['password'])
            : ($data['password'] === $password);

        if ($password_valid) {
            return $data;
        } else {
            header("Location: {$redirect_error}?error=2");
            exit();
        }
    } else {
        header("Location: {$redirect_error}?error=1");
        exit();
    }
}
?>
