<?php
/**
 * IncidentEye - Logout Handler
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';

$auth = new Auth($conn);
$auth->logout();

// Redirect to login
redirect(APP_URL . '/login.php');
?>
