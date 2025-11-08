<?php
// register.php
session_start(); // Start session
header('Content-Type: application/json');
require_once 'core/database.php';
require_once 'core/utils.php';

$db = get_db_connection();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_FILES['fingerprint_file'])) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method or missing file.']);
    exit;
}

$account_number = sanitize($_POST['account_number'] ?? '');
$full_name = sanitize($_POST['full_name'] ?? '');
$phone = sanitize($_POST['phone'] ?? '');
$upload_file = $_FILES['fingerprint_file'];

if (empty($account_number) || empty($full_name)) {
    echo json_encode(['status' => 'error', 'message' => 'Account Number and Full Name are required.']);
    exit;
}

try {
    // 1. Extract Biometric Template (Simulation)
    $temp_path = $upload_file['tmp_name'];
    $template_hex = ahash_template_from_image($temp_path);
    
    if (!$template_hex) {
        log_event($db, null, 'enroll', 'failure', null, 'Template extraction failed for file upload.');
        echo json_encode(['status' => 'error', 'message' => 'Failed to process fingerprint image. Ensure it is a valid PNG/JPG.']);
        exit;
    }

    // 2. Encrypt the Template
    $encrypted_template = encrypt_template($template_hex);
    if (!$encrypted_template) {
        log_event($db, null, 'enroll', 'failure', null, 'Encryption failed.');
        echo json_encode(['status' => 'error', 'message' => 'A security error occurred during template storage.']);
        exit;
    }

    // Start Transaction
    $db->beginTransaction();

    // 3. Insert or Update User
    $stmt_user = $db->prepare("INSERT INTO users (account_number, full_name, phone) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE full_name=?, phone=?");
    $stmt_user->execute([$account_number, $full_name, $phone, $full_name, $phone]);
    
    $user_id = $db->lastInsertId() ?: (
        $db->query("SELECT id FROM users WHERE account_number = '$account_number'")->fetchColumn()
    );
    
    // 4. Invalidate old templates and insert new template
    $device_id = $db->query("SELECT id FROM devices WHERE device_uuid = '".BRANCH_DEVICE_UUID."'")->fetchColumn();
    
    $stmt_deactivate = $db->prepare("UPDATE biometric_templates SET is_active = 0 WHERE user_id = ? AND is_active = 1");
    $stmt_deactivate->execute([$user_id]);

    $stmt_template = $db->prepare("INSERT INTO biometric_templates (user_id, device_id, template_hex, template_type) VALUES (?, ?, ?, ?)");
    $stmt_template->execute([$user_id, $device_id, $encrypted_template, 'ahash_v1']);
    
    // 5. Commit and Log
    $db->commit();
    log_event($db, $user_id, 'enroll', 'success', null, 'New aHash template enrolled successfully.');

    echo json_encode(['status' => 'success', 'message' => 'Enrollment successful! Template stored securely.']);

} catch (PDOException $e) {
    $db->rollBack();
    log_event($db, null, 'enroll', 'failure', null, 'DB Error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Database error: Account registration failed.']);
} catch (Exception $e) {
    log_event($db, null, 'enroll', 'failure', null, 'System Error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'System error: ' . $e->getMessage()]);
}
?>