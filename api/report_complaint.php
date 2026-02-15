<?php
// report_complaint.php - FormData-compatible handler (fixed for your incidents table)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json; charset=utf-8');

require __DIR__ . '/db.php';

// Only allow POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'POST only']);
    exit;
}

// debug log (optional)
file_put_contents(__DIR__ . '/debug_request.txt',
    date('c') . " | POST: " . print_r($_POST, true) . " | FILES: " . print_r($_FILES, true) . "\n",
    FILE_APPEND
);

// Read fields from $_POST (use null coalesce so missing keys won't throw warnings)
$complaint_id  = isset($_POST['complaint_id']) ? $_POST['complaint_id'] : null;
$reported_by   = isset($_POST['reported_by']) ? $_POST['reported_by'] : null;
$datetime      = isset($_POST['datetime']) ? trim($_POST['datetime']) : null;
$location      = isset($_POST['location']) ? trim($_POST['location']) : null;
$description   = isset($_POST['description']) ? trim($_POST['description']) : null;
$status        = isset($_POST['status']) ? trim($_POST['status']) : null;
$severity      = isset($_POST['severity']) ? trim($_POST['severity']) : null;

// Basic validation: description is required by your table
if (empty($description)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Required field missing: description']);
    exit;
}

// Handle file uploads (optional) - saves files in api/uploads/ (table has no evidence column currently)
$uploadedNames = [];
if (!empty($_FILES['evidence'])) {
    $files = $_FILES['evidence'];
    // ensure uploads dir exists
    $uploadDir = __DIR__ . '/uploads';
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

    // support single and multiple files
    if (is_array($files['name'])) {
        for ($i = 0; $i < count($files['name']); $i++) {
            if ($files['error'][$i] === UPLOAD_ERR_OK) {
                $orig = basename($files['name'][$i]);
                $target = $uploadDir . '/' . time() . '_' . preg_replace('/[^A-Za-z0-9_\-\.]/', '_', $orig);
                if (move_uploaded_file($files['tmp_name'][$i], $target)) {
                    $uploadedNames[] = basename($target);
                }
            }
        }
    } else {
        if ($files['error'] === UPLOAD_ERR_OK) {
            $orig = basename($files['name']);
            $target = $uploadDir . '/' . time() . '_' . preg_replace('/[^A-Za-z0-9_\-\.]/', '_', $orig);
            if (move_uploaded_file($files['tmp_name'], $target)) {
                $uploadedNames[] = basename($target);
            }
        }
    }
}
// If you want to save file names to DB later, use $uploadedNames (comma separated)
$evidence_csv = !empty($uploadedNames) ? implode(',', $uploadedNames) : null;

// Convert datetime to date + time for your schema
$incident_date = null;
$incident_time = null;
if (!empty($datetime)) {
    $dtObj = date_create($datetime);
    if ($dtObj !== false) {
        $incident_date = $dtObj->format('Y-m-d');
        $incident_time = $dtObj->format('H:i:s');
    } else {
        $parts = preg_split('/\s+/', trim($datetime));
        if (count($parts) >= 1) $incident_date = $parts[0];
        if (count($parts) >= 2) $incident_time = $parts[1];
    }
}

// Defaults
if (empty($status)) $status = 'Reported';
if (empty($severity)) $severity = 'Medium';

// Perform DB insert (supports mysqli $conn OR PDO $pdo)
$insertedId = null;
try {
    if (isset($conn) && $conn instanceof mysqli) {
        // mysqli prepared statement
        $sql = "INSERT INTO incidents
            (complaint_id, reported_by, incident_date, incident_time, location, description, status, severity)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);
        if (!$stmt) throw new Exception('Prepare failed: ' . $conn->error);

        // bind types: s = string, i = int
        // complaint_id may be null so we bind as string
        $c_id = $complaint_id;
        $r_by = is_numeric($reported_by) ? (int)$reported_by : null;
        $i_date = $incident_date;
        $i_time = $incident_time;
        $loc = $location;
        $desc = $description;
        $st = $status;
        $sev = $severity;

        $stmt->bind_param('sissssss', $c_id, $r_by, $i_date, $i_time, $loc, $desc, $st, $sev);

        if (!$stmt->execute()) throw new Exception('Execute failed: ' . $stmt->error);
        $insertedId = $conn->insert_id;
        $stmt->close();

    } elseif (isset($pdo) && $pdo instanceof PDO) {
        // PDO prepared statement
        $sql = "INSERT INTO incidents
            (complaint_id, reported_by, incident_date, incident_time, location, description, status, severity)
            VALUES (:complaint_id, :reported_by, :incident_date, :incident_time, :location, :description, :status, :severity)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':complaint_id' => $complaint_id,
            ':reported_by' => is_numeric($reported_by) ? (int)$reported_by : null,
            ':incident_date' => $incident_date,
            ':incident_time' => $incident_time,
            ':location' => $location,
            ':description' => $description,
            ':status' => $status,
            ':severity' => $severity
        ]);
        $insertedId = $pdo->lastInsertId();
    // assume earlier you did the incidents insert and have $incidentId
// example: $incidentId = $conn->insert_id;

function make_complaint_code($id) {
    return 'CMP-' . date('Y') . '-' . str_pad($id, 6, '0', STR_PAD_LEFT);
}

$complaintId = null;
$complaintCode = null;

try {
    // start transaction (if not already started)
    if (!$conn->begin_transaction()) {
        throw new Exception('Failed to start transaction: ' . $conn->error);
    }

    // prepare complaint data (map these variables to your form variables)
    // adjust names if your variables are different
    $title   = $title ?? null;          // from form, optional
    $desc    = $description ?? null;    // from form
    $loc     = $location ?? null;
    $reporter_name = $name ?? null;
    $reporter_contact = $phone ?? null;
    $status  = $status ?? 'Filed';
    $evidence_csv = $evidence_csv ?? null;

    // insert into complaints (incident_id FK links to incidents.incident_id)
    $sql = "INSERT INTO complaints
      (complaint_code, incident_id, title, description, location, reporter_name, reporter_contact, evidence_csv, status, created_at)
      VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";
    $stmt = $conn->prepare($sql);
    if (!$stmt) throw new Exception('Prepare failed (complaints): ' . $conn->error);

    // generate a complaint_code based on incident id for now (it can be based on complaintId later)
    // We'll set a temporary code now and update it after we know complaint_id (optional)
    $tempCode = 'TEMP-' . time();

    $stmt->bind_param('sisssssss',
        $tempCode,
        $incidentId,
        $title,
        $desc,
        $loc,
        $reporter_name,
        $reporter_contact,
        $evidence_csv,
        $status
    );
    if (!$stmt->execute()) {
        $conn->rollback();
        throw new Exception('Execute failed (complaints insert): ' . $stmt->error);
    }

    $complaintId = $conn->insert_id;
    $stmt->close();

    // now generate final complaint_code based on complaintId (clean)
    $complaintCode = make_complaint_code($complaintId);

    // update the complaint_code in that row
    $u = $conn->prepare("UPDATE complaints SET complaint_code = ? WHERE complaint_id = ?");
    if (!$u) { $conn->rollback(); throw new Exception('Prepare failed (update code): '.$conn->error); }
    $u->bind_param('si', $complaintCode, $complaintId);
    if (!$u->execute()) { $u->close(); $conn->rollback(); throw new Exception('Execute failed (update code): '.$u->error); }
    $u->close();

    // commit everything
    $conn->commit();

    // return both ids/code to the caller (example JSON)
    echo json_encode([
      'success' => true,
      'incident_id' => (int)$incidentId,
      'complaint_id' => (int)$complaintId,
      'complaint_code' => $complaintCode
    ]);
    exit;

} catch (Exception $e) {
    // rollback if in transaction
    if ($conn->errno !== 0 && $conn->in_transaction) {
        $conn->rollback();
    }
    error_log('Dual insert error: '.$e->getMessage());
    http_response_code(500);
    echo json_encode(['success'=>false,'error'=>'Server error while creating complaint']);
    exit;
}

    } else {
        throw new Exception('No DB connection ($conn or $pdo) found in db.php');
    }

    echo json_encode(['success' => true, 'incident_id' => $insertedId]);
} catch (Exception $e) {
    http_response_code(500);
    // log server-side
    file_put_contents(__DIR__ . '/error_log.txt', date('c') . " | " . $e->getMessage() . "\n", FILE_APPEND);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
