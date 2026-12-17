<?php
// On Vercel: uses the Neon (PostgreSQL) variables that Vercel adds automatically
//            (PGHOST, PGUSER, PGPASSWORD, PGDATABASE  or  DATABASE_URL).
// On XAMPP:  no such variables exist, so it connects to local MySQL (student_db).

function getDB(): PDO
{
    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    $host = getenv('PGHOST');
    $user = getenv('PGUSER');
    $pass = getenv('PGPASSWORD');
    $name = getenv('PGDATABASE');
    $port = getenv('PGPORT') ?: '5432';

    // Fall back to DATABASE_URL (postgresql://user:pass@host/db?sslmode=require)
    if (!$host && ($url = getenv('DATABASE_URL') ?: getenv('POSTGRES_URL'))) {
        $p    = parse_url($url);
        $host = $p['host'] ?? null;
        $port = $p['port'] ?? '5432';
        $user = urldecode($p['user'] ?? '');
        $pass = urldecode($p['pass'] ?? '');
        $name = ltrim($p['path'] ?? '', '/');
    }

    if ($host) {
        // PostgreSQL (Neon on Vercel)
        $dsn = "pgsql:host=$host;port=$port;dbname=$name;sslmode=require";
        $pdo = new PDO($dsn, $user, $pass, $options);
    } else {
        // MySQL (XAMPP on your computer)
        $dsn = 'mysql:host=localhost;dbname=student_db;charset=utf8mb4';
        $pdo = new PDO($dsn, 'root', '', $options);
    }
    return $pdo;
}
