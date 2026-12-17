<?php
// On Vercel: finds the Neon (PostgreSQL) connection that Vercel adds as environment
//            variables (DATABASE_URL / POSTGRES_URL / PGHOST..., with or without a prefix).
// On XAMPP:  no such variables exist, so it connects to local MySQL (student_db).

function envAll(): array
{
    $vars = getenv();
    if (!is_array($vars)) $vars = [];
    return array_merge($_SERVER, $_ENV, $vars);
}

// Return the first non-empty env var whose name ends with one of $suffixes
function envFind(array $env, array $suffixes): ?string
{
    foreach ($suffixes as $s) {                 // exact names first
        if (!empty($env[$s]) && is_string($env[$s])) return $env[$s];
    }
    foreach ($env as $k => $v) {                // then prefixed names, e.g. STORAGE_DATABASE_URL
        if (!is_string($v) || $v === '') continue;
        foreach ($suffixes as $s) {
            if (substr($k, -strlen($s) - 1) === '_' . $s) return $v;
        }
    }
    return null;
}

// Neon needs the endpoint ID (first part of the host, e.g. ep-cool-name-123456).
// Older libpq on Vercel can't send it automatically, so we pass it with the password.
function neonPassword(string $host, string $pass): string
{
    if (strpos($host, 'neon.tech') === false || strpos($pass, 'endpoint=') === 0) return $pass;
    $endpoint = preg_replace('/-pooler$/', '', explode('.', $host)[0]);
    return "endpoint=$endpoint;$pass";
}

function getDB(): PDO
{
    static $pdo = null;
    if ($pdo !== null) return $pdo;

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    $env = envAll();

    // 1) Connection URL: postgresql://user:pass@host/db?sslmode=require
    $url = envFind($env, ['DATABASE_URL', 'POSTGRES_URL', 'DATABASE_URL_UNPOOLED', 'POSTGRES_URL_NON_POOLING']);
    if ($url && preg_match('#^postgres(ql)?://#', $url)) {
        $p    = parse_url($url);
        $host = $p['host'] ?? '';
        $port = $p['port'] ?? 5432;
        $name = ltrim($p['path'] ?? '', '/');
        $dsn  = "pgsql:host=$host;port=$port;dbname=$name;sslmode=require";
        return $pdo = new PDO($dsn, urldecode($p['user'] ?? ''), neonPassword($host, urldecode($p['pass'] ?? '')), $options);
    }

    // 2) Separate variables: PGHOST, PGUSER, PGPASSWORD, PGDATABASE
    $host = envFind($env, ['PGHOST', 'POSTGRES_HOST']);
    if ($host) {
        $port = envFind($env, ['PGPORT']) ?: '5432';
        $name = envFind($env, ['PGDATABASE', 'POSTGRES_DATABASE']);
        $user = envFind($env, ['PGUSER', 'POSTGRES_USER']);
        $pass = envFind($env, ['PGPASSWORD', 'POSTGRES_PASSWORD']);
        $dsn  = "pgsql:host=$host;port=$port;dbname=$name;sslmode=require";
        return $pdo = new PDO($dsn, $user, neonPassword($host, (string)$pass), $options);
    }

    // On Vercel but no database variables found -> clear message instead of trying MySQL
    if (!empty($env['VERCEL'])) {
        throw new RuntimeException('No Neon database variables found. In Vercel: Storage -> connect the Neon database '
            . 'to this project, check Settings -> Environment Variables has DATABASE_URL, then Redeploy.');
    }

    // 3) Local XAMPP MySQL
    return $pdo = new PDO('mysql:host=localhost;dbname=student_db;charset=utf8mb4', 'root', '', $options);
}
