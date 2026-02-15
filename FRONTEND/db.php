<?php
// api/db.php
// PDO connection + helper to get authenticated user from "Authorization: Bearer <token>"

// ERROR handling: show errors during development. Turn off in production.
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$DB_HOST = '127.0.0.1';
$DB_NAME = 'women_safety';   // from your SQL dump
$DB_USER = 'root';           // XAMPP default
$DB_PASS = '';               // XAMPP default (empty)

try {
    $pdo = new PDO("mysql:host={$DB_HOST};dbname={$DB_NAME};charset=utf8mb4",
                   $DB_USER, $DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error'=>'DB connection failed: '.$e->getMessage()]);
    exit;
}

/**
 * Read Authorization header, validate token and return user row or null.
 * The users table has api_token column (varchar).
 */
function getUserFromToken(PDO $pdo) {
    $headers = function_exists('getallheaders') ? getallheaders() : [];
    $auth = $headers['Authorization'] ?? ($headers['authorization'] ?? null);
    if (!$auth) return null;
    if (stripos($auth, 'Bearer ') === 0) {
        $token = trim(substr($auth, 7));
        if (!$token) return null;
        $stmt = $pdo->prepare("SELECT user_id, name, email, role FROM users WHERE api_token = :t LIMIT 1");
        $stmt->execute([':t' => $token]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        return $user ?: null;
    }
    return null;
}