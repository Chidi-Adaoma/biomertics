<?php

session_start();
header('Content-Type: application/json');
require_once 'core/database.php';
require_once 'core/utils.php';

$db = get_db_connection();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_FILES['fingerprint_file'])) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Invalid request or missing file.']);
    exit;
}

$account_number = sanitize($_POST['account_number'] ?? '');
$upload_file = $_FILES['fingerprint_file'];
$user_id = null;
$log_details = '';

if (empty($account_number)) {
    echo json_encode(['status' => 'error', 'message' => 'Account Number is required for verification.']);
    exit;
}

try {
    // 1. Get User ID
    $stmt_user = $db->prepare("SELECT id, full_name FROM users WHERE account_number = ?");
    $stmt_user->execute([$account_number]);
    $user = $stmt_user->fetch();
    
    if (!$user) {
        log_event($db, null, 'auth_attempt', 'failure', 64, 'Account not found: ' . $account_number);
        echo json_encode(['status' => 'error', 'message' => 'Verification Failed: Account not found in system.']);
        exit;
    }
    $user_id = $user['id'];
    $log_details = "User: " . $user['full_name'];

    $temp_path = $upload_file['tmp_name'];
    $present_template_hex = ahash_template_from_image($temp_path);
    
    if (!$present_template_hex) {
        log_event($db, $user_id, 'auth_attempt', 'failure', 64, 'Template extraction failed from presented image.');
        echo json_encode(['status' => 'error', 'message' => 'Verification Failed: Could not process presented fingerprint image.']);
        exit;
    }

    // 3. Retrieve Active Template from DB
    $stmt_template = $db->prepare("SELECT template_hex FROM biometric_templates WHERE user_id = ? AND is_active = 1 AND template_type = 'ahash_v1' ORDER BY created_at DESC LIMIT 1");
    $stmt_template->execute([$user_id]);
    $stored_template = $stmt_template->fetchColumn();

    if (!$stored_template) {
        log_event($db, $user_id, 'auth_attempt', 'failure', 64, 'No active biometric template found.');
        echo json_encode(['status' => 'error', 'message' => 'Verification Failed: No active biometric template enrolled for this account.']);
        exit;
    }

    // 4. Decrypt and Match
    $stored_template_hex = decrypt_template($stored_template);
    if (!$stored_template_hex) {
        log_event($db, $user_id, 'auth_attempt', 'failure', 64, 'Template decryption/integrity check failed.');
        echo json_encode(['status' => 'error', 'message' => 'Verification Failed: Stored template is corrupted or tampered.']);
        exit;
    }

    $hamming_distance = calculate_hamming_distance($present_template_hex, $stored_template_hex);
    
    if ($hamming_distance <= MAX_HAMMING_DISTANCE) {

        $stmt_balance = $db->prepare("SELECT balance, currency FROM balances WHERE account_number = ?");
        $stmt_balance->execute([$account_number]);
        $balance_data = $stmt_balance->fetch();
        
        $balance_display = $balance_data ? 
                           $balance_data['currency'] . ' ' . number_format($balance_data['balance'], 2) : 
                           'NGN 0.00 (Balance N/A)';

        log_event($db, $user_id, 'auth_attempt', 'success', $hamming_distance, $log_details);
        
        // 6. CRITICAL: SAVE AUTH DATA TO PHP SESSION (SERVER-SIDE)
        $_SESSION['auth_data'] = json_encode([
            'status' => 'success',
            'user_name' => $user['full_name'],
            'account_number' => $account_number,
            'account_balance' => $balance_display
        ]);
        
        
        echo json_encode([
            'status' => 'success', 
            'message' => 'Authentication Successful! Redirecting to Teller Console...', 
            'score' => $hamming_distance,
            'threshold' => MAX_HAMMING_DISTANCE
        ]);
    } else {
       
        
        log_event($db, $user_id, 'auth_attempt', 'failure', $hamming_distance, $log_details);
        echo json_encode([
            'status' => 'error', 
            'message' => 'Authentication Failed. Identity mismatch.', 
            'score' => $hamming_distance,
            'threshold' => MAX_HAMMING_DISTANCE
        ]);
    }

} catch (PDOException $e) {
    log_event($db, $user_id, 'auth_attempt', 'failure', 64, 'DB Error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Database system error during verification. Details: ' . $e->getMessage()]);
} catch (Exception $e) {
    log_event($db, $user_id, 'auth_attempt', 'failure', 64, 'System Error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'System error: ' . $e->getMessage()]);
}
?>