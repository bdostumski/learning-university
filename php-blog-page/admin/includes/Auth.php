<?php
/**
 * Auth.php - Authentication & Password Management
 * 
 * Handles user authentication with modern bcrypt password hashing.
 * Replaces deprecated MD5 hashing with industry-standard password_hash().
 */

class Auth {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Hash password using bcrypt (PHP password_hash)
     * 
     * @param string $password Plain text password
     * @return string Hashed password
     */
    public static function hash_password($password) {
        return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
    }

    /**
     * Verify password against bcrypt hash
     * 
     * @param string $password Plain text password to verify
     * @param string $hash Bcrypt hash from database
     * @return bool True if password matches hash
     */
    public static function verify_password($password, $hash) {
        return password_verify($password, $hash);
    }

    /**
     * Login user with username and password
     * 
     * @param string $username Username
     * @param string $password Plain text password
     * @return array ['success' => bool, 'message' => string]
     */
    public function login($username, $password) {
        // Validate inputs
        if (empty(trim($username)) || empty(trim($password))) {
            return [
                'success' => false,
                'message' => 'Username and password are required'
            ];
        }

        try {
            // Query user from database
            $query = $this->pdo->prepare("SELECT user_id, user_name, user_password FROM users WHERE user_name = ?");
            $query->execute([$username]);
            $user = $query->fetch(PDO::FETCH_ASSOC);

            // Check if user exists and password is correct
            if ($user && self::verify_password($password, $user['user_password'])) {
                $_SESSION['logged'] = true;
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['username'] = $user['user_name'];
                $_SESSION['login_time'] = time();

                return [
                    'success' => true,
                    'message' => 'Login successful'
                ];
            } else {
                return [
                    'success' => false,
                    'message' => 'Invalid username or password'
                ];
            }
        } catch (PDOException $e) {
            return [
                'success' => false,
                'message' => 'Database error: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Logout current user
     */
    public function logout() {
        session_unset();
        session_destroy();
    }

    /**
     * Check if user is logged in
     * 
     * @return bool True if user is logged in
     */
    public function is_logged_in() {
        return isset($_SESSION['logged']) && $_SESSION['logged'] === true;
    }

    /**
     * Require user to be logged in, redirect if not
     * 
     * @param string $redirect_to URL to redirect to if not logged in
     */
    public function require_login($redirect_to = 'index.php') {
        if (!$this->is_logged_in()) {
            header("Location: $redirect_to");
            exit();
        }
    }

    /**
     * Get current logged-in user info
     * 
     * @return array|null User data or null if not logged in
     */
    public function get_current_user() {
        if (!$this->is_logged_in()) {
            return null;
        }

        return [
            'user_id' => $_SESSION['user_id'] ?? null,
            'username' => $_SESSION['username'] ?? null,
            'login_time' => $_SESSION['login_time'] ?? null
        ];
    }

    /**
     * Update user password
     * 
     * @param int $user_id User ID
     * @param string $old_password Current password for verification
     * @param string $new_password New password
     * @return array ['success' => bool, 'message' => string]
     */
    public function change_password($user_id, $old_password, $new_password) {
        try {
            // Get current password hash
            $query = $this->pdo->prepare("SELECT user_password FROM users WHERE user_id = ?");
            $query->execute([$user_id]);
            $user = $query->fetch(PDO::FETCH_ASSOC);

            if (!$user) {
                return ['success' => false, 'message' => 'User not found'];
            }

            // Verify old password
            if (!self::verify_password($old_password, $user['user_password'])) {
                return ['success' => false, 'message' => 'Current password is incorrect'];
            }

            // Update with new hashed password
            $new_hash = self::hash_password($new_password);
            $update = $this->pdo->prepare("UPDATE users SET user_password = ? WHERE user_id = ?");
            $update->execute([$new_hash, $user_id]);

            return ['success' => true, 'message' => 'Password changed successfully'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
        }
    }
}
?>
