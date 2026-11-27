<!doctype html>
<html lang="en">
  
<?php include('visitor/partials/head.php') ?>

  <body class="index-page">
  <!-- header start -->
   <?php include('visitor/components/header.php') ?>
  <!-- header end -->
    <main class="main">
      <!-- Hero Section -->
<?php include('visitor/pages/hero.php') ?>
      <!-- /Hero Section -->

      <!-- About Section -->
      <?php include('visitor/pages/about.php') ?>
      <!-- /About Section -->

      <!-- Portfolio Section -->
      <?php include('visitor/pages/portofolio.php') ?>
      <!-- /Portfolio Section -->

      <!-- Contact Section -->
      <?php include('visitor/pages/contact.php') ?>
      <!-- /Contact Section -->
    </main>

    <!-- footer start -->
     <?php include('visitor/components/footer.php') ?>
    <!-- footer end -->

    <!-- Scroll Top -->
    <a
      href="#"
      id="scroll-top"
      class="scroll-top d-flex align-items-center justify-content-center"
      ><i class="bi bi-arrow-up-short"></i
    ></a>

    <!-- Preloader -->
    <div id="preloader"></div>

    <!-- script start -->
     <?php include('visitor/partials/script.php') ?>
    <!-- script end -->
  </body>
</html>
