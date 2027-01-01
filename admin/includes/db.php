<?php
/**
 * Database Connection & Auto Schema Helper for SBC Admin Panel
 * Connects to sbc_db (same database used by SBC frontend)
 */

if (!defined('SBC_DB_HOST'))
    define('SBC_DB_HOST', 'localhost');
if (!defined('SBC_DB_USER'))
    define('SBC_DB_USER', 'root');
if (!defined('SBC_DB_PASS'))
    define('SBC_DB_PASS', 'NAYA_PASSWORD');
if (!defined('SBC_DB_NAME'))
    define('SBC_DB_NAME', 'sbc_db');

function get_db_connection()
{
    static $conn = null;
    if ($conn !== null && @$conn->ping()) {
        return $conn;
    }

    $attempts = [
        ['host' => SBC_DB_HOST, 'user' => SBC_DB_USER, 'pass' => SBC_DB_PASS],
        ['host' => '127.0.0.1', 'user' => 'root', 'pass' => ''],
        ['host' => 'localhost', 'user' => 'root', 'pass' => 'root']
    ];

    foreach ($attempts as $att) {
        $test = @new mysqli($att['host'], $att['user'], $att['pass'], SBC_DB_NAME);
        if ($test && !$test->connect_error) {
            $conn = $test;
            $conn->set_charset('utf8mb4');
            ensure_sbc_admin_schema($conn);
            return $conn;
        }
    }

    die("<strong>Database Connection Failed:</strong> Please make sure MySQL is running in XAMPP and database <code>sbc_db</code> exists.");
}

function ensure_sbc_admin_schema($conn)
{
    static $checked = false;
    if ($checked)
        return;
    $checked = true;

    // Ensure admin_users.password can store 60+ char bcrypt hashes
    $col = @$conn->query("SHOW COLUMNS FROM `admin_users` LIKE 'password'");
    if ($col && $row = $col->fetch_assoc()) {
        if (stripos($row['Type'], 'varchar(55)') !== false) {
            @$conn->query("ALTER TABLE `admin_users` MODIFY `password` VARCHAR(255) NOT NULL");
        }
    }

    // Ensure enquiries table exists for Admin Enquiries module
    @$conn->query("CREATE TABLE IF NOT EXISTS `enquiries` (
        `id` int(11) NOT NULL AUTO_INCREMENT,
        `name` varchar(150) NOT NULL,
        `company` varchar(150) DEFAULT '',
        `email` varchar(150) NOT NULL,
        `phone` varchar(50) NOT NULL,
        `product` varchar(255) DEFAULT '',
        `message` text NOT NULL,
        `status` varchar(50) NOT NULL DEFAULT 'New',
        `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    // Ensure categories table has SEO meta columns
    $cat_cols = ['meta_title' => 'VARCHAR(255) DEFAULT ""', 'meta_desc' => 'TEXT', 'meta_keyword' => 'TEXT'];
    foreach ($cat_cols as $col_name => $col_def) {
        $chk = @$conn->query("SHOW COLUMNS FROM `categories` LIKE '$col_name'");
        if ($chk && $chk->num_rows === 0) {
            @$conn->query("ALTER TABLE `categories` ADD COLUMN `$col_name` $col_def");
        }
    }
}
