<?php
/**
 * login-form.php - Login Form Component
 * 
 * Reusable login form for admin authentication.
 * Variables: $error (optional error message)
 */
?>
<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card">
        <div class="card-header bg-dark text-white">
          <h3><i class="fas fa-sign-in-alt"></i> Admin Login</h3>
        </div>
        <div class="card-body">
          <?php if (!empty($error)): ?>
            <div class="alert alert-danger" role="alert">
              <i class="fas fa-exclamation-circle"></i> <?php echo escape_html($error); ?>
            </div>
          <?php endif; ?>
          
          <form method="POST" action="index.php">
            <div class="form-group">
              <label for="username">Username:</label>
              <input type="text" class="form-control" id="username" name="username" required>
            </div>
            
            <div class="form-group">
              <label for="password">Password:</label>
              <input type="password" class="form-control" id="password" name="password" required>
            </div>
            
            <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
            
            <button type="submit" class="btn btn-primary btn-block">
              <i class="fas fa-sign-in-alt"></i> Login
            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
