<?php
session_start();
date_default_timezone_set("Asia/Kolkata");
/* date_default_timezone_set("Australia/ACT"); */
$con = mysqli_connect("localhost", "root", "NAYA_PASSWORD", "sbc_db");


define('SERVER_PATH', $_SERVER['DOCUMENT_ROOT'] . '/sbc/');
define('SITE_PATH', 'http://localhost/sbc/');

define('PRODUCT_IMAGE_SERVER_PATH', SERVER_PATH . 'media/product/');
define('PRODUCT_IMAGE_SITE_PATH', SITE_PATH . 'media/product/');

define('PRODUCT_IMAGE_CONTACT_PATH', SERVER_PATH . 'media/contact/');

?>