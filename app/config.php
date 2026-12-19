<?php
$local_config = __DIR__ . '/config.local.php';

if (!file_exists($local_config)) {
    die('Database configuration missing. Copy config.example.php to config.local.php and update the credentials.');
}

require_once $local_config;
