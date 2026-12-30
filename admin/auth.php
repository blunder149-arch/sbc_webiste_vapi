<?php
// Set Long Active Session Cookies & Security Headers
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.cookie_samesite', 'Lax');
    ini_set('session.gc_maxlifetime', 86400); // 24 hours
    session_set_cookie_params(86400);
    session_start();
}

// Security Response Headers
header("X-Frame-Options: DENY");
header("X-Content-Type-Options: nosniff");
header("X-XSS-Protection: 1; mode=block");
header("Referrer-Policy: strict-origin-when-cross-origin");

require_once __DIR__ . '/includes/db.php';

/**
 * Admin Auth Verification: Verifies logged-in state and updates activity timestamp.
 * 
 * @param bool $update_activity Whether to update the last_activity timestamp (false for background polling)
 */
function check_admin_auth($update_activity = true) {
    // Inactivity Timeout Check (30 minutes of idle time)
    $inactive_timeout = 1800; // 30 minutes

    $is_logged_in = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
    $is_timed_out = isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $inactive_timeout);

    if (!$is_logged_in || $is_timed_out) {
        destroy_admin_session();

        // Detect if request is an AJAX or API call
        $is_api = (
            (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') ||
            (isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false) ||
            basename($_SERVER['PHP_SELF']) === 'api-dashboard.php' ||
            basename($_SERVER['PHP_SELF']) === 'ping-activity.php'
        );

        if ($is_api) {
            http_response_code(401);
            header('Content-Type: application/json');
            echo json_encode([
                'status' => 'expired',
                'message' => 'Session timed out due to 30 minutes of inactivity. Please log in again.',
                'redirect' => 'login?sec_err=timeout'
            ]);
            exit;
        }

        header("Location: login?sec_err=timeout");
        exit;
    }

    // Update active timestamp only on active user requests/interactions
    if ($update_activity) {
        $_SESSION['last_activity'] = time();
    }
}

/**
 * Get Admin Credentials from MySQL Database (admin_users table)
 */
function get_admin_credentials($username = null) {
    $conn = get_db_connection();
    if ($username !== null && $username !== '') {
        $stmt = $conn->prepare("SELECT * FROM admin_users WHERE LOWER(username) = LOWER(?) LIMIT 1");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res && $user = $res->fetch_assoc()) {
            return [
                'id' => intval($user['id']),
                'username' => $user['username'],
                'password_hash' => $user['password']
            ];
        }
    }
    $res = $conn->query("SELECT * FROM admin_users ORDER BY id ASC LIMIT 1");
    if ($res && $user = $res->fetch_assoc()) {
        return [
            'id' => intval($user['id']),
            'username' => $user['username'],
            'password_hash' => $user['password']
        ];
    }
    return [
        'id' => 1,
        'username' => 'Admin',
        'password_hash' => password_hash('admin', PASSWORD_DEFAULT)
    ];
}

/**
 * Verify Admin Password (supports bcrypt hash and legacy plain-text from sbc_db)
 */
function verify_admin_password($input_password, $username = null) {
    $creds = get_admin_credentials($username);
    $stored = $creds['password_hash'] ?? '';
    if (empty($stored)) return false;

    if (password_verify($input_password, $stored)) {
        return true;
    }

    // Legacy plain-text match: auto-upgrade to bcrypt hash
    if (hash_equals($stored, $input_password)) {
        $conn = get_db_connection();
        $new_hash = password_hash($input_password, PASSWORD_DEFAULT);
        $uid = intval($creds['id'] ?? 1);
        $stmt = $conn->prepare("UPDATE admin_users SET password = ? WHERE id = ?");
        $stmt->bind_param("si", $new_hash, $uid);
        $stmt->execute();
        return true;
    }
    return false;
}

/**
 * Update Admin Password securely in MySQL Database
 */
function update_admin_password($new_password) {
    $conn = get_db_connection();
    $hash = password_hash($new_password, PASSWORD_DEFAULT);
    $current_user = $_SESSION['admin_username'] ?? '';
    if (!empty($current_user)) {
        $stmt = $conn->prepare("UPDATE admin_users SET password = ? WHERE LOWER(username) = LOWER(?)");
        $stmt->bind_param("ss", $hash, $current_user);
    } else {
        $stmt = $conn->prepare("UPDATE admin_users SET password = ? WHERE id = 1");
        $stmt->bind_param("s", $hash);
    }
    if ($stmt->execute()) {
        $creds = [
            'username' => $current_user ?: 'Admin',
            'password_hash' => $hash,
            'updated_at' => date('Y-m-d H:i')
        ];
        @file_put_contents(__DIR__ . '/data/credentials.json', json_encode($creds, JSON_PRETTY_PRINT));
        return true;
    }
    return false;
}

/**
 * Get Site Settings
 */
function get_site_settings() {
    $file = __DIR__ . '/data/settings.json';
    if (file_exists($file)) {
        $data = json_decode(file_get_contents($file), true);
        if ($data) return $data;
    }
    return [
        'company_name' => 'Shree Balaji Corporation',
        'email' => 'sbc_vapi@yahoo.co.in',
        'phone' => '+91 97690 60466',
        'address' => 'Plot no. 1101/E, Sun Crane Compound, 3rd Phase, GIDC, Vapi - 396195 (Gujarat)'
    ];
}

/**
 * Save Site Settings
 */
function save_site_settings($data) {
    $file = __DIR__ . '/data/settings.json';
    file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));
    return true;
}

/**
 * Safely Destroy Admin Session
 */
function destroy_admin_session() {
    $_SESSION = array();

    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params["path"],
            $params["domain"],
            $params["secure"],
            $params["httponly"]
        );
    }

    session_destroy();
}
?>
