<?php
header('Content-Type: application/json; charset=utf-8');
require __DIR__ . '/db.php';

try {
    // If you created dashboard_counts table, read from it:
    $use_counts_table = false; // set true if using triggers+dashboard_counts

    if ($use_counts_table) {
        if (isset($conn) && $conn instanceof mysqli) {
            $r = $conn->query("SELECT total_incidents, present_cases, past_cases FROM dashboard_counts WHERE id=1 LIMIT 1");
            $row = $r->fetch_assoc();
        } else {
            $stmt = $pdo->query("SELECT total_incidents, present_cases, past_cases FROM dashboard_counts WHERE id=1 LIMIT 1");
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
        }
    } else {
        // read using the view
        if (isset($conn) && $conn instanceof mysqli) {
            $r = $conn->query("SELECT * FROM dashboard_stats_view LIMIT 1");
            $row = $r->fetch_assoc();
        } else {
            $stmt = $pdo->query("SELECT * FROM dashboard_stats_view LIMIT 1");
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
        }
    }

    echo json_encode(['success'=>true, 'stats'=>$row]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success'=>false,'error'=>'Server error']);
}
