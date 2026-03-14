<?php

declare(strict_types=1);

session_start();

define('DB_HOST', 'localhost');
define('DB_NAME', 'boost_sociale');
define('DB_USER', 'root');
define('DB_PASS', '');

define('SITE_NAME', 'Boost-Sociale');

define('PROVIDER_API_URL', 'https://blesspanel.store/api/v2.php');
define('PROVIDER_API_KEY', '20f3db3f0c7cb751f24d66a39ff003fe81947bb76bcddbf3889f1c7b6f38389f');
define('SERVICE_PROFIT_MARGIN', 0.30); // +30%

function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    return $pdo;
}
