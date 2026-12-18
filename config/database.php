<?php
declare(strict_types=1);

function pixel_haven_database(): PDO
{
    static $database = null;

    if ($database instanceof PDO) {
        return $database;
    }

    $firstEnvironmentValue = static function (array $names) {
        foreach ($names as $name) {
            $value = getenv($name);
            if ($value !== false) {
                return $value;
            }
        }
        return false;
    };

    $databaseUrl = $firstEnvironmentValue([
        'PIXEL_HAVEN_DATABASE_URL',
        'DATABASE_URL',
        'MYSQL_URL',
        'MYSQL_URI',
    ]);

    if ($databaseUrl !== false && $databaseUrl !== '') {
        $url = parse_url((string) $databaseUrl);
        if ($url === false || !isset($url['host'])) {
            throw new RuntimeException('The database URL environment variable is invalid.');
        }

        $host = $url['host'];
        $port = (string) ($url['port'] ?? '3306');
        $name = isset($url['path']) ? ltrim((string) $url['path'], '/') : '';
        $user = isset($url['user']) ? rawurldecode((string) $url['user']) : '';
        $password = isset($url['pass']) ? rawurldecode((string) $url['pass']) : '';
        parse_str($url['query'] ?? '', $query);
        if ($name === '' && isset($query['database'])) {
            $name = (string) $query['database'];
        }
    } else {
        $host = $firstEnvironmentValue([
            'PIXEL_HAVEN_DB_HOST', 'DB_HOST', 'MYSQL_HOST', 'MYSQLHOST',
        ]);
        $port = $firstEnvironmentValue([
            'PIXEL_HAVEN_DB_PORT', 'DB_PORT', 'MYSQL_PORT', 'MYSQLPORT',
        ]) ?: '3306';
        $name = $firstEnvironmentValue([
            'PIXEL_HAVEN_DB_NAME', 'DB_NAME', 'MYSQL_DATABASE', 'MYSQLDATABASE',
        ]);
        $user = $firstEnvironmentValue([
            'PIXEL_HAVEN_DB_USER', 'DB_USER', 'MYSQL_USER', 'MYSQLUSER',
        ]);
        $password = $firstEnvironmentValue([
            'PIXEL_HAVEN_DB_PASSWORD', 'DB_PASSWORD', 'MYSQL_PASSWORD', 'MYSQLPASSWORD',
        ]);

        $isRender = getenv('RENDER') !== false || getenv('RENDER_SERVICE_ID') !== false;
        if (!$host && !$name && !$user && $password === false && !$isRender) {
            $host = '127.0.0.1';
            $port = '3306';
            $name = 'pixel_haven';
            $user = 'root';
            $password = '';
        }
    }

    if (!$host || !$name || !$user || $password === false) {
        throw new RuntimeException(
            'Database configuration is incomplete. Set PIXEL_HAVEN_DB_HOST, PIXEL_HAVEN_DB_NAME, '
            . 'PIXEL_HAVEN_DB_USER, and PIXEL_HAVEN_DB_PASSWORD (or provide a supported database URL).'
        );
    }

    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    $sslCa = $firstEnvironmentValue([
        'PIXEL_HAVEN_DB_SSL_CA', 'MYSQL_ATTR_SSL_CA',
    ]);
    $sslPem = $firstEnvironmentValue([
        'PIXEL_HAVEN_DB_SSL_CA_PEM', 'MYSQL_SSL_CA_PEM', 'DB_SSL_CA_PEM',
    ]);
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
