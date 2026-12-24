<?php
/**
 * navbar.php - Navigation Bar Component
 * 
 * Reusable navbar for all pages. Automatically shows/hides admin links based on login status.
 */
$base_path = isset($is_admin) && $is_admin ? '../' : '';
$admin_path = isset($is_admin) && $is_admin ? '' : 'admin/';
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark" id="navbar-mycolor">
  <a class="navbar-brand" href="<?php echo $base_path; ?>index.php">
    <i class="fas fa-user-astronaut mr-2"></i>Blog Page
  </a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav"
    aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse" id="navbarNav">
    <ul class="navbar-nav ml-auto">
      <li class="nav-item">
        <a class="nav-link ml-3" href="<?php echo $base_path; ?>index.php">
          <i class="fas fa-home"></i> Home
        </a>
      </li>
      <?php if (isset($_SESSION['logged']) && $_SESSION['logged']): ?>
        <li class="nav-item">
          <a class="nav-link ml-3" href="index.php">
            <i class="fas fa-users-cog"></i> Admin
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link ml-3" href="add.php">
            <i class="fas fa-plus"></i> Add Article
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link ml-3" href="logout.php">
            <i class="fas fa-sign-out-alt"></i> Logout
          </a>
        </li>
      <?php else: ?>
        <li class="nav-item">
          <a class="nav-link ml-3" href="<?php echo $admin_path; ?>index.php">
            <i class="fas fa-users-cog"></i> Admin
          </a>
        </li>
      <?php endif; ?>
    </ul>
  </div>
</nav>
