<?php
  /**
   * article.php - Single Article View Page
   * 
   * Displays a single article with full content, metadata, and footer.
   * Similar to radmin.php but accessed from public homepage.
   * Requires valid article ID via GET parameter.
   */
  include_once './src/includes/connection.php';
  include_once './src/includes/helpers.php';
  include_once './src/includes/article-model.php';

  // Initialize Article class
  $article = new Article;

  // Check if article ID is provided via URL parameter
  if(isset($_GET['id'])) {
    $id = $_GET['id'];
    // Fetch article data from database
    $data = $article->fetch_data($id);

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
  <link rel="stylesheet" href="./style/main_style.css">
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
        <li class="nav-item active">
          <a class="nav-link ml-3" href="/index.php"><i class="fas fa-home"></i> Home <span
              class="sr-only">(current)</span></a>
        </li>
        <li class="nav-item">
          <a class="nav-link ml-3" href="/admin/index.php"><i class="fas fa-users-cog"></i> Admin</a>
        </li>
      </ul>
    </div>
  </nav>

  <div class="container">
    <h1 class="lead mt-5 mb-3"><i class="fas fa-book-reader"></i> Read Article</h1>
    <div class='text-white bg-dark rounded-lg' id="article-main-mycolor">
      <div class='row'>

        <div class='col-12'>
          <h3 class='card-header' id="article-header-mycolor">
            <span class='badge badge-info mr-2 p-2'>
              <?php echo escape_html($data['article_id']); ?>.
            </span>
            <?php echo escape_html($data['article_title']); ?>
          </h3>
        </div>
      </div>
      <?php if(isset($data['article_image']) && !empty($data['article_image'])) { 
        $img_path = $data['article_image'];
        $img_path = preg_replace('#^\.\./#', '', $img_path);
        $img_path = '/images/' . basename($img_path);
      ?>
      <div class='row'>
        <div class='col-12'>
          <div class='card-body'>
            <p class='card-text'>
              <img class="img-fluid rounded" alt="Article image" src="<?php echo escape_html($img_path);?>">
            </p>
          </div>
        </div>
      </div>
      <?php } ?>
      <div class='row'>
        <div class='col-12'>
          <div class='card-body'>
            <p class='card-text'>
              <?php echo $data['article_content'];?>
            </p>
          </div>
        </div>
      </div>
      <div class='row'>
        <div class='col-lg-8'><a class="btn btn-outline-light ml-3" href="/index.php">&larr; Back</a></div>
        <div class='col-lg-4 col-sm-12'>
          <div class='alert text-center p-2 mr-3 ml-3'><small>Published: <?php echo format_date($data['article_timestamp']); ?></small></div>
        </div>
      </div>
    </div>
  </div>

  <div class="container-fluid">
    <div class="row text-muted bg-dark footer p-3 mt-5" id="footer-mycolor">
      <div class="col-lg-3 col-sm-12  pl-4 mb-4">
        <h5 class="text-info mb-3"><i class="fas fa-calendar-alt"></i> Calendar</h5>
        <?php include './admin/includes/calendar.php' ?>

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


  <?php
    } else {
      // Redirect if no article ID specified
      header('Location: /index.php');
      exit();
    }
    ?>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"
    integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous">
  </script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"
    integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous">
  </script>
</body>

</html>
