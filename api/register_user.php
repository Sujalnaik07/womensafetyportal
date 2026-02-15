<?php
// register_user.php
// Compatible with either mysqli ($conn) or PDO ($pdo).

// Enable error display for debugging (Remove in Production!)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) session_start();

// NOTE: Ensure your db.php file connects correctly and provides $conn (mysqli) or $pdo (PDO)
require __DIR__ . '/db.php'; 

// Utility: respond JSON when Accept contains application/json
function send_json_and_exit($arr, $status = 200) {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($arr);
    exit;
}

// Only POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo "Method not allowed";
    exit;
}

// Read inputs
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$phone = trim($_POST['phone'] ?? ''); // This holds the phone/contact data
$role = trim($_POST['role'] ?? 'victim'); // default role

// Basic validation
if ($name === '' || $email === '' || $password === '') {
    if (strpos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false) {
        send_json_and_exit(['success' => false, 'error' => 'Name, email and password required'], 400);
    }
    echo "Name, email and password required";
    exit;
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    if (strpos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false) {
        send_json_and_exit(['success' => false, 'error' => 'Invalid email'], 400);
    }
    echo "Invalid email";
    exit;
}

try {
    // --- 1) check duplicate email ---
    $exists = false;
    if (isset($conn) && $conn instanceof mysqli) {
        $stmt = $conn->prepare("SELECT user_id FROM users WHERE email = ? LIMIT 1");
        if (!$stmt) throw new Exception('Prepare failed: '.$conn->error);
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res && $res->num_rows > 0) $exists = true;
        $stmt->close();
    } elseif (isset($pdo) && $pdo instanceof PDO) {
        $stmt = $pdo->prepare("SELECT user_id FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        if ($stmt->fetch(PDO::FETCH_ASSOC)) $exists = true;
    } else {
        throw new Exception('No DB connection ($conn or $pdo) in db.php');
    }

    if ($exists) {
        if (strpos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false) {
            send_json_and_exit(['success' => false, 'error' => 'Email already registered'], 409);
        }
        echo "Email already registered.";
        exit;
    }

    // --- 2) insert user ---
    $password_hash = password_hash($password, PASSWORD_DEFAULT);
    $contact = $phone; // Maps the input phone to the 'contact' column variable

    if (isset($conn) && $conn instanceof mysqli) {
        // Ensure 'contact' column name is correct in your database schema
        $ins = $conn->prepare("INSERT INTO users (name, email, password, contact, role, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
        if (!$ins) throw new Exception('Prepare failed: '.$conn->error);
        
        // sssss -> all strings (name, email, password_hash, contact, role). Change the 4th 's' to 'i' if 'contact' is an INT.
        $ins->bind_param('sssss', $name, $email, $password_hash, $contact, $role); 
        
        if (!$ins->execute()) throw new Exception('Insert failed: ' . $ins->error);
        $user_id = $conn->insert_id;
        $ins->close();
    } else {
        // PDO Implementation
        $insertSql = "INSERT INTO users (name, email, password, contact, role, created_at) VALUES (:name, :email, :password, :contact, :role, NOW())";
        $stmt = $pdo->prepare($insertSql);
        $stmt->execute([
            ':name' => $name,
            ':email' => $email,
            ':password' => $password_hash,
            ':contact' => $contact,
            ':role' => $role
        ]);
        $user_id = $pdo->lastInsertId();
    }

    // --- 3) set session (log in) ---
    $_SESSION['user_id'] = (int)$user_id;
    $_SESSION['user_email'] = $email;
    $_SESSION['user_name'] = $name;
    $_SESSION['user_role'] = $role;

    $home = '/womensafetyportal/FRONTEND/main_home_page3.html';

    // Return JSON if requested by client (AJAX)
    if (strpos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false) {
        send_json_and_exit(['success' => true, 'redirect' => $home]);
    }

    // For normal form submission, redirect to home page
    header('Location: ' . $home);
    exit;

} catch (Exception $e) {
    // --- THIS IS THE CRITICAL DEBUGGING CHANGE ---
    // Log error server-side
    $msg = date('c') . " register_user error: " . $e->getMessage() . "\n";
    file_put_contents(__DIR__ . '/error_log.txt', $msg, FILE_APPEND);

    // Return the specific error message to the client for debugging
    $detailed_error = 'Server Error: ' . $e->getMessage();
    
    if (strpos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false) {
        send_json_and_exit(['success' => false, 'error' => $detailed_error], 500);
    }
    http_response_code(500);
    echo $detailed_error; // This will show the actual database error!
    exit;
}