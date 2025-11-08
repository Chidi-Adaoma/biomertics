<?php
// core/utils.php
require_once 'config.php';


function ahash_template_from_image($filepath) {
    if (!file_exists($filepath)) {
        return false;
    }

    $size = AHASH_SIZE; 
    $total_size = $size * $size; 

    // Load the image based on type
    $type = exif_imagetype($filepath);
    if ($type === IMAGETYPE_JPEG) {
        $img = imagecreatefromjpeg($filepath);
    } elseif ($type === IMAGETYPE_PNG) {
        $img = imagecreatefrompng($filepath);
    } else {
        return false; 
    }

    if (!$img) return false;

    
    $resized = imagecreatetruecolor($size, $size);
    imagecopyresampled($resized, $img, 0, 0, 0, 0, $size, $size, imagesx($img), imagesy($img));
    imagedestroy($img);
    
    // Convert to grayscale for consistent averaging
    imagefilter($resized, IMG_FILTER_GRAYSCALE);

    // 2. Calculate the average pixel value
    $total_sum = 0;
    for ($x = 0; $x < $size; $x++) {
        for ($y = 0; $y < $size; $y++) {
            $rgb = imagecolorat($resized, $x, $y);
            // Since we applied a grayscale filter, we can just use the red component (they are equal)
            $grayscale = ($rgb >> 16) & 0xFF; 
            $total_sum += $grayscale;
        }
    }
    
    $average = floor($total_sum / $total_size);

    // 3. Create the 64-bit binary hash: 1 if pixel > average, 0 otherwise
    $hash = '';
    for ($x = 0; $x < $size; $x++) {
        for ($y = 0; $y < $size; $y++) {
            $rgb = imagecolorat($resized, $x, $y);
            $grayscale = ($rgb >> 16) & 0xFF; // Get grayscale value
            $hash .= ($grayscale > $average) ? '1' : '0';
        }
    }
    imagedestroy($resized);

    // 4. Convert the 64-bit binary string to a 16-character hexadecimal string
    // FIX for Fatal error: dechex() because bindec($hash) results in a float
    // Split the 64-bit binary hash into two 32-bit chunks for safe conversion.
    $hash_part1 = substr($hash, 0, 32);
    $hash_part2 = substr($hash, 32, 32);
    
    // Convert both parts using base_convert (binary to hexadecimal)
    $hex1 = base_convert($hash_part1, 2, 16);
    $hex2 = base_convert($hash_part2, 2, 16);
    
    // Pad the second half (32 bits = 8 hex chars)
    $hex2 = str_pad($hex2, 8, '0', STR_PAD_LEFT);
    
    // Pad the first half (up to 8 hex chars)
    $hex1 = str_pad($hex1, 8, '0', STR_PAD_LEFT); 
    
    // Combine and return the full 16-character hex template
    return $hex1 . $hex2;
}

/**
 * Hamming Distance Calculation (Matching Score)
 * Measures the difference between two aHash templates (64 bits).
 */
function calculate_hamming_distance($template1_hex, $template2_hex) {
    if (strlen($template1_hex) !== strlen($template2_hex)) {
        return 64; // Templates are not the same length
    }

    // Convert hex to binary strings
    $bin1 = hex2bin_str($template1_hex);
    $bin2 = hex2bin_str($template2_hex);
    
    // Check lengths after conversion (should be 64)
    if (strlen($bin1) !== strlen($bin2) || strlen($bin1) !== 64) {
        return 64;
    }

    $distance = 0;
    $length = strlen($bin1);

    // XOR the strings and count the set bits (Hamming Weight)
    for ($i = 0; $i < $length; $i++) {
        if ($bin1[$i] !== $bin2[$i]) {
            $distance++;
        }
    }
    return $distance;
}

// Utility to convert hex to binary string (needed for hamming)
function hex2bin_str($hex) {
    $bin = '';
    for($i=0; $i<strlen($hex); $i++) {
        // base_convert is safe for individual hex chars (4 bits)
        $bin .= str_pad(base_convert($hex[$i], 16, 2), 4, '0', STR_PAD_LEFT);
    }
    return $bin;
}

/**
 * Secure AES-256 Encryption/Decryption (Template Storage)
 * Encrypts the aHash template before storing it in the database.
 */
function encrypt_template($plaintext) {
    $cipher = ENCRYPT_METHOD;
    $key = AUTH_KEY;
    $ivlen = openssl_cipher_iv_length($cipher);
    $iv = openssl_random_pseudo_bytes($ivlen);
    $ciphertext_raw = openssl_encrypt($plaintext, $cipher, $key, $options=OPENSSL_RAW_DATA, $iv);
    $hmac = hash_hmac('sha256', $ciphertext_raw, $key, $as_binary=true);
    // Store IV, HMAC, and Ciphertext together (Base64 encoded for safe storage)
    return base64_encode($iv . $hmac . $ciphertext_raw);
}

function decrypt_template($ciphertext_b64) {
    $cipher = ENCRYPT_METHOD;
    $key = AUTH_KEY;
    $c = base64_decode($ciphertext_b64);
    $ivlen = openssl_cipher_iv_length($cipher);
    $iv = substr($c, 0, $ivlen);
    $sha2len = 32; // SHA-256 output length in bytes
    $hmac = substr($c, $ivlen, $sha2len);
    $ciphertext_raw = substr($c, $ivlen + $sha2len);
    
    $plaintext = openssl_decrypt($ciphertext_raw, $cipher, $key, $options=OPENSSL_RAW_DATA, $iv);
    
    // Check HMAC integrity
    $calcmac = hash_hmac('sha256', $ciphertext_raw, $key, $as_binary=true);
    
    if (hash_equals($hmac, $calcmac)) {
        return $plaintext;
    }
    return false; // HMAC verification failed (data tampered)
}
?>