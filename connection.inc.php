<?php
session_start();
date_default_timezone_set("Asia/Kolkata");
/* date_default_timezone_set("Australia/ACT"); */
$con = mysqli_connect("localhost", "root", "NAYA_PASSWORD", "sbc_db");


$http_host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$is_https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
    || (($_SERVER['SERVER_PORT'] ?? '') == 443);
$scheme = $is_https ? 'https://' : 'http://';

$doc_root = str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: '');
$proj_root = str_replace('\\', '/', realpath(__DIR__) ?: __DIR__);
$sub_path = '';
if ($doc_root !== '' && strpos($proj_root, $doc_root) === 0) {
    $sub_path = trim(substr($proj_root, strlen($doc_root)), '/');
}
$base_uri = '/' . ($sub_path !== '' ? $sub_path . '/' : '');

define('SERVER_PATH', rtrim($proj_root, '/') . '/');
define('SITE_PATH', $scheme . $http_host . $base_uri);

define('PRODUCT_IMAGE_SERVER_PATH', SERVER_PATH . 'media/product/');
define('PRODUCT_IMAGE_SITE_PATH', SITE_PATH . 'media/product/');

define('PRODUCT_IMAGE_CONTACT_PATH', SERVER_PATH . 'media/contact/');

?>