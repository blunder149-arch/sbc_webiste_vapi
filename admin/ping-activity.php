<?php
require_once 'auth.php';

if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    // Check if session already timed out before updating
    $inactive_timeout = 1800; // 30 minutes
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $inactive_timeout)) {
        destroy_admin_session();
        http_response_code(401);
        header('Content-Type: application/json');
        echo json_encode(['status' => 'expired', 'redirect' => 'login?sec_err=timeout']);
        exit;
    }

    // Refresh last activity timestamp on genuine user interaction
    $_SESSION['last_activity'] = time();
    header('Content-Type: application/json');
    echo json_encode(['status' => 'active', 'timestamp' => $_SESSION['last_activity']]);
} else {
    http_response_code(401);
    header('Content-Type: application/json');
    echo json_encode(['status' => 'expired', 'redirect' => 'login?sec_err=timeout']);
}
?>
