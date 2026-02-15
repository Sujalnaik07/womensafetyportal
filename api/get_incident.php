<?php
header('Content-Type: application/json; charset=utf-8');
require 'db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) { http_response_code(400); echo json_encode(['error'=>'Missing id']); exit; }

// incident + reporter
$stmt = $conn->prepare("SELECT i.*, u.name AS reporter_name FROM incidents i LEFT JOIN users u ON i.reported_by = u.user_id WHERE i.incident_id = ?");
$stmt->bind_param('i',$id); $stmt->execute(); $incident = $stmt->get_result()->fetch_assoc(); $stmt->close();
if (!$incident) { http_response_code(404); echo json_encode(['error'=>'Not found']); exit; }

// updates (public)
$u = $conn->prepare("SELECT pu.update_id, pu.status, pu.update_text, pu.created_at, u.name AS officer_name FROM police_updates pu LEFT JOIN users u ON pu.officer_id = u.user_id WHERE pu.incident_id = ? ORDER BY pu.created_at ASC");
$u->bind_param('i',$id); $u->execute(); $updates = $u->get_result()->fetch_all(MYSQLI_ASSOC); $u->close();

// evidence
$e = $conn->prepare("SELECT evidence_id, file_path, file_type, description, uploaded_at FROM evidence WHERE incident_id = ?");
$e->bind_param('i',$id); $e->execute(); $evidence = $e->get_result()->fetch_all(MYSQLI_ASSOC); $e->close();

echo json_encode(['success'=>true,'incident'=>$incident,'updates'=>$updates,'evidence'=>$evidence]);