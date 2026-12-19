<?php
mysqli_report(MYSQLI_REPORT_OFF);
ini_set('display_errors', '0');
ini_set('log_errors', '1');
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);
session_start();

$db = new mysqli('localhost', 'YOUR_DB_USER', 'YOUR_DB_PASSWORD', 'rs_kartika');

if ($db->connect_errno) {
    die('Database connection failed.');
}

$db->set_charset('utf8mb4');

function q($sql) {
    global $db;
    $r = $db->query($sql);
    if (!$r) {
        die('Database query failed.');
    }
    return $r;
}

function wajib_login() {
    if (empty($_SESSION['uid'])) {
        header('Location: login.php');
        exit;
    }
}
