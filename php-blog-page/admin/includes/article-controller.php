<?php
/**
 * article-controller.php - Article Controller Class
 * 
 * Consolidates article management logic (create, update, delete operations).
 * Handles validation, error handling, and coordination between views and model.
 * Reduces code duplication across add.php, edit.php, and delete.php.
 */

class ArticleController {
  
  protected $article;
  protected $pdo;
  
  /**
   * Constructor - Initialize with Article model
   * 
   * @param Article $article Article model instance
   * @param PDO $pdo Database connection
   */
  public function __construct($article, $pdo = null) {
    if ($pdo === null) {
      global $pdo;
    }
    $this->article = $article;
    $this->pdo = $pdo ?: $pdo;
  }

  /**
   * Validate article title
   * 
   * @param string $title Article title to validate
   * @return string|bool Error message or true if valid
   */
  public function validate_title($title) {
    if (empty(trim($title))) {
      return 'Article title is required.';
    }
    if (strlen($title) > 200) {
      return 'Title must not exceed 200 characters.';
    }
    return true;
  }

  /**
   * Validate article content
   * 
   * @param string $content Article content to validate
   * @return string|bool Error message or true if valid
   */
  public function validate_content($content) {
    if (empty(trim($content))) {
      return 'Article content is required.';
    }
    if (strlen($content) > 50000) {
      return 'Content must not exceed 50000 characters.';
    }
    return true;
  }

  /**
   * Validate article ID
   * 
   * @param mixed $id Article ID to validate
   * @return bool True if valid integer ID
   */
  public function validate_id($id) {
    return is_numeric($id) && intval($id) > 0;
  }

  /**
   * Create new article with validation
   * 
   * @param string $title Article title
   * @param string $content Article content
   * @param string $image Optional image filename
   * @return array ['success' => bool, 'message' => string, 'article_id' => int|null]
   */
  public function create_article($title, $content, $image = '') {
    // Validate title
    $title_valid = $this->validate_title($title);
    if ($title_valid !== true) {
      return ['success' => false, 'message' => $title_valid, 'article_id' => null];
    }

    // Validate content
    $content_valid = $this->validate_content($content);
    if ($content_valid !== true) {
      return ['success' => false, 'message' => $content_valid, 'article_id' => null];
    }

    // Convert line breaks to HTML <br> tags
    $content = nl2br($content);

    // Create article
    $article_id = $this->article->create($title, $content, $image);
    
    if ($article_id) {
      return ['success' => true, 'message' => 'Article created successfully.', 'article_id' => $article_id];
    } else {
      return ['success' => false, 'message' => 'Failed to create article.', 'article_id' => null];
    }
  }

  /**
   * Update existing article with validation
   * 
   * @param int $article_id Article ID to update
   * @param string $title New article title
   * @param string $content New article content
   * @param string $image Optional new image filename
   * @return array ['success' => bool, 'message' => string]
   */
  public function update_article($article_id, $title, $content, $image = null) {
    // Validate ID
    if (!$this->validate_id($article_id)) {
      return ['success' => false, 'message' => 'Invalid article ID.'];
    }

    // Check if article exists
    $existing = $this->article->fetch_data($article_id);
    if (!$existing) {
      return ['success' => false, 'message' => 'Article not found.'];
    }

    // Validate title
    $title_valid = $this->validate_title($title);
    if ($title_valid !== true) {
      return ['success' => false, 'message' => $title_valid];
    }

    // Validate content
    $content_valid = $this->validate_content($content);
    if ($content_valid !== true) {
      return ['success' => false, 'message' => $content_valid];
    }

    // Convert line breaks to HTML <br> tags
    $content = nl2br($content);

    // Update article
    $success = $this->article->update($article_id, $title, $content, $image);
    
    if ($success) {
      return ['success' => true, 'message' => 'Article updated successfully.'];
    } else {
      return ['success' => false, 'message' => 'Failed to update article.'];
    }
  }

  /**
   * Delete article with validation
   * 
   * @param int $article_id Article ID to delete
   * @return array ['success' => bool, 'message' => string]
   */
  public function delete_article($article_id) {
    // Validate ID
    if (!$this->validate_id($article_id)) {
      return ['success' => false, 'message' => 'Invalid article ID.'];
    }

    // Check if article exists
    $existing = $this->article->fetch_data($article_id);
    if (!$existing) {
      return ['success' => false, 'message' => 'Article not found.'];
    }

    // Delete article
    $success = $this->article->delete($article_id);
    
    if ($success) {
      return ['success' => true, 'message' => 'Article deleted successfully.'];
    } else {
      return ['success' => false, 'message' => 'Failed to delete article.'];
    }
  }

  /**
   * Get article by ID with error handling
   * 
   * @param int $article_id Article ID to fetch
   * @return array|null Article data or null if not found
   */
  public function get_article($article_id) {
    if (!$this->validate_id($article_id)) {
      return null;
    }
    return $this->article->fetch_data($article_id);
  }

  /**
   * Get all articles with pagination
   * 
   * @param int $page Current page (1-based)
   * @param int $per_page Articles per page
   * @return array ['articles' => array, 'total' => int, 'pages' => int]
   */
  public function get_paginated_articles($page = 1, $per_page = 10) {
    $page = max(1, intval($page));
    $offset = ($page - 1) * $per_page;
    
    $articles = $this->article->fetch_all($per_page, $offset);
    $total = $this->article->count();
    $pages = ceil($total / $per_page);

    return [
      'articles' => $articles,
      'total' => $total,
      'pages' => $pages,
      'current_page' => $page
    ];
  }

  /**
   * Search articles
   * 
   * @param string $search_term Search keyword
   * @return array Matching articles
   */
  public function search_articles($search_term) {
    if (empty(trim($search_term))) {
      return [];
    }
    return $this->article->search($search_term);
  }
}

?>
