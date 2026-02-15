<?php
header('Content-Type: application/json; charset=utf-8');
require 'db.php';

$id = isset($_GET['incident_id']) ? (int)$_GET['incident_id'] : 0;
if (!$id) { echo json_encode([]); exit; }

$stmt = $conn->prepare("SELECT pu.update_id, pu.status, pu.update_text, pu.created_at, u.name AS officer_name FROM police_updates pu LEFT JOIN users u ON pu.officer_id = u.user_id WHERE pu.incident_id = ? ORDER BY pu.created_at ASC");
$stmt->bind_param('i',$id); $stmt->execute(); $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC); $stmt->close();

echo json_encode($rows);