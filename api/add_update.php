<?php
// add_update.php
header('Content-Type: application/json; charset=utf-8');
require __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405); echo json_encode(['success'=>false,'error'=>'POST only']); exit;
}

$code = trim($_POST['code'] ?? '');
$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$note = trim($_POST['note'] ?? '');
$new_status = trim($_POST['status'] ?? '');
$author = trim($_POST['author'] ?? 'Officer');

try {
    if ($id > 0) {
        $s = $conn->prepare("SELECT complaint_id FROM complaints WHERE complaint_id = ? LIMIT 1");
        $s->bind_param('i', $id);
    } elseif ($code !== '') {
        $s = $conn->prepare("SELECT complaint_id FROM complaints WHERE complaint_code = ? LIMIT 1");
        $s->bind_param('s', $code);
    } else {
        http_response_code(400); echo json_encode(['success'=>false,'error'=>'id or code required']); exit;
    }
    $s->execute();
    $r = $s->get_result()->fetch_assoc();
    $s->close();
    if (!$r) { echo json_encode(['success'=>false,'error'=>'not found']); exit; }
    $cid = (int)$r['complaint_id'];

    $i = $conn->prepare("INSERT INTO complaint_updates (complaint_id, author, note, new_status) VALUES (?, ?, ?, ?)");
    $i->bind_param('isss', $cid, $author, $note, $new_status);
    $i->execute();
    $i->close();

    if ($new_status !== '') {
        $u = $conn->prepare("UPDATE complaints SET status = ? WHERE complaint_id = ?");
        $u->bind_param('si', $new_status, $cid);
        $u->execute();
        $u->close();
    }

    echo json_encode(['success'=>true]);
    exit;

} catch (Exception $e) {
    http_response_code(500);
    error_log('add_update error: '.$e->getMessage());
    echo json_encode(['success'=>false,'error'=>'Server error']);
    exit;
}
