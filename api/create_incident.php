<?php
// create_incident.php
header('Content-Type: application/json; charset=utf-8');
require __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success'=>false,'error'=>'POST only']);
    exit;
}

// read expected fields (adjust names if your front-end differs)
$name         = trim($_POST['name'] ?? null);
$email        = trim($_POST['email'] ?? null);
$phone        = trim($_POST['phone'] ?? null);
$address      = trim($_POST['address'] ?? null);
$datetime     = trim($_POST['datetime'] ?? null);
$description  = trim($_POST['description'] ?? null);
$incidentType = trim($_POST['incidentType'] ?? null);
$location     = trim($_POST['location'] ?? null);
$reported_by  = trim($_POST['reported_by'] ?? null);

if (empty($description)) {
    http_response_code(400);
    echo json_encode(['success'=>false,'error'=>'description required']);
    exit;
}

// handle uploads
$uploaded = [];
$uploadDir = __DIR__ . '/uploads';
if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

if (!empty($_FILES['evidence'])) {
    $files = $_FILES['evidence'];
    if (is_array($files['name'])) {
        for ($i=0;$i<count($files['name']);$i++){
            if ($files['error'][$i] === UPLOAD_ERR_OK) {
                $orig = basename($files['name'][$i]);
                $safe = time().'_'.preg_replace('/[^A-Za-z0-9_\-\.]/','_',$orig);
                if (move_uploaded_file($files['tmp_name'][$i], $uploadDir.'/'.$safe)) $uploaded[] = $safe;
            }
        }
    } else {
        if ($files['error'] === UPLOAD_ERR_OK) {
            $orig = basename($files['name']);
            $safe = time().'_'.preg_replace('/[^A-Za-z0-9_\-\.]/','_',$orig);
            if (move_uploaded_file($files['tmp_name'], $uploadDir.'/'.$safe)) $uploaded[] = $safe;
        }
    }
}
$evidence_csv = !empty($uploaded) ? implode(',', $uploaded) : null;

try {
    if (isset($conn) && $conn instanceof mysqli) {
        $stmt = $conn->prepare("INSERT INTO incidents (name, email, phone, address, incident_datetime, description, incident_type, location, reported_by, evidence, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $status = 'Filed';
        $stmt->bind_param('sssssssssss', $name, $email, $phone, $address, $datetime, $description, $incidentType, $location, $reported_by, $evidence_csv, $status);
        if (!$stmt->execute()) throw new Exception('Insert failed: '.$stmt->error);
        $incidentId = $conn->insert_id;
        $stmt->close();
    } elseif (isset($pdo) && $pdo instanceof PDO) {
        $stmt = $pdo->prepare("INSERT INTO incidents (name, email, phone, address, incident_datetime, description, incident_type, location, reported_by, evidence, status) VALUES (:name, :email, :phone, :address, :incident_datetime, :description, :incident_type, :location, :reported_by, :evidence, :status)");
        $status = 'Filed';
        $stmt->execute([
            ':name'=>$name, ':email'=>$email, ':phone'=>$phone, ':address'=>$address,
            ':incident_datetime'=>$datetime, ':description'=>$description, ':incident_type'=>$incidentType,
            ':location'=>$location, ':reported_by'=>$reported_by, ':evidence'=>$evidence_csv, ':status'=>$status
        ]);
        $incidentId = $pdo->lastInsertId();
    } else {
        throw new Exception('No DB connection');
    }

    echo json_encode(['success'=>true,'incident_id'=>$incidentId]);
    exit;

} catch (Exception $e) {
    http_response_code(500);
    error_log('create_incident error: '.$e->getMessage());
    echo json_encode(['success'=>false,'error'=>'Server error creating incident']);
    exit;
}