<?php
declare(strict_types=1);

function pixel_haven_database(): PDO
{
    static $database = null;

    if ($database instanceof PDO) {
        return $database;
    }

    $host = getenv('PIXEL_HAVEN_DB_HOST') ?: 'finalproject1-janaegreenidge407-c9bb.c.aivencloud.com';
    $port = getenv('PIXEL_HAVEN_DB_PORT') ?: '18960';
    $name = getenv('PIXEL_HAVEN_DB_NAME') ?: 'Pixel_Haven';
    $user = getenv('PIXEL_HAVEN_DB_USER') ?: 'avnadmin';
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
