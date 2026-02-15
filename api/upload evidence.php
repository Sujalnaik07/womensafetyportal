<?php
header('Content-Type: application/json; charset=utf-8');
require 'db.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo json_encode(['error'=>'POST only']); exit; }
if (empty($_POST['incident_id']) || empty($_FILES['file'])) { http_response_code(400); echo json_encode(['error'=>'incident_id & file required']); exit; }

$iid = (int)$_POST['incident_id'];
$uploadDir = __DIR__ . '/../uploads/';
if (!is_dir($uploadDir)) mkdir($uploadDir,0755,true);

$orig = basename($_FILES['file']['name']);
$ext = pathinfo($orig, PATHINFO_EXTENSION);
$filename = time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
$target = $uploadDir . $filename;

if (!move_uploaded_file($_FILES['file']['tmp_name'], $target)) {
    http_response_code(500); echo json_encode(['error'=>'Upload failed']); exit;
}

$pathDb = 'uploads/' . $filename;
$ins = $conn->prepare("INSERT INTO evidence (incident_id, file_path, file_type, description, uploaded_at) VALUES (?, ?, ?, ?, NOW())");
$ins->bind_param('isss',$iid, $pathDb, $_FILES['file']['type'], $_POST['description'] ?? null);
$ins->execute();
$id = $ins->insert_id;
$ins->close();

echo json_encode(['success'=>true,'file'=>$pathDb,'evidence_id'=>$id]);