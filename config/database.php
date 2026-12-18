<?php
declare(strict_types=1);

function pixel_haven_database(): PDO
{
    static $database = null;

    if ($database instanceof PDO) {
        return $database;
    }

    $host = getenv('PIXEL_HAVEN_DB_HOST') ?: '127.0.0.1';
    $port = getenv('PIXEL_HAVEN_DB_PORT') ?: '3306';
    $name = getenv('PIXEL_HAVEN_DB_NAME') ?: 'pixel_haven';
    $user = getenv('PIXEL_HAVEN_DB_USER') ?: 'root';
    $password = getenv('PIXEL_HAVEN_DB_PASSWORD') ?: '';

    $database = new PDO(
        "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4",
        $user,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );

    return $database;
}
