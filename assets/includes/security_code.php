<?php
// Define a strong, random, 32-byte (256-bit) secret key.
// IMPORTANT: GENERATE YOUR OWN KEY and KEEP IT SECRET. 

// ----------------------------------------------------------------------
// KEY DEFINITION: Reads Key from file to ensure NO MISMATCH
// ----------------------------------------------------------------------
$key_file = __DIR__ . '/key_temp.txt'; // Path to the temporary key file
$key_content = file_get_contents($key_file);

// Validate key content
if ($key_content === false || strlen(trim($key_content)) !== 64) {
    // CRITICAL FAILURE: If the key file is missing, cannot be read, 
    // or does not contain a 64-character hex string, halt execution.
    // This forces the developer to fix the key file immediately.
    trigger_error("FATAL CRYPTO ERROR: Encryption key file 'key_temp.txt' is missing or corrupted. Expected 64 characters, found " . strlen(trim($key_content)) . ".", E_USER_ERROR);
}

// Remove potential whitespace and define the constant
define('ENCRYPTION_KEY', trim($key_content));
// ----------------------------------------------------------------------


// Use a strong, modern cipher
define('CIPHER_METHOD', 'aes-256-cbc');

// ----------------------------------------------------------------------
// CRITICAL CHECK: Ensure OpenSSL extension is loaded
// ----------------------------------------------------------------------
if (!function_exists('openssl_encrypt')) {
    trigger_error("FATAL ERROR: The OpenSSL PHP extension is required for encryption but is not loaded. Please enable 'extension=openssl' in your php.ini file.", E_USER_ERROR);
}
// ----------------------------------------------------------------------

/**
 * Encrypts a string using AES-256-CBC and returns a URL-safe, base64-encoded string
 * containing the IV and the ciphertext.
 *
 * @param string $plaintext The data to encrypt.
 * @return string The encrypted, encoded string.
 */
function safe_encrypt($plaintext)
{
    $key = ENCRYPTION_KEY;
    $iv_length = openssl_cipher_iv_length(CIPHER_METHOD);

    // Generate a secure, random Initialization Vector (IV)
    $iv = openssl_random_pseudo_bytes($iv_length);
    if ($iv === false || strlen($iv) !== $iv_length) {
        trigger_error("Encryption failed: Could not generate a secure Initialization Vector (IV).", E_USER_ERROR);
    }


    // Encrypt the data
    $ciphertext_raw = openssl_encrypt($plaintext, CIPHER_METHOD, $key, $options = OPENSSL_RAW_DATA, $iv);

    if ($ciphertext_raw === false) {
        trigger_error("Encryption failed: openssl_encrypt returned false. Check key/cipher.", E_USER_ERROR);
    }

    // Combine IV and Ciphertext, then base64 encode for transmission
    $output = base64_encode($iv . $ciphertext_raw);

    // Make it URL-safe
    return urlencode($output);
}

/**
 * Decrypts a base64-encoded string (containing IV and Ciphertext) back to plaintext.
 *
 * @param string $encrypted The encrypted, encoded string from the URL.
 * @return string|false The decrypted plaintext or false on failure.
 */
function safe_decrypt($encrypted)
{
    $key = ENCRYPTION_KEY;

    // Decode and separate the IV and Ciphertext
    $decoded = base64_decode(urldecode($encrypted));

    $iv_length = openssl_cipher_iv_length(CIPHER_METHOD);

    // Check if the decoded string is long enough to contain the IV
    if (strlen($decoded) < $iv_length) {
        return false;
    }

    $iv = substr($decoded, 0, $iv_length);
    $ciphertext_raw = substr($decoded, $iv_length);

    // Decrypt the data
    $plaintext = openssl_decrypt($ciphertext_raw, CIPHER_METHOD, $key, $options = OPENSSL_RAW_DATA, $iv);

    // Check if decryption failed
    if ($plaintext === false) {
        return false;
    }

    return $plaintext;
}
