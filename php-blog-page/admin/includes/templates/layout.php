<?php
/**
 * layout.php - Base Template Layout
 * 
 * Main layout template for all pages. Provides HTML structure with navbar and footer.
 * Usage: Include this and set $page_title, $page_content, $is_admin before including this file.
 * 
 * Variables expected:
 * - $page_title (string): Page title for <title> tag and browser tab
 * - $page_content (string): HTML content to display in main container
 * - $is_admin (bool, optional): Whether user is logged in (shows admin links if true)
 */
?><!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.1/css/all.css"
    integrity="sha384-50oBUHEmvpQ+1lW4y57PTFmhCaXp0ML5d60M1M7uH2+nqUivzIebhndOJK28anvf" crossorigin="anonymous">
  
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css"
    integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
  
  <link rel="stylesheet" href="<?php echo isset($is_admin) && $is_admin ? '../../' : ''; ?>style/main_style.css">
  
  <title><?php echo isset($page_title) ? escape_html($page_title) : '[Blog Page] by Borislav Dostumski'; ?></title>
</head>
<body>
  <?php include_once 'components/navbar.php'; ?>
  
  <main class="container-fluid">
    <?php echo $page_content ?? ''; ?>
  </main>
  
  <?php include_once 'components/footer.php'; ?>
  
  <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
</body>
</html>
