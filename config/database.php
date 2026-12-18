<?php
declare(strict_types=1);

function pixel_haven_database(): PDO
{
    static $database = null;

    if ($database instanceof PDO) {
        return $database;
    }

    $host = getenv('PIXEL_HAVEN_DB_HOST') ?: getenv('MYSQLHOST');
    $port = getenv('PIXEL_HAVEN_DB_PORT') ?: (getenv('MYSQLPORT') ?: '3306');
    $name = getenv('PIXEL_HAVEN_DB_NAME') ?: getenv('MYSQLDATABASE');
    $user = getenv('PIXEL_HAVEN_DB_USER') ?: getenv('MYSQLUSER');
    $password = getenv('PIXEL_HAVEN_DB_PASSWORD');
    if ($password === false) {
        $password = getenv('MYSQLPASSWORD');
    }

    if (!$host || !$name || !$user || $password === false) {
        throw new RuntimeException(
            'Database configuration is incomplete. Set PIXEL_HAVEN_DB_HOST, PIXEL_HAVEN_DB_NAME, '
            . 'PIXEL_HAVEN_DB_USER, and PIXEL_HAVEN_DB_PASSWORD.'
        );
    }

    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    $sslCa = getenv('PIXEL_HAVEN_DB_SSL_CA') ?: getenv('MYSQL_ATTR_SSL_CA');
    $sslPem = getenv('PIXEL_HAVEN_DB_SSL_CA_PEM');
    if ($sslPem !== false && trim($sslPem) !== '') {
        $sslCaFile = sys_get_temp_dir() . '/pixel-haven-db-ca.pem';
        file_put_contents($sslCaFile, str_replace('\\n', "\n", $sslPem));
        $sslCa = $sslCaFile;
    }
    if ($sslCa !== false && $sslCa !== null && trim((string) $sslCa) !== '') {
        $options[PDO::MYSQL_ATTR_SSL_CA] = (string) $sslCa;
        $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = true;
    }

    $database = new PDO(
        "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4",
        $user,
        (string) $password,
        $options
    );

    return $database;
}
