<?php
/**
 * security.php - Security Headers & Middleware
 * 
 * Implements HTTP security headers to protect against:
 * - Clickjacking attacks (X-Frame-Options)
 * - MIME-type sniffing (X-Content-Type-Options)
 * - XSS attacks (X-XSS-Protection, Content-Security-Policy)
 * - Man-in-the-middle attacks (HSTS)
 */

/**
 * Set all security headers
 * Call this at the very beginning of each PHP file, before any output
 */
function set_security_headers() {
    // Prevent clickjacking attacks
    header('X-Frame-Options: SAMEORIGIN');

    // Prevent MIME-type sniffing
    header('X-Content-Type-Options: nosniff');

    // Enable XSS protection in older browsers
    header('X-XSS-Protection: 1; mode=block');

    // Content Security Policy - restrict script sources to same origin
    header("Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline' cdn.jsdelivr.net code.jquery.com cdnjs.cloudflare.com stackpath.bootstrapcdn.com; style-src 'self' 'unsafe-inline' stackpath.bootstrapcdn.com use.fontawesome.com; font-src 'self' use.fontawesome.com");

    // Referrer Policy - control referrer information
    header('Referrer-Policy: strict-origin-when-cross-origin');

    // Permissions Policy (formerly Feature Policy)
    header('Permissions-Policy: geolocation=(), microphone=(), camera=()');

    // HSTS (only on HTTPS) - force HTTPS for future requests
    if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
        header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
    }
}

/**
 * Sanitize output to prevent XSS
 * 
 * @param string $text Text to sanitize
 * @return string Sanitized text
 */
function safe_output($text) {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

/**
 * Validate and sanitize URL to prevent open redirect attacks
 * 
 * @param string $url URL to validate
 * @param string $default Default URL if invalid
 * @return string Safe URL
 */
function safe_redirect($url, $default = 'index.php') {
    // Check if URL is a valid relative URL (doesn't start with http/https)
    if (empty($url) || preg_match('/^https?:\/\//i', $url)) {
        return $default;
    }

    return $url;
}

/**
 * Validate HTTP request method
 * 
 * @param string $method Expected method (GET, POST, etc)
 * @return bool True if request method matches
 */
function is_request_method($method) {
    return $_SERVER['REQUEST_METHOD'] === strtoupper($method);
}

/**
 * Validate HTTP POST request
 * 
 * @return bool True if POST request
 */
function is_post_request() {
    return is_request_method('POST');
}

/**
 * Get client IP address (handles proxies)
 * 
 * @return string Client IP address
 */
function get_client_ip() {
    if (!empty($_SERVER['HTTP_CF_CONNECTING_IP'])) {
        $ip = $_SERVER['HTTP_CF_CONNECTING_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ip = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'])[0];
    } else {
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
    }

    return filter_var(trim($ip), FILTER_VALIDATE_IP) ?: 'Unknown';
}

/**
 * Log security event for monitoring
 * 
 * @param string $event Event type (login_success, login_failed, unauthorized_access, etc)
 * @param string $details Additional details
 */
function log_security_event($event, $details = '') {
    $log_file = __DIR__ . '/../../logs/security.log';
    $log_dir = dirname($log_file);

    // Create logs directory if it doesn't exist
    if (!is_dir($log_dir)) {
        mkdir($log_dir, 0755, true);
    }

    $timestamp = date('Y-m-d H:i:s');
    $ip = get_client_ip();
    $user = $_SESSION['username'] ?? 'anonymous';
    $log_message = "[$timestamp] Event: $event | User: $user | IP: $ip | Details: $details\n";

    file_put_contents($log_file, $log_message, FILE_APPEND);
}

/**
 * Rate limiting helper (simple file-based, not for production)
 * For production, use Redis or database
 * 
 * @param string $identifier Unique identifier (IP, user_id, etc)
 * @param int $max_attempts Max attempts allowed
 * @param int $time_window Time window in seconds
 * @return array ['allowed' => bool, 'attempts' => int, 'retry_after' => int]
 */
function check_rate_limit($identifier, $max_attempts = 5, $time_window = 300) {
    $lock_file = __DIR__ . '/../../tmp/rate_limit_' . md5($identifier) . '.lock';
    $lock_dir = dirname($lock_file);

    if (!is_dir($lock_dir)) {
        mkdir($lock_dir, 0755, true);
    }

    $current_time = time();
    $attempts = 0;
    $oldest_attempt = $current_time;

    // Read existing lock file
    if (file_exists($lock_file)) {
        $data = json_decode(file_get_contents($lock_file), true);
        
        if ($data) {
            // Filter out old attempts
            $attempts_data = array_filter($data['attempts'], function($time) use ($current_time, $time_window) {
                return ($current_time - $time) < $time_window;
            });

            $attempts = count($attempts_data);
            $oldest_attempt = min($attempts_data) ?? $current_time;
        }
    }

    // Record new attempt
    if ($attempts < $max_attempts) {
        $attempts_data = $attempts_data ?? [];
        $attempts_data[] = $current_time;

        file_put_contents($lock_file, json_encode(['attempts' => $attempts_data]));
        $allowed = true;
    } else {
        $allowed = false;
    }

    $retry_after = max(0, ($oldest_attempt + $time_window) - $current_time);

    return [
        'allowed' => $allowed,
        'attempts' => $attempts,
        'retry_after' => $retry_after
    ];
}
?>
