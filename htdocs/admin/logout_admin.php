<?php
include '../config/session_config.php';
// Proper session destroy with cookie cleanup
destroy_session();
header("Location: login_admin.php");
exit;
?>

