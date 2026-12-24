<?php
/**
 * helpers.php - Utility Functions
 * 
 * Collection of reusable helper functions for common tasks across the application.
 * Includes security functions (HTML escaping, CSRF protection), authentication,
 * formatting, and file validation utilities.
 */

/**
 * Escape HTML special characters for safe output
 *
 * @param string $text remove html special characters
 * @return string escaped html text
 */
function escape_html($text) {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

/**
 * Generate a CSRF token and store in session
 *
 * @return string session csrf token
 */
function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Validate CSRF token from POST request
 *
 * @param string csrf session token
 * @return boolean is csrf session token valid
 */
function validate_csrf_token($token) {
    if (empty($_SESSION['csrf_token']) || $token !== $_SESSION['csrf_token']) {
        return false;
    }
    // Regenerate after use for extra security
    unset($_SESSION['csrf_token']);
    return true;
}

/**
 * Output CSRF token as hidden input (for forms)
 *
 * @return html hidden input with genarated csrf token
 */
function csrf_token_field() {
    $token = generate_csrf_token();
    return '<input type="hidden" name="csrf_token" value="' . escape_html($token) . '">';
}

/**
 * Format date for display
 *
 * @param string date
 * @return string formated date 
 */
function format_date($date_string) {
    return date('F d, Y', strtotime($date_string));
}

/**
 * Truncate text to specified length
 *
 * @param string text
 * @param integer length
 * @return string cutted by the length size
 */
function truncate_text($text, $length = 100) {
    if (strlen($text) > $length) {
        return substr($text, 0, $length) . '...';
    }
    return $text;
}

/**
 * Validate file upload - check if it's a real image
 *
 * @param string file tmp
 * @param string file name
 * @return boolean is valid image file
 */
function is_valid_image_file($file_tmp, $file_name) {
    $allowed_extensions = array('jpg', 'jpeg', 'png', 'gif');
    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    
    if (!in_array($file_ext, $allowed_extensions)) {
        return false;
    }
    
    // Verify it's actually an image using getimagesize
    if (!getimagesize($file_tmp)) {
        return false;
    }
    
    return true;
}

/**
 * Generate unique filename for uploaded file
 *
 * @param string original filename
 * @return string unique filename
 */
function generate_unique_filename($original_name) {
    $extension = pathinfo($original_name, PATHINFO_EXTENSION);
    $basename = pathinfo($original_name, PATHINFO_FILENAME);
    return $basename . '_' . microtime(true) . '.' . $extension;
}

/**
 * Validate required field - check if value is not empty
 * 
 * @param mixed $value The value to validate
 * @return bool True if field has value, false if empty
 */
function validate_required($value) {
    return !empty(trim((string)$value));
}

/**
 * Validate string length
 * 
 * @param string $value The string to validate
 * @param int $min Minimum length (default: 1)
 * @param int $max Maximum length (default: PHP_INT_MAX)
 * @return bool True if length is within range
 */
function validate_string_length($value, $min = 1, $max = PHP_INT_MAX) {
    $length = strlen(trim((string)$value));
    return $length >= $min && $length <= $max;
}

/**
 * Validate positive integer
 * 
 * @param mixed $value The value to validate
 * @param int $min Minimum value (default: 1)
 * @return bool True if valid positive integer
 */
function validate_positive_integer($value, $min = 1) {
    if (!is_numeric($value)) {
        return false;
    }
    
    $int_value = (int)$value;
    
    // Check if original value matches integer conversion (no decimal loss)
    if ((string)$int_value !== (string)$value) {
        return false;
    }
    
    return $int_value >= $min && $int_value <= PHP_INT_MAX;
}

/**
 * Sanitize string input - trim and remove extra whitespace
 * 
 * @param string $value The string to sanitize
 * @return string Sanitized string
 */
function sanitize_string($value) {
    $value = (string)$value;
    $value = trim($value);
    $value = preg_replace('/\s+/', ' ', $value);
    return $value;
}

/**
 * Sanitize input - strip tags and trim whitespace
 * 
 * @param string $value The value to sanitize
 * @return string Sanitized value
 */
function sanitize_input($value) {
    return strip_tags(sanitize_string($value));
}

/**
 * Sanitize multiline text (preserve line breaks, remove tags)
 * 
 * @param string $value The text to sanitize
 * @return string Sanitized text with line breaks preserved
 */
function sanitize_text($value) {
    $value = (string)$value;
    $value = strip_tags($value);
    $value = trim($value);
    return $value;
}

