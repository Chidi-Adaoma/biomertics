<?php
// index.php
session_start(); // Start session for potential future PHP-side session handling
require_once 'core/database.php';
$db = get_db_connection();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FCMB Biometric Authentication - Brass Road Aba</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <img src="logo.jpeg" alt="FCMB Logo">
            <h1>Biometric Authentication System</h1>
            <div class="branch-info">
                Brass Road Branch, Aba<br>
                Teller Workstation
            </div>
        </div>

        <div class="tabs">
            <a href="teller.php" class="active">AUTHENTICATION</a>
            <a href="enroll.php">ENROLLMENT</a>
        </div>

        <div id="message-area" class="message" style="display: none;"></div>

        <h2>Customer/Teller Verification</h2>
        <form id="verifyForm" enctype="multipart/form-data">
            <div class="form-group">
                <label for="account_number">Account Number / User ID</label>
                <input type="text" id="account_number" name="account_number" required placeholder="Enter Account Number or User ID">
            </div>

            <div class="biometric-capture-area">
                <div class="biometric-icon verify"></div>
                <p><strong>Step 1: Upload Fingerprint Scan (Simulation)</strong></p>
                <div class="form-group">
                    <input type="file" id="fingerprint_file" name="fingerprint_file" accept="image/png, image/jpeg" required>
                    <img id="fingerprint-preview" src="" alt="Fingerprint Preview" style="display: none;">
                </div>
            </div>

            <button type="submit" id="verifyButton">Verify Identity</button>
        </form>
    </div>

    <script>
        document.getElementById('fingerprint_file').addEventListener('change', function(e) {
            const preview = document.getElementById('fingerprint-preview');
            const file = e.target.files[0];
            if (file) {
                preview.src = URL.createObjectURL(file);
                preview.style.display = 'block';
            } else {
                preview.style.display = 'none';
            }
        });

        document.getElementById('verifyForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const form = e.target;
            const formData = new FormData(form);
            const messageArea = document.getElementById('message-area');
            const verifyButton = document.getElementById('verifyButton');

            messageArea.style.display = 'none';
            verifyButton.disabled = true;
            verifyButton.textContent = 'Verifying... Please Wait.';

            fetch('verify.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                messageArea.textContent = data.message;
                messageArea.className = 'message ' + (data.status === 'success' ? 'success' : 'error');
                messageArea.style.display = 'block';
                
                // Clear file input after attempt
                document.getElementById('fingerprint_file').value = '';
                document.getElementById('fingerprint-preview').style.display = 'none';

                verifyButton.disabled = false;
                verifyButton.textContent = 'Verify Identity';

                if (data.status === 'success') {
                 
                    sessionStorage.setItem('auth_data', JSON.stringify({
                        status: 'success',
                        user_name: data.user_name,
                        account_balance: data.account_balance,
                        account_number: formData.get('account_number')
                    }));

                      setTimeout(function() {
                     window.location.href = 'dashboard.php';
                    }, 500); 

                } else {
                    console.log('Authentication Failed. Score:', data.score);
                }
            })
            .catch(error => {
                messageArea.textContent = 'An error occurred during verification.';
                messageArea.className = 'message error';
                messageArea.style.display = 'block';
                verifyButton.disabled = false;
                verifyButton.textContent = 'Verify Identity';
                console.error('Error:', error);
            });
        });
    </script>
</body>
</html>