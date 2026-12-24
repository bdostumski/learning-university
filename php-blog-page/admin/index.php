<?php
/**
 * admin/index.php - Admin Panel & Login Page
 * 
 * This file serves dual purposes:
 * 1. Admin Panel: Displays all articles with options to edit, delete, or view each article.
 *    Requires user to be logged in via session.
 * 2. Login Page: Shows login form for unauthorized users.
 *    Uses bcrypt password hashing for security.
 */

session_start();

include_once './includes/connection.php';
include_once './includes/helpers.php';
include_once './includes/article-model.php';
include_once './includes/Auth.php';

// Initialize Auth class and Article class
$auth = new Auth($pdo);
$article = new Article;

// Handle login form submission
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_SESSION['logged'])) {
    // Validate CSRF token FIRST
    if (!validate_csrf_token($_POST['csrf_token'] ?? '')) {
        $error = 'Security validation failed. Please try again.';
        log_security_event('failed_login', 'CSRF token validation failed');
    } else {
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        // Rate limiting check
        $rate_limit = check_rate_limit($username, 5, 300);
        if (!$rate_limit['allowed']) {
            $error = "Too many login attempts. Please try again in {$rate_limit['retry_after']} seconds.";
            log_security_event('login_rate_limit_exceeded', "IP: " . get_client_ip());
        } else {
            // Attempt login
            $result = $auth->login($username, $password);
            if ($result['success']) {
                log_security_event('successful_login', "User: $username");
                header("Location: index.php");
                exit();
            } else {
                $error = $result['message'];
                log_security_event('failed_login', "User: $username - " . $result['message']);
            }
        }
    }
}

// Check if user is logged in
if ($auth->is_logged_in()) {
    // Fetch all articles for display
    $articles = $article->fetch_all();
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
  <title>[Blog Page] by Borislav Dostumski</title>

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
          <a class="nav-link ml-3" href="/index.php"><i class="fas fa-home"></i> Home</a>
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
    <h1 class="lead mt-5"><i class="fas fa-users-cog"></i> Article Manager</h1>
    <?php foreach($articles as $article) { ?>
    <div class='text-white bg-dark mt-3 rounded-lg' id="article-main-mycolor">
      <div class='row'>
        <div class='col-12'>
          <h3 class='card-header' id="article-header-mycolor">
            <span class='badge badge-info mr-2 p-2'>
              <?php echo $article['article_id']; ?>.
            </span>
            <?php echo safe_output($article['article_title']); ?>
          </h3>
        </div>
      </div>
      <div class='row'>
        <div class='col-lg-9 col-sm-12'>
          <div class='card-body'>
            <p class='card-text'>
              <?php echo safe_output(substr(str_replace(['<br/>', '<br>', '<br />'], ' ', $article['article_content']), 0, 500)); ?>
            </p>
          </div>
        </div>
        <div class="col-lg-3 col-sm-12 pr-5 pl-5 text-center mt-3">
          <div class="row">
            <div class="col-12 p-2"><a class="btn btn-outline-warning d-flex align-items-stretch justify-content-center"
                href="edit.php?id=<?php echo urlencode($article['article_id']); ?>"><i
                  class="far fa-edit mr-1"></i>Edit</a></div>
            <div class="col-12 p-2"><a class="btn btn-outline-danger d-flex align-items-stretch justify-content-center"
                href="delete.php?id=<?php echo urlencode($article['article_id']);?>"><i
                  class="far fa-trash-alt mr-1"></i>Delete</a></div>
            <div class="col-12 p-2 mb-3"><a
                class="btn btn-outline-success d-flex align-items-stretch justify-content-center"
                href="radmin.php?id=<?php echo $article['article_id']; ?>"><i class="fas fa-book-reader mr-1"></i>Read
                Article</a></div>
          </div>
        </div>
      </div>
    </div>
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

<?php
} else {
    // User not logged in - show login form
    ?>

<?php if(!empty($error)) { ?>
<!-- Display error message if login failed -->
<div class="alert alert-danger alert-dismissible fade show" role="alert">
  <strong>Error!</strong> <?php echo safe_output($error); ?>
  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
    <span aria-hidden="true">&times;</span>
  </button>
</div>
<?php } ?>

<!doctype html>
<html lang="en">

<head>

  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="stylesheet" href="/style/main_style.css">

  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.1/css/all.css"
    integrity="sha384-50oBUHEmvpQ+1lW4y57PTFmhCaXp0ML5d60M1M7uH2+nqUivzIebhndOJK28anvf" crossorigin="anonymous">

  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css"
    integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">

  <title>[Blog Page] by Borislav Dostumski</title>
</head>

<body>

  <nav class="navbar navbar-expand-lg navbar-dark bg-dark" id="input-mycolor">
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
      </ul>
    </div>
    <form class="mr-3 form-inline" action="/admin/index.php" method="post" autocomplete="off">
      <?php echo csrf_token_field(); ?>
      <!-- Username input field -->
      <input class="form-control mr-sm-2 text-light bg-dark" type="text" name="username" placeholder="Username"
        id="input-mycolor" required>
      <!-- Password input field -->
      <input class="form-control mr-sm-2 text-light bg-dark" type="password" name="password" placeholder="Password"
        id="input-mycolor" required>
      <!-- Login submit button -->
      <input class="btn btn-outline-success my-2 my-sm-0" type="submit" value="Login">
    </form>
  </nav>

  <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"
    integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous">
  </script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"
    integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous">
  </script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"
    integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous">
  </script>
</body>

</html>
<?php
}
?>
