<?php
/**
 * api/index.php - REST API Handler
 * 
 * Main entry point for all API requests.
 * Routes requests to appropriate handlers based on resource and method.
 * 
 * API Endpoints:
 * AUTH:
 * POST   /api/auth/login            - Login with username and password
 * POST   /api/auth/logout           - Logout current user
 * GET    /api/auth/me               - Get current user info
 * POST   /api/auth/change-password  - Change password
 * 
 * ARTICLES:
 * GET    /api/articles              - List all articles (with pagination)
 * GET    /api/articles/:id          - Get single article
 * GET    /api/articles/search?q=term - Search articles
 * POST   /api/articles              - Create new article (admin only)
 * PUT    /api/articles/:id          - Update article (admin only)
 * DELETE /api/articles/:id          - Delete article (admin only)
 */

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

session_start();

require_once __DIR__ . '/../../src/includes/connection.php';
require_once __DIR__ . '/../../src/includes/helpers.php';
require_once __DIR__ . '/../../src/includes/article-model.php';
require_once __DIR__ . '/../../src/includes/article-controller.php';
require_once __DIR__ . '/../../src/includes/api-response.php';
require_once __DIR__ . '/../../src/includes/Auth.php';

$auth = new Auth($pdo);
$article = new Article($pdo);
$controller = new ArticleController($pdo);

// Parse request
$request_method = $_SERVER['REQUEST_METHOD'];
$request_path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$request_path = str_replace('/api/', '', $request_path);
$path_parts = array_filter(explode('/', $request_path));

// Extract resource and id
$resource = $path_parts[0] ?? null;
$id = $path_parts[1] ?? null;

// Get raw input for PUT/POST
$input = json_decode(file_get_contents('php://input'), true) ?? [];

// ROUTES

// ============ AUTHENTICATION ENDPOINTS ============

// 1. POST /api/auth/login - Login with username and password
if ($request_method === 'POST' && $resource === 'auth' && $id === 'login') {
    $username = trim($input['username'] ?? '');
    $password = trim($input['password'] ?? '');
    
    if (empty($username) || empty($password)) {
        http_response_code(400);
        echo json_encode(ApiResponse::error('Username and password are required'));
        exit;
    }
    
    try {
        $result = $auth->login($username, $password);
        
        if ($result['success']) {
            http_response_code(200);
            echo json_encode(ApiResponse::success([
                'user_id' => $_SESSION['user_id'] ?? null,
                'username' => $_SESSION['username'] ?? null,
                'message' => 'Login successful'
            ], 'Login successful'));
        } else {
            http_response_code(401);
            echo json_encode(ApiResponse::error($result['message']));
        }
    } catch(Exception $e) {
        http_response_code(500);
        echo json_encode(ApiResponse::error('Login failed: ' . $e->getMessage()));
    }
    exit;
}

// 2. POST /api/auth/logout - Logout current user
if ($request_method === 'POST' && $resource === 'auth' && $id === 'logout') {
    try {
        $auth->logout();
        http_response_code(200);
        echo json_encode(ApiResponse::success(['message' => 'Logged out successfully'], 'Logout successful'));
    } catch(Exception $e) {
        http_response_code(500);
        echo json_encode(ApiResponse::error('Logout failed: ' . $e->getMessage()));
    }
    exit;
}

// 3. GET /api/auth/me - Get current user info
if ($request_method === 'GET' && $resource === 'auth' && $id === 'me') {
    try {
        $user = $auth->get_current_user();
        
        if ($user) {
            http_response_code(200);
            echo json_encode(ApiResponse::success($user, 'Current user info retrieved'));
        } else {
            http_response_code(401);
            echo json_encode(ApiResponse::error('Not authenticated'));
        }
    } catch(Exception $e) {
        http_response_code(500);
        echo json_encode(ApiResponse::error('Failed to retrieve user: ' . $e->getMessage()));
    }
    exit;
}

// 4. POST /api/auth/change-password - Change password
if ($request_method === 'POST' && $resource === 'auth' && $id === 'change-password') {
    if (!$auth->is_logged_in()) {
        http_response_code(401);
        echo json_encode(ApiResponse::error('Unauthorized - authentication required'));
        exit;
    }
    
    $old_password = trim($input['old_password'] ?? '');
    $new_password = trim($input['new_password'] ?? '');
    
    if (empty($old_password) || empty($new_password)) {
        http_response_code(400);
        echo json_encode(ApiResponse::error('Old password and new password are required'));
        exit;
    }
    
    if (strlen($new_password) < 6) {
        http_response_code(400);
        echo json_encode(ApiResponse::error('New password must be at least 6 characters'));
        exit;
    }
    
    try {
        $user_id = $_SESSION['user_id'];
        $result = $auth->change_password($user_id, $old_password, $new_password);
        
        if ($result['success']) {
            http_response_code(200);
            echo json_encode(ApiResponse::success(['message' => $result['message']], $result['message']));
        } else {
            http_response_code(400);
            echo json_encode(ApiResponse::error($result['message']));
        }
    } catch(Exception $e) {
        http_response_code(500);
        echo json_encode(ApiResponse::error('Failed to change password: ' . $e->getMessage()));
    }
    exit;
}

// ============ ARTICLE ENDPOINTS ============

// 6. GET /api/articles - List all articles (with pagination)
if ($request_method === 'GET' && $resource === 'articles' && !$id) {
    $page = (int)($_GET['page'] ?? 1);
    $limit = (int)($_GET['limit'] ?? 10);
    
    try {
        $result = $article->fetch_all();
        
        if (empty($result)) {
            echo json_encode(ApiResponse::paginated([], 0, $page, $limit));
        } else {
            $total = count($result);
            $offset = ($page - 1) * $limit;
            $paginated = array_slice($result, $offset, $limit);
            echo json_encode(ApiResponse::paginated($paginated, $total, $page, $limit));
        }
    } catch(Exception $e) {
        http_response_code(500);
        echo json_encode(ApiResponse::error('Failed to retrieve articles: ' . $e->getMessage()));
    }
    exit;
}

// 6. GET /api/articles/:id - Get single article
if ($request_method === 'GET' && $resource === 'articles' && $id) {
    try {
        $result = $article->fetch_by_id($id);
        if ($result) {
            echo json_encode(ApiResponse::success($result, 'Article found'));
        } else {
            http_response_code(404);
            echo json_encode(ApiResponse::error('Article not found'));
        }
    } catch(Exception $e) {
        http_response_code(500);
        echo json_encode(ApiResponse::error('Failed to retrieve article: ' . $e->getMessage()));
    }
    exit;
}

// 7. GET /api/articles/search?q=term - Search articles
if ($request_method === 'GET' && $resource === 'articles' && isset($_GET['search'])) {
    $term = $_GET['search'] ?? '';
    if (strlen($term) < 2) {
        http_response_code(400);
        echo json_encode(ApiResponse::error('Search term must be at least 2 characters'));
        exit;
    }
    
    try {
        $results = $article->search($term);
        echo json_encode(ApiResponse::success($results, 'Search results'));
    } catch(Exception $e) {
        http_response_code(500);
        echo json_encode(ApiResponse::error('Search failed: ' . $e->getMessage()));
    }
    exit;
}

// 8. POST /api/articles - Create new article (admin only)
if ($request_method === 'POST' && $resource === 'articles') {
    if (!$auth->is_logged_in()) {
        http_response_code(401);
        echo json_encode(ApiResponse::error('Unauthorized'));
        exit;
    }
    
    $title = trim($input['article_title'] ?? '');
    $content = trim($input['article_content'] ?? '');
    
    if (empty($title) || empty($content)) {
        http_response_code(400);
        echo json_encode(ApiResponse::error('Title and content are required'));
        exit;
    }
    
    try {
        $result = $controller->create_article($title, $content);
        http_response_code(201);
        echo json_encode(ApiResponse::success($result, 'Article created successfully'));
    } catch(Exception $e) {
        http_response_code(500);
        echo json_encode(ApiResponse::error('Failed to create article: ' . $e->getMessage()));
    }
    exit;
}

// 9. PUT /api/articles/:id - Update article (admin only)
if ($request_method === 'PUT' && $resource === 'articles' && $id) {
    if (!$auth->is_logged_in()) {
        http_response_code(401);
        echo json_encode(ApiResponse::error('Unauthorized'));
        exit;
    }
    
    $title = trim($input['article_title'] ?? '');
    $content = trim($input['article_content'] ?? '');
    
    if (empty($title) || empty($content)) {
        http_response_code(400);
        echo json_encode(ApiResponse::error('Title and content are required'));
        exit;
    }
    
    try {
        $result = $controller->update_article($id, $title, $content);
        echo json_encode(ApiResponse::success($result, 'Article updated successfully'));
    } catch(Exception $e) {
        http_response_code(500);
        echo json_encode(ApiResponse::error('Failed to update article: ' . $e->getMessage()));
    }
    exit;
}

// 10. DELETE /api/articles/:id - Delete article (admin only)
if ($request_method === 'DELETE' && $resource === 'articles' && $id) {
    if (!$auth->is_logged_in()) {
        http_response_code(401);
        echo json_encode(ApiResponse::error('Unauthorized'));
        exit;
    }
    
    try {
        $result = $controller->delete_article($id);
        echo json_encode(ApiResponse::success(['id' => $id], 'Article deleted successfully'));
    } catch(Exception $e) {
        http_response_code(500);
        echo json_encode(ApiResponse::error('Failed to delete article: ' . $e->getMessage()));
    }
    exit;
}

// Default: Not found
http_response_code(404);
echo json_encode(ApiResponse::error('Endpoint not found'));
?>
