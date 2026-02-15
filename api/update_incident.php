<?php
// update_incident.php (hardened + audit insert)
// Save as: C:\xampp\htdocs\womensafetyportal\api\update_incident.php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
header('Content-Type: application/json; charset=utf-8');

require __DIR__ . '/db.php'; // your db.php must set $conn (mysqli) or $pdo (PDO)
if (session_status() === PHP_SESSION_NONE) session_start();

// Only POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'POST only']);
    exit;
}

// Authentication: must be logged in and role = police|admin
$user_id = $_SESSION['user_id'] ?? null;
$user_role = $_SESSION['user_role'] ?? null;
if (!$user_id || !in_array($user_role, ['police','admin'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

// Read JSON or form-data
$raw = file_get_contents('php://input');
$data = json_decode($raw, true);
if (!is_array($data)) $data = $_POST;

// Validate inputs
$incident_id = isset($data['incident_id']) ? (int)$data['incident_id'] : 0;
$new_status  = isset($data['status']) ? trim($data['status']) : null;
$notes       = isset($data['notes']) ? trim($data['notes']) : null;

if ($incident_id <= 0 || !$new_status) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'incident_id and status required', 'received' => $data]);
    exit;
}

try {
    // Fetch before state
    if (isset($conn) && $conn instanceof mysqli) {
        $s = $conn->prepare("SELECT * FROM incidents WHERE incident_id = ? LIMIT 1");
        $s->bind_param('i', $incident_id);
        $s->execute();
        $res = $s->get_result();
        $before = $res->fetch_assoc();
        $s->close();
    } else {
        $stmt = $pdo->prepare("SELECT * FROM incidents WHERE incident_id = :id LIMIT 1");
        $stmt->execute([':id' => $incident_id]);
        $before = $stmt->fetch(PDO::FETCH_ASSOC);
    }

    if (!$before) {
        http_response_code(404);
        echo json_encode(['success' => false, 'error' => 'Incident not found', 'incident_id' => $incident_id]);
        exit;
    }
    $old_status = $before['status'] ?? null;

    // If nothing changed and no notes, return informative response
    if ($old_status === $new_status && ($notes === null || $notes === '')) {
        echo json_encode(['success' => false, 'error' => 'No changes detected', 'old_status' => $old_status]);
        exit;
    }

    // Update incidents: update status and optionally update description if notes provided
    if (isset($conn) && $conn instanceof mysqli) {
        $u = $conn->prepare("UPDATE incidents SET status = ?, description = CASE WHEN ? <> '' THEN ? ELSE description END WHERE incident_id = ?");
        if (!$u) throw new Exception('Prepare failed: ' . $conn->error);
        $u->bind_param('sssi', $new_status, $notes, $notes, $incident_id);
        $u->execute();
        $affected = $u->affected_rows;
        if ($u->errno) throw new Exception('Execute failed: ' . $u->error);
        $u->close();
    } else {
        $u = $pdo->prepare("UPDATE incidents SET status = :status, description = CASE WHEN :notes <> '' THEN :notes ELSE description END WHERE incident_id = :id");
        $u->execute([':status' => $new_status, ':notes' => $notes ?? '', ':id' => $incident_id]);
        $affected = $u->rowCount();
    }

    // Insert audit record
    if (isset($conn) && $conn instanceof mysqli) {
        $i = $conn->prepare("INSERT INTO incident_updates (incident_id, updated_by, old_status, new_status, notes) VALUES (?, ?, ?, ?, ?)");
        $i->bind_param('iisss', $incident_id, $user_id, $old_status, $new_status, $notes);
        $i->execute();
        $i->close();
    } else {
        $i = $pdo->prepare("INSERT INTO incident_updates (incident_id, updated_by, old_status, new_status, notes) VALUES (:incident_id, :updated_by, :old_status, :new_status, :notes)");
        $i->execute([
            ':incident_id' => $incident_id,
            ':updated_by' => $user_id,
            ':old_status' => $old_status,
            ':new_status' => $new_status,
            ':notes' => $notes
        ]);
    }

    // Fetch after state
    if (isset($conn) && $conn instanceof mysqli) {
        $s2 = $conn->prepare("SELECT incident_id, complaint_id, status, description, created_at FROM incidents WHERE incident_id = ? LIMIT 1");
        $s2->bind_param('i', $incident_id);
        $s2->execute();
        $res2 = $s2->get_result();
        $after = $res2->fetch_assoc();
        $s2->close();
    } else {
        $stmt2 = $pdo->prepare("SELECT incident_id, complaint_id, status, description, created_at FROM incidents WHERE incident_id = :id LIMIT 1");
        $stmt2->execute([':id' => $incident_id]);
        $after = $stmt2->fetch(PDO::FETCH_ASSOC);
    }

    echo json_encode([
        'success' => true,
        'incident_id' => $incident_id,
        'old_status' => $old_status,
        'new_status' => $new_status,
        'affected_rows' => $affected,
        'before' => $before,
        'after' => $after
    ]);
    exit;

} catch (Exception $e) {
    $msg = date('c') . " update_incident error: " . $e->getMessage() . "\n" . $e->getTraceAsString() . "\n";
    file_put_contents(__DIR__ . '/error_log.txt', $msg, FILE_APPEND);
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Server error', 'detail' => $e->getMessage()]);
    exit;
}
