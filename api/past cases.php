<?php
header('Content-Type: application/json; charset=utf-8');
require 'db.php';

$res = $conn->query("SELECT * FROM vw_past_cases ORDER BY incident_date DESC LIMIT 200");
$rows = [];
if ($res) while ($r = $res->fetch_assoc()) $rows[] = $r;
echo json_encode(['success'=>true,'cases'=>$rows]);