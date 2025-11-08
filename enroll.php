<?php
// enroll.php
require_once 'core/database.php';
$db = get_db_connection();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FCMB Biometric Enrollment - Brass Road Aba</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <img src="assets/images/fcmb_logo.png" alt="FCMB Logo">
            <h1>Biometric Enrollment System</h1>
            <div class="branch-info">
                Brass Road Branch, Aba<br>
                Enrollment Workstation
            </div>
        </div>

        <div class="tabs">
            <a href="index.php">AUTHENTICATION</a>
            <a href="enroll.php" class="active">ENROLLMENT</a>
        </div>

        <div id="message-area" class="message" style="display: none;"></div>

        <h2>New User / Customer Enrollment</h2>
        <form id="enrollForm" enctype="multipart/form-data">
            <div class="form-group">
                <label for="account_number">Account Number (BVN/NIN Reference)</label>
                <input type="text" id="account_number" name="account_number" required placeholder="Enter customer's Account Number">
            </div>
            <div class="form-group">
                <label for="full_name">Full Name</label>
                <input type="text" id="full_name" name="full_name" required placeholder="Enter customer's full name">
            </div>
            <div class="form-group">
                <label for="phone">Phone Number</label>
                <input type="text" id="phone" name="phone" placeholder="Optional Phone Number">
            </div>

            <div class="biometric-capture-area">
                <div class="biometric-icon enroll"></div>
                <p><strong>Step 1: Upload Fingerprint Scan (Simulation)</strong></p>
                <div class="form-group">
                    <input type="file" id="fingerprint_file" name="fingerprint_file" accept="image/png, image/jpeg" required>
                    <img id="fingerprint-preview" src="" alt="Fingerprint Preview" style="display: none;">
                </div>
                <p>Simulating the capture and extraction of **Biometric Template**.</p>
            </div>

            <button type="submit" id="enrollButton">Register and Enroll Template</button>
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

        document.getElementById('enrollForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const form = e.target;
            const formData = new FormData(form);
            const messageArea = document.getElementById('message-area');
            const enrollButton = document.getElementById('enrollButton');

            messageArea.style.display = 'none';
            enrollButton.disabled = true;
            enrollButton.textContent = 'Processing Enrollment...';

            fetch('register.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                messageArea.textContent = data.message;
                messageArea.className = 'message ' + (data.status === 'success' ? 'success' : 'error');
                messageArea.style.display = 'block';
                
                enrollButton.disabled = false;
                enrollButton.textContent = 'Register and Enroll Template';

                if (data.status === 'success') {
                    // Optional: Reset form fields on success
                    form.reset();
                    document.getElementById('fingerprint-preview').style.display = 'none';
                }
            })
            .catch(error => {
                messageArea.textContent = 'An error occurred during enrollment.';
                messageArea.className = 'message error';
                messageArea.style.display = 'block';
                enrollButton.disabled = false;
                enrollButton.textContent = 'Register and Enroll Template';
                console.error('Error:', error);
            });
        });
    </script>
</body>
</html>