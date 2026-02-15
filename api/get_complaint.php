<?php
// get_incident.php
header('Content-Type: application/json; charset=utf-8');
require __DIR__ . '/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    http_response_code(400);
    echo json_encode(['success'=>false,'error'=>'id required']);
    exit;
}

try {
    // fetch incident row
    if (isset($conn) && $conn instanceof mysqli) {
        $stmt = $conn->prepare("SELECT * FROM incidents WHERE incident_id = ? LIMIT 1");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $res = $stmt->get_result();
        $incident = $res->fetch_assoc();
        $stmt->close();
    } elseif (isset($pdo) && $pdo instanceof PDO) {
        $stmt = $pdo->prepare("SELECT * FROM incidents WHERE incident_id = ? LIMIT 1");
        $stmt->execute([$id]);
        $incident = $stmt->fetch(PDO::FETCH_ASSOC);
    } else {
        throw new Exception('No DB connection ($conn or $pdo)');
    }

    if (!$incident) {
        echo json_encode(['success'=>false,'error'=>'not found']);
        exit;
    }

    // fetch updates: try incident_updates, else complaint_updates
    $updates = [];
    if (isset($conn) && $conn instanceof mysqli) {
        $q = "SELECT update_id, author, note, new_status, created_at FROM incident_updates WHERE incident_id = ? ORDER BY created_at DESC";
        $stmt = $conn->prepare($q);
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $res = $stmt->get_result();
        while ($r = $res->fetch_assoc()) $updates[] = $r;
        $stmt->close();

        // fallback to complaint_updates if empty
        if (empty($updates)) {
            $q2 = "SELECT update_id, author, note, new_status, created_at FROM complaint_updates WHERE complaint_id = ? ORDER BY created_at DESC";
            $stmt = $conn->prepare($q2);
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $res = $stmt->get_result();
            while ($r = $res->fetch_assoc()) $updates[] = $r;
            $stmt->close();
        }
    } elseif (isset($pdo) && $pdo instanceof PDO) {
        $q = $pdo->prepare("SELECT update_id, author, note, new_status, created_at FROM incident_updates WHERE incident_id = ? ORDER BY created_at DESC");
        $q->execute([$id]);
        $updates = $q->fetchAll(PDO::FETCH_ASSOC);
        if (empty($updates)) {
            $q2 = $pdo->prepare("SELECT update_id, author, note, new_status, created_at FROM complaint_updates WHERE complaint_id = ? ORDER BY created_at DESC");
            $q2->execute([$id]);
            $updates = $q2->fetchAll(PDO::FETCH_ASSOC);
        }
    }

    echo json_encode(['success'=>true,'incident'=>$incident,'updates'=>$updates]);
    exit;

} catch (Exception $e) {
    http_response_code(500);
    error_log('get_incident error: '.$e->getMessage());
    echo json_encode(['success'=>false,'error'=>'Server error']);
    exit;
}