<?php
// login.php - supports both password_hash and plain "password" column

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json; charset=utf-8');

require __DIR__ . '/db.php'; // must set $conn (mysqli) or $pdo (PDO)

// Only POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'POST only']);
    exit;
}

// Read JSON or form POST
$raw = file_get_contents('php://input');
$in  = json_decode($raw, true);
if (!is_array($in)) $in = $_POST;

$email    = trim($in['email'] ?? '');
$password = $in['password'] ?? '';

if ($email === '' || $password === '') {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'email and password required']);
    exit;
}

try {
    // --- fetch user row by email ---
    if (isset($conn) && $conn instanceof mysqli) {
        $stmt = $conn->prepare("SELECT user_id, name, email, password_hash, password, role FROM users WHERE email = ? LIMIT 1");
        if (!$stmt) throw new Exception('Prepare failed: ' . $conn->error);
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $res  = $stmt->get_result();
        $user = $res->fetch_assoc();
        $stmt->close();
    } elseif (isset($pdo) && $pdo instanceof PDO) {
        $stmt = $pdo->prepare("SELECT user_id, name, email, password_hash, password, role FROM users WHERE email = :email LIMIT 1");
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
    } else {
        throw new Exception('No DB connection ($conn or $pdo) in db.php');
    }

    if (!$user) {
        // email not found
        http_response_code(401);
        echo json_encode(['success' => false, 'error' => 'Invalid credentials']);
        exit;
    }

    // --- password check (hash OR plain) ---
    $stored = $user['password_hash'] ?? $user['password'] ?? null;
    $ok     = false;

    if ($stored !== null) {
        // if looks like a password_hash
        if (password_get_info($stored)['algo'] !== 0) {
            $ok = password_verify($password, $stored);
        } else {
            // plain-text fallback (for simple setups)
            $ok = hash_equals((string)$stored, (string)$password);
        }
    }

    if (!$ok) {
        http_response_code(401);
        echo json_encode(['success' => false, 'error' => 'Invalid credentials']);
        exit;
    }

    // --- success: start session + return data ---
    if (session_status() === PHP_SESSION_NONE) session_start();
    $_SESSION['user_id']   = (int)$user['user_id'];
    $_SESSION['user_name'] = $user['name'] ?? '';
    $_SESSION['user_role'] = $user['role'] ?? '';
    $_SESSION['name']=$user['name'];

    echo json_encode([
        'success' => true,
        'user_id' => (int)$user['user_id'],
        'name'    => $user['name'] ?? '',
        'role'    => $user['role'] ?? ''
    ]);
    exit;

} catch (Exception $e) {
    http_response_code(500);
    file_put_contents(__DIR__ . '/error_log.txt', date('c') . " login error: " . $e->getMessage() . "\n", FILE_APPEND);
    echo json_encode(['success' => false, 'error' => 'Server error']);
    exit;
}
