<?php
/**
 * admin-articles-list.php - Admin Articles List Component
 * 
 * Displays all articles with edit/delete action buttons.
 * Variables: $articles (array of article data)
 */
?>
<div class="container mt-5">
  <div class="row">
    <div class="col-12">
      <h2><i class="fas fa-list"></i> Articles</h2>
      <a href="add.php" class="btn btn-success mb-3">
        <i class="fas fa-plus"></i> Add New Article
      </a>
      
      <?php if (empty($articles)): ?>
        <div class="alert alert-info">
          <i class="fas fa-info-circle"></i> No articles found. <a href="add.php">Create one now</a>.
        </div>
      <?php else: ?>
        <div class="table-responsive">
          <table class="table table-striped table-hover">
            <thead class="bg-dark text-white">
              <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Content Preview</th>
                <th>Published</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach($articles as $art): ?>
                <tr>
                  <td><?php echo escape_html($art['article_id']); ?></td>
                  <td><?php echo escape_html($art['article_title']); ?></td>
                  <td><?php echo truncate_text($art['article_content'], 50); ?></td>
                  <td><?php echo format_date($art['article_timestamp']); ?></td>
                  <td>
                    <a href="edit.php?id=<?php echo $art['article_id']; ?>" class="btn btn-sm btn-primary">
                      <i class="fas fa-edit"></i> Edit
                    </a>
                    <a href="delete.php?id=<?php echo $art['article_id']; ?>" class="btn btn-sm btn-danger">
                      <i class="fas fa-trash"></i> Delete
                    </a>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>
