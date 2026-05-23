<?php
// ============================================
// includes/db.php  –  Database Config & PDO
// ============================================

define('DB_HOST',        'localhost');
define('DB_NAME',        'dream_drivers_cms');
define('DB_USER',        'root');          // ← change this
define('DB_PASS',        '');             // ← change this
define('APP_NAME',       'Dream Drivers');
define('SESSION_LIFETIME', 7200);         // 2 hours

function getDB(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }
    return $pdo;
}
