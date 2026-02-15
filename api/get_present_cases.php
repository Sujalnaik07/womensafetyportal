<?php
header('Content-Type: application/json; charset=utf-8');
require __DIR__ . '/db.php';

try {
    $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 50;
    $sql = "SELECT incident_id, complaint_id, reporter_name, incident_date, incident_time, location, description, status, severity, created_at
            FROM present_cases_view
            ORDER BY incident_date DESC, created_at DESC
            LIMIT ?";
    if (isset($conn) && $conn instanceof mysqli) {
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('i', $limit);
        $stmt->execute();
        $res = $stmt->get_result();
        $rows = $res->fetch_all(MYSQLI_ASSOC);
    } else {
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$limit]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    echo json_encode(['success'=>true, 'cases'=>$rows]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success'=>false,'error'=>'Server error']);
}
