<?php
/**
 * api-response.php - API Response Formatter
 * 
 * Standardized JSON response format for all API endpoints.
 * Ensures consistent structure and proper HTTP status codes.
 */

class ApiResponse {
  
  /**
   * Send a success response
   * 
   * @param mixed $data Response data
   * @param string $message Optional success message
   * @param int $code HTTP status code (default: 200)
   */
  public static function success($data = null, $message = 'Success', $code = 200) {
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode([
      'success' => true,
      'message' => $message,
      'data' => $data,
      'timestamp' => date('Y-m-d H:i:s')
    ]);
    exit;
  }
  
  /**
   * Send an error response
   * 
   * @param string $message Error message
   * @param int $code HTTP status code (default: 400)
   * @param mixed $errors Additional error details
   */
  public static function error($message = 'Error', $code = 400, $errors = null) {
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode([
      'success' => false,
      'message' => $message,
      'errors' => $errors,
      'timestamp' => date('Y-m-d H:i:s')
    ]);
    exit;
  }
  
  /**
   * Send paginated response
   * 
   * @param array $data Items array
   * @param int $page Current page
   * @param int $per_page Items per page
   * @param int $total Total items
   * @param string $message Optional message
   */
  public static function paginated($data, $page, $per_page, $total, $message = 'Success') {
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode([
      'success' => true,
      'message' => $message,
      'data' => $data,
      'pagination' => [
        'page' => (int)$page,
        'per_page' => (int)$per_page,
        'total' => (int)$total,
        'pages' => (int)ceil($total / $per_page)
      ],
      'timestamp' => date('Y-m-d H:i:s')
    ]);
    exit;
  }
}
