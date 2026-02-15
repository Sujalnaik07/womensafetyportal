<?php
// delete_incident.php - robust hard-delete that does not assume specific columns
// Debugging on for now; remove in production.
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header('Content-Type: application/json; charset=utf-8');

$logFile = __DIR__ . '/error_log.txt';
function logit($msg) {
    global $logFile;
    file_put_contents($logFile, date('c') . " | " . $msg . PHP_EOL, FILE_APPEND);
}

try {
    // require DB connection - must define either $conn (mysqli) or $pdo (PDO)
    $dbPath = __DIR__ . '/db.php';
    if (!file_exists($dbPath)) {
        throw new Exception("db.php not found at expected path: $dbPath");
    }
    require $dbPath;

    // parse input JSON
    $raw = file_get_contents('php://input');
    $input = @json_decode($raw, true);
    $incidentId = isset($input['incident_id']) ? (int)$input['incident_id'] : 0;
    if ($incidentId <= 0) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'incident_id required and must be > 0', 'received' => $input ?: $raw]);
        exit;
    }

    // helper to find an evidence-like field from an associative row
    $findEvidenceField = function(array $row) {
        foreach ($row as $col => $val) {
            $c = strtolower($col);
            if (strpos($c, 'evidence') !== false || strpos($c, 'file') !== false || strpos($c, 'attachment') !== false || strpos($c, 'evidence_csv') !== false || strpos($c, 'files') !== false) {
                return $col;
            }
        }
        return null;
    };

    if (isset($conn) && $conn instanceof mysqli) {
        // mysqli path
        if (!@$conn->begin_transaction()) {
            if (!@mysqli_begin_transaction($conn)) {
                // continue anyway — we'll attempt queries and rollback on failure
            }
        }

        // SELECT * to get any column names safely
        $stmt = $conn->prepare("SELECT * FROM incidents WHERE incident_id = ? LIMIT 1");
        if (!$stmt) throw new Exception("Prepare failed (select incident): " . $conn->error);
        $stmt->bind_param('i', $incidentId);
        $stmt->execute();
        $res = $stmt->get_result();
        $row = $res ? $res->fetch_assoc() : null;
        $stmt->close();

        $evField = null;
        $evValue = null;
        if ($row) {
            $evField = $findEvidenceField($row);
            if ($evField) $evValue = $row[$evField];
        }

        // best-effort delete related tables; ignore if they don't exist
        // using @ to suppress warnings — we'll log on exceptions
        @ $conn->query("DELETE FROM incident_updates WHERE incident_id = " . (int)$incidentId);
        @ $conn->query("DELETE FROM complaint_updates WHERE complaint_id = " . (int)$incidentId);

        // delete main incident row
        $stmt = $conn->prepare("DELETE FROM incidents WHERE incident_id = ? LIMIT 1");
        if (!$stmt) {
            @mysqli_rollback($conn);
            throw new Exception("Prepare failed (delete incident): " . $conn->error);
        }
        $stmt->bind_param('i', $incidentId);
        if (!$stmt->execute()) {
            @mysqli_rollback($conn);
            throw new Exception("Execute failed (delete incident): " . $stmt->error);
        }
        $stmt->close();

        if (!@ $conn->commit()) {
            @mysqli_commit($conn); // try commit
        }

        // delete files if we found any evidence-like field and files listed
        if (!empty($evValue)) {
            $files = array_filter(array_map('trim', explode(',', $evValue)));
            $uploadDir = __DIR__ . '/uploads/';
            foreach ($files as $f) {
                $p = $uploadDir . $f;
                if (is_file($p)) @unlink($p);
            }
        }

        echo json_encode(['success' => true]);
        exit;
    } elseif (isset($pdo) && $pdo instanceof PDO) {
        // PDO path
        $pdo->beginTransaction();

        $stmt = $pdo->prepare("SELECT * FROM incidents WHERE incident_id = ? LIMIT 1");
        $stmt->execute([$incidentId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        $evField = null;
        $evValue = null;
        if ($row) {
            $evField = $findEvidenceField($row);
            if ($evField) $evValue = $row[$evField];
        }

        // delete related updates (if tables exist) - best-effort
        try { $pdo->prepare("DELETE FROM incident_updates WHERE incident_id = ?")->execute([$incidentId]); } catch(Exception $e) { /* ignore */ }
        try { $pdo->prepare("DELETE FROM complaint_updates WHERE complaint_id = ?")->execute([$incidentId]); } catch(Exception $e) { /* ignore */ }

        // delete incident row
        $stmt = $pdo->prepare("DELETE FROM incidents WHERE incident_id = ? LIMIT 1");
        $stmt->execute([$incidentId]);

        $pdo->commit();

        if (!empty($evValue)) {
            $files = array_filter(array_map('trim', explode(',', $evValue)));
            $uploadDir = __DIR__ . '/uploads/';
            foreach ($files as $f) {
                $p = $uploadDir . $f;
                if (is_file($p)) @unlink($p);
            }
        }

        echo json_encode(['success' => true]);
        exit;
    } else {
        throw new Exception('No DB connection found. db.php must set $conn (mysqli) or $pdo (PDO).');
    }

} catch (Exception $e) {
    // Attempt safe rollback
    if (isset($conn) && $conn instanceof mysqli) { @mysqli_rollback($conn); }
    if (isset($pdo) && $pdo instanceof PDO) { try { if ($pdo->inTransaction()) $pdo->rollBack(); } catch(Exception $ex) {} }

    // Log and return debug detail so you can see what's wrong (remove 'detail' later)
    logit("delete_incident.php error: " . $e->getMessage() . " | input: " . substr($raw ?? '', 0, 200));
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Server error deleting incident', 'detail' => $e->getMessage()]);
    exit;
}