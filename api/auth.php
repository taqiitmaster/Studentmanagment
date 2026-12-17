<?php
// Simple login: one username + password.
// Set them in Vercel -> Settings -> Environment Variables as ADMIN_USERNAME and ADMIN_PASSWORD.
// If they are not set, the default is  admin / admin123
require_once __DIR__ . '/config.php';

const AUTH_COOKIE = 'sms_login';
const AUTH_TTL    = 28800; // stay logged in for 8 hours

function adminUsername(): string { return getenv('ADMIN_USERNAME') ?: 'admin'; }
function adminPassword(): string { return getenv('ADMIN_PASSWORD') ?: 'admin123'; }

function authSecret(): string
{
    // Secret used to sign the login cookie (never sent to the browser)
    $env = envAll();
    $db  = (string)(envFind($env, ['DATABASE_URL', 'POSTGRES_URL', 'PGPASSWORD']) ?? 'local-xampp');
    return hash('sha256', (getenv('APP_SECRET') ?: '') . '|' . $db . '|' . adminPassword());
}

function checkLogin(string $username, string $password): bool
{
    return hash_equals(adminUsername(), $username) && hash_equals(adminPassword(), $password);
}

function cookieOptions(int $expires): array
{
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
          || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    return ['expires' => $expires, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax', 'secure' => $https];
}

function login(): void
{
    $exp = time() + AUTH_TTL;
    $payload = adminUsername() . '|' . $exp;
    $sig = hash_hmac('sha256', $payload, authSecret());
    setcookie(AUTH_COOKIE, base64_encode($payload) . '.' . $sig, cookieOptions($exp));
}

function logout(): void
{
    setcookie(AUTH_COOKIE, '', cookieOptions(time() - 3600));
}

function isLoggedIn(): bool
{
    $token = $_COOKIE[AUTH_COOKIE] ?? '';
    if (strpos($token, '.') === false) return false;
    [$b64, $sig] = explode('.', $token, 2);
    $payload = (string)base64_decode($b64);
    if (!hash_equals(hash_hmac('sha256', $payload, authSecret()), $sig)) return false;
    [$user, $exp] = array_pad(explode('|', $payload), 2, 0);
    return $user === adminUsername() && (int)$exp > time();
}

// Put at the top of a page: sends visitors to the login page if not logged in
function requireLogin(): void
{
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}
