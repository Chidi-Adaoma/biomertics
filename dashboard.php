<?php
// dashboard.php
session_start();
require_once 'core/database.php';



$auth_data_json = isset($_SESSION['auth_data']) ? $_SESSION['auth_data'] : '';
$auth_data = json_decode($auth_data_json, true);


if (!isset($auth_data['status']) || $auth_data['status'] !== 'success') {
   
    header('Location: index.php');
    exit;
}

$user_name = $auth_data['user_name'] ?? 'Customer';
$account_number = $auth_data['account_number'] ?? 'N/A';
$account_balance = $auth_data['account_balance'] ?? 'NGN 0.00';


unset($_SESSION['auth_data']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Teller Dashboard - FCMB</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .dashboard-grid {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 30px;
            margin-top: 30px;
        }
        .user-panel {
            background-color: var(--fcmb-blue);
            color: white;
            padding: 20px;
            border-radius: 8px;
        }
        .user-panel h3 {
            border-bottom: 2px solid var(--fcmb-yellow);
            padding-bottom: 10px;
            margin-bottom: 15px;
            font-weight: 300;
        }
        .balance-card {
            background-color: #fff;
            color: var(--fcmb-blue);
            padding: 30px;
            border-radius: 8px;
            border: 1px solid var(--fcmb-blue);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        .balance-card h2 {
            font-size: 1.2em;
            margin-bottom: 10px;
            color: #666;
        }
        .balance-amount {
            font-size: 3em;
            font-weight: bold;
            color: var(--success-green);
        }
        .btn-logout {
            background-color: var(--error-red);
            margin-top: 30px;
        }
        .btn-logout:hover {
            background-color: #a0312d;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <img src="logo.jpeg" alt="FCMB Logo">
            <h1>Teller Secure Console</h1>
            <div class="branch-info">
                Brass Road Branch, Aba<br>
                Biometric Session Active
            </div>
        </div>

        <div class="dashboard-grid">
            <div class="user-panel">
                <h3>Customer Details</h3>
                <p><strong>Name:</strong> <?= htmlspecialchars($user_name) ?></p>
                <p><strong>Account No:</strong> <?= htmlspecialchars($account_number) ?></p>
                <p><strong>Verification Method:</strong> Biometric Match</p>
                <p><strong>Workstation Time:</strong> <?= date('H:i:s') ?></p>
            </div>

            <div class="balance-card">
                <h2>Verified Account Balance</h2>
                <p class="balance-amount"><?= htmlspecialchars($account_balance) ?></p>
                <p style="color: #999; margin-top: 15px;">*Data retrieved from simulated Core Banking System (CBS) after successful biometric authorization.</p>
            </div>
        </div>

        <button class="btn-logout" onclick="window.location.href='index.php'">End Session / Logout</button>
    </div>
    
  
</body>
</html>