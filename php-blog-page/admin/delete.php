<?php
/**
 * delete.php - Delete Article Confirmation Page
 * 
 * Admin page for deleting blog articles with confirmation dialog.
 * Requires user to be logged in and confirm the deletion.
 * Receives article ID via GET parameter.
 */

session_start();
include_once './includes/connection.php';
include_once './includes/helpers.php';
include_once './includes/article-model.php';
include_once './includes/article-controller.php';
include_once './includes/Auth.php';

$auth = new Auth($pdo);

// Check if user is logged in with proper Auth class validation
if(!$auth->is_logged_in()) {
  header('Location: /admin/index.php');
  exit();
}

// Initialize models and controller
$article_model = new Article($pdo);
$controller = new ArticleController($article_model, $pdo);
$error = '';

// Get article ID from GET parameter OR from POST submission
$article_id = 0;

if (isset($_GET['id'])) {
  $article_id = intval($_GET['id']);
} elseif (isset($_POST['delete_id'])) {
  $article_id = intval($_POST['delete_id']);
}

if (!$article_id) {
  header('Location: /admin/index.php');
  exit();
}

// Fetch article from database
$article_to_delete = $controller->get_article($article_id);

if (!$article_to_delete) {
  header('Location: /admin/index.php');
  exit();
}

// Handle deletion confirmation
if(isset($_POST['yesBtn'], $_POST['delete_id'])) {
  // Validate CSRF token FIRST
  if (!validate_csrf_token($_POST['csrf_token'] ?? '')) {
    $error = 'Security validation failed. Please try again.';
  } else {
    $id = sanitize_input($_POST['delete_id']);
    
    // Attempt to delete article using controller
    $result = $controller->delete_article($id);
    
    if ($result['success']) {
      // Redirect back to admin panel after successful deletion
      header("Location: index.php");
      exit();
    } else {
      $error = $result['message'];
    }
  }
}

// Handle deletion cancellation
if(isset($_POST['cancelBtn'])) {
  header("Location: index.php");
  exit();
}

?>

<!doctype html>
<html lang="en">

<head>

  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.1/css/all.css"
    integrity="sha384-50oBUHEmvpQ+1lW4y57PTFmhCaXp0ML5d60M1M7uH2+nqUivzIebhndOJK28anvf" crossorigin="anonymous">

  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css"
    integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
  <link rel="stylesheet" href="../../style/main_style.css">
  <title>CMS - Content Management System</title>
</head>

<body>

  <nav class="navbar navbar-expand-lg navbar-dark bg-dark" id="navbar-mycolor">
    <a class="navbar-brand" href="/index.php"><i class="fas fa-user-astronaut mr-2"></i>Blog Page</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav"
      aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link ml-3" href="/index.php"><i class="fas fa-home"></i> Home <span
              class="sr-only">(current)</span></a>
        </li>
        <li class="nav-item">
          <a class="nav-link active ml-3" href="/admin/index.php"><i class="fas fa-users-cog"></i> Admin</a>
        </li>
        <li class="nav-item">
          <a class="nav-link ml-3" href="add.php"><i class="fas fa-plus"></i> Add Article</a>
        </li>
        <li class="nav-item">
          <a class="nav-link ml-3" href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </li>
      </ul>
    </div>
  </nav>
  <div class="container">
    <h1 class="lead mt-5 mb-3"><i class="far fa-trash-alt mr-1"></i> Delete Article</h1>
    
    <?php if(!empty($error)) { ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      <strong>Error!</strong> <?php echo safe_output($error); ?>
      <button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
      </button>
    </div>
    <?php } ?>
    
    <?php if($article_to_delete) { ?>
    <div class="row">
      <div class="col-lg-6 col-sm-12 d-flex justify-content-center bg-dark text-light rounded-lg"
        id="article-main-mycolor" style="margin-bottom:120px;">
        <form class="form-group" action="delete.php?id=<?php echo safe_output($article_to_delete['article_id']); ?>" method="post" autocomplete="off">
          <?php echo csrf_token_field(); ?>
          <h4 class="mt-5 mb-4">Do you want to delete this article?</h4>
          <div class="alert alert-warning mt-3 mb-3">
            <strong><?php echo safe_output($article_to_delete['article_title']); ?></strong>
          </div>
          <input class="form-control mb-5" type="hidden" name="delete_id" 
            value="<?php echo safe_output($article_to_delete['article_id']); ?>">
          <input type="submit" name="cancelBtn" value="Cancel" class="btn btn-outline-primary ml-4 mb-5">
          <input type="submit" name="yesBtn" value="Yes, Delete" class="btn btn-outline-danger ml-5 mb-5 pl-4 pr-4">
        </form>
      </div>
    </div>
    <?php } else { ?>
    <div class="alert alert-warning">Article not found.</div>
    <?php } ?>
  </div>

  <div class="container-fluid">
    <div class="row text-muted bg-dark footer p-3 mt-5" id="footer-mycolor">
      <div class="col-lg-3 col-sm-12 pl-4 mb-4">
        <h5 class="text-info mb-3"><i class="fas fa-calendar-alt"></i> Calendar</h5>
        <?php include './includes/calendar.php' ?>
      </div>
      <div class="col-lg-3 col-sm-12 pl-4 mb-4">
        <h5 class="text-danger mb-3"><i class="far fa-thumbs-up"></i> Social Links</h5>
        <h5 class="text-white ml-4 mt-4"><i class="fab fa-linkedin"></i><a class="text-white ml-1"
            href="https://www.linkedin.com/in/borislav-dostumski/" target="_blank">LinkedIn</a></h5>
        <h5 class="text-white ml-4 mt-4"><i class="fab fa-github"></i><a class="text-white ml-1"
            href="https://github.com/bdostumski" target="_blank">GitHub</a></h5>
        <h5 class="text-white ml-4 mt-4"><i class="fab fa-youtube"></i><a class="text-white ml-1"
            href="https://www.youtube.com/channel/UC3boJA-8Mt1nYtTfuBRigrg" target="_blank">YouTube</a></h5>

      </div>
      <div class="col-lg-6 col-sm-12 pl-4">
      </div>
    </div>
  </div>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"
    integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous">
  </script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"
    integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous">
  </script>
</body>

</html>
