<?php
// core/config.php
date_default_timezone_set('Africa/Lagos');

// Database Credentials
define('DB_HOST', 'localhost');
define('DB_NAME', 'bank_biometrics');
define('DB_USER', 'root'); 
define('DB_PASS', '');    

// Security & Hashing
define('AUTH_KEY', 'MpbSpNBXvtYhS32W4CFYDlGXvZLdlfSPGtEbtgg89H8='); 
define('ENCRYPT_METHOD', 'aes-256-cbc');

// Simulation Constants
define('AHASH_SIZE', 8); 
define('MAX_HAMMING_DISTANCE', 10); 


define('BRANCH_DEVICE_UUID', 'FCMB-ABA-BRASS-WKS-001');


function sanitize($input) {
    return htmlspecialchars(strip_tags(trim($input)));
}

// Function to log a successful or failed action
function log_event($db, $user_id, $event_type, $result, $score = null, $details = '') {
    $stmt = $db->prepare("INSERT INTO biometric_logs (user_id, device_id, event_type, result, score, details) VALUES (?, (SELECT id FROM devices WHERE device_uuid = ?), ?, ?, ?, ?)");
    $stmt->execute([
        $user_id,
        BRANCH_DEVICE_UUID,
        $event_type,
        $result,
        $score,
        $details
    ]);
}
?>