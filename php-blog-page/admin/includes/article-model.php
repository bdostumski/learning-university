<?php
/**
 * article-model.php - Article Model Class
 * 
 * Handles all database operations related to articles.
 * Provides methods for CRUD operations and searching.
 */

class Article {
  
  protected $pdo;
  
  /**
   * Constructor - Initialize with PDO connection
   * 
   * @param PDO $pdo Database connection object
   */
  public function __construct($pdo = null) {
    if ($pdo === null) {
      global $pdo;
    }
    $this->pdo = $pdo ?: $pdo;
  }
  
  /**
   * Fetch all articles from database with optional pagination
   * 
   * @param int $limit Maximum articles to return (default: all)
   * @param int $offset Pagination offset (default: 0)
   * @return array All articles sorted by ID in ascending order
   */
  public function fetch_all($limit = null, $offset = 0) {
    $query = "SELECT * FROM articles ORDER BY article_id ASC";
    
    if ($limit) {
      $query .= " LIMIT ? OFFSET ?";
      $stmt = $this->pdo->prepare($query);
      $stmt->bindValue(1, $limit, PDO::PARAM_INT);
      $stmt->bindValue(2, $offset, PDO::PARAM_INT);
      $stmt->execute();
    } else {
      $stmt = $this->pdo->prepare($query);
      $stmt->execute();
    }

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  /**
   * Fetch a single article by ID
   * 
   * @param int $article_id The ID of the article to retrieve
   * @return array|bool Single article data or false if not found
   */
  public function fetch_data($article_id) {
    $query = $this->pdo->prepare("SELECT * FROM articles WHERE article_id = ?");
    $query->bindValue(1, intval($article_id), PDO::PARAM_INT);
    $query->execute();

    return $query->fetch(PDO::FETCH_ASSOC);
  }

  /**
   * Create a new article in database
   * 
   * @param string $title Article title
   * @param string $content Article content
   * @param string $image Optional image filename
   * @return int|bool New article ID or false on failure
   */
  public function create($title, $content, $image = '') {
    try {
      if (empty($image)) {
        $query = $this->pdo->prepare("INSERT INTO articles (article_title, article_content) VALUES (?, ?)");
        $query->bindValue(1, $title);
        $query->bindValue(2, $content);
      } else {
        $query = $this->pdo->prepare("INSERT INTO articles (article_title, article_content, article_image) VALUES (?, ?, ?)");
        $query->bindValue(1, $title);
        $query->bindValue(2, $content);
        $query->bindValue(3, $image);
      }
      $query->execute();
      
      return $this->pdo->lastInsertId();
    } catch (PDOException $e) {
      error_log("Article create error: " . $e->getMessage());
      return false;
    }
  }

  /**
   * Update an existing article
   * 
   * @param int $article_id Article ID to update
   * @param string $title New article title
   * @param string $content New article content
   * @param string $image Optional new image filename
   * @return bool True on success, false on failure
   */
  public function update($article_id, $title, $content, $image = null) {
    try {
      if ($image !== null) {
        $query = $this->pdo->prepare("UPDATE articles SET article_title = ?, article_content = ?, article_image = ? WHERE article_id = ?");
        $query->bindValue(1, $title);
        $query->bindValue(2, $content);
        $query->bindValue(3, $image);
        $query->bindValue(4, intval($article_id), PDO::PARAM_INT);
      } else {
        $query = $this->pdo->prepare("UPDATE articles SET article_title = ?, article_content = ? WHERE article_id = ?");
        $query->bindValue(1, $title);
        $query->bindValue(2, $content);
        $query->bindValue(3, intval($article_id), PDO::PARAM_INT);
      }
      return $query->execute();
    } catch (PDOException $e) {
      error_log("Article update error: " . $e->getMessage());
      return false;
    }
  }

  /**
   * Delete an article by ID
   * 
   * @param int $article_id Article ID to delete
   * @return bool True on success, false on failure
   */
  public function delete($article_id) {
    try {
      $query = $this->pdo->prepare("DELETE FROM articles WHERE article_id = ?");
      $query->bindValue(1, intval($article_id), PDO::PARAM_INT);
      return $query->execute();
    } catch (PDOException $e) {
      error_log("Article delete error: " . $e->getMessage());
      return false;
    }
  }

  /**
   * Search articles by title or content
   * 
   * @param string $search_term Search keyword
   * @return array Matching articles
   */
  public function search($search_term) {
    try {
      $search = '%' . $search_term . '%';
      $query = $this->pdo->prepare("SELECT * FROM articles WHERE article_title ILIKE ? OR article_content ILIKE ? ORDER BY article_id DESC");
      $query->bindValue(1, $search);
      $query->bindValue(2, $search);
      $query->execute();
      
      return $query->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
      error_log("Article search error: " . $e->getMessage());
      return [];
    }
  }

  /**
   * Get total count of articles
   * 
   * @return int Total number of articles
   */
  public function count() {
    try {
      $query = $this->pdo->prepare("SELECT COUNT(*) as total FROM articles");
      $query->execute();
      $result = $query->fetch(PDO::FETCH_ASSOC);
      return intval($result['total']);
    } catch (PDOException $e) {
      error_log("Article count error: " . $e->getMessage());
      return 0;
    }
  }
}

?>
