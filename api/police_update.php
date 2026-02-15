<?php
header('Content-Type: application/json; charset=utf-8');
require 'db.php';

// check token
$headers = getallheaders();
$token = isset($headers['Authorization']) ? str_replace("Bearer ", "", $headers['Authorization']) : null;

if (!$token) {
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// get user by token
$q = $conn->prepare("SELECT user_id, role FROM users WHERE api_token=? LIMIT 1");
$q->bind_param("s", $token);
$q->execute();
$user = $q->get_result()->fetch_assoc();

if (!$user || $user['role'] !== 'police') {
    echo json_encode(['error' => 'Access denied']);
    exit;
}

// get posted JSON
$in = json_decode(file_get_contents('php://input'), true);

if (!$in || empty($in['caseId']) || empty($in['notes'])) {
    echo json_encode(['error' => 'caseId & notes required']);
    exit;
}

$incident_id = $in['caseId'];
$status = $in['status'] ?? 'Pending';
$notes = $in['notes'];
$internal = $in['internalNotes'] ?? null;

// insert update
$q = $conn->prepare("
    INSERT INTO police_updates 
    (incident_id, officer_id, status, update_text, internal_notes, created_at)
    VALUES (?, ?, ?, ?, ?, NOW())
");

$q->bind_param("iisss", $incident_id, $user['user_id'], $status, $notes, $internal);
$q->execute();

// update incident status
$u = $conn->prepare("UPDATE incidents SET status=? WHERE incident_id=?");
$u->bind_param("si", $status, $incident_id);
$u->execute();

echo json_encode(['success' => true]);
