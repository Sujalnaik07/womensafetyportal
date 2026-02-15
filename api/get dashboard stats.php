<?php
header('Content-Type: application/json; charset=utf-8');
require 'db.php';

$data = [];
$data['present_cases'] = (int)$conn->query("SELECT COUNT(*) FROM incidents WHERE status IN ('Reported','Under Investigation')")->fetch_row()[0];
$data['past_cases'] = (int)$conn->query("SELECT COUNT(*) FROM incidents WHERE status = 'Closed'")->fetch_row()[0];
$data['total_cases'] = (int)$conn->query("SELECT COUNT(*) FROM incidents")->fetch_row()[0];
$data['updates_last_7_days'] = (int)$conn->query("SELECT COUNT(*) FROM police_updates WHERE created_at >= CURDATE() - INTERVAL 7 DAY")->fetch_row()[0];

echo json_encode($data);