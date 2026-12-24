<?php
/**
 * footer.php - Footer Component
 * 
 * Reusable footer for all pages. Contains copyright and social links.
 */
?>
<div class="container-fluid">
  <div class="row text-muted bg-dark footer p-3 mt-5">
    <div class="col-lg-3 col-sm-12 pl-4">
      <h5 class="text-info mb-3"><i class="fas fa-calendar-alt"></i> Calendar</h5>
    </div>
    <div class="col-lg-3 col-sm-12 pl-4">
      <h5 class="text-danger mb-3"><i class="far fa-thumbs-up"></i> Social Links</h5>
      <h5 class="text-white ml-4 mt-4">
        <i class="fab fa-linkedin"></i>
        <a class="text-white ml-1" href="https://www.linkedin.com/in/borislav-dostumski/" target="_blank">LinkedIn</a>
      </h5>
      <h5 class="text-white ml-4 mt-4">
        <i class="fab fa-github"></i>
        <a class="text-white ml-1" href="https://github.com/bdostumski" target="_blank">GitHub</a>
      </h5>
      <h5 class="text-white ml-4 mt-4">
        <i class="fab fa-youtube"></i>
        <a class="text-white ml-1" href="https://www.youtube.com/channel/UC3boJA-8Mt1nYtTfuBRigrg" target="_blank">YouTube</a>
      </h5>
    </div>
    <div class="col-lg-6 col-sm-12">
      <p class="text-muted">&copy; <?php echo date('Y'); ?> Borislav Dostumski. All rights reserved.</p>
    </div>
  </div>
</div>
