<?php
  /**
   * connection.php - Database Configuration & Connection
   * 
   * Establishes PDO connection to PostgreSQL database.
   * Reads database credentials from environment variables (.env file).
   * Handles connection exceptions and terminates on failure.
   */

  // Load security headers and helpers
  require_once __DIR__ . '/security.php';
  set_security_headers();

  // Load environment variables from .env file if it exists
  if (file_exists(__DIR__ . '/../../.env')) {
    $env_vars = parse_ini_file(__DIR__ . '/../../.env');
    foreach ($env_vars as $key => $value) {
      putenv("$key=$value");
    }
  }

  // Read database configuration from environment variables
  $db_host = getenv('DB_HOST') ?: 'postgres';
  $db_port = getenv('DB_PORT') ?: '5432';
  $db_name = getenv('DB_NAME') ?: 'blog_db';
  $db_user = getenv('DB_USER') ?: 'user';
  $db_password = getenv('DB_PASSWORD') ?: 'password';

  // Build DSN (Data Source Name) for PDO connection
  $dsn = "pgsql:host=$db_host;port=$db_port;dbname=$db_name";

  // Attempt database connection with error handling
  try {
    $pdo = new PDO($dsn, $db_user, $db_password);
    // Set error mode to throw exceptions on error
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  } catch(PDOException $e) {
    exit('Database error: ' . $e->getMessage());
  }

?>
