<!DOCTYPE html>
<html lang="en">
<!-- head html -->
<?php include('partials/head.php') ?>
<!-- head html -->

<body>
    <div class="admin-shell">
        <!-- sidebar start -->
        <?php include('components/sidebar.php') ?>
        <!-- sidebar end -->

        <div class="admin-main">
            <!-- navbar start -->
            <?php include('components/navbar.php') ?>
            <!-- navbar end -->

            <main class="dashboard-content">
                <?php
                $page = isset($_GET['page']) ? $_GET['page'] : "dashboard";
                switch ($page) {
                    case 'dashboard':
                        include 'pages/dashboard.php';
                        break;
                    // halaman about
                    case 'about':
                        include 'pages/about/about.php';
                        break;
                    // halaman contact
                    case 'contact':
                        include 'pages/contact/contact.php';
                        break;
                    case 'contact-add':
                        include 'pages/contact/add.php';
                        break;
                    // halaman portofolio
                    case 'portofolio':
                        include 'pages/portofolio/portofolio.php';
                        break;
                }
                ?>
            </main>

            <!-- footer start -->
            <?php include('components/footer.php') ?>
            <!-- footer end -->
        </div>
    </div>
    <!-- script html -->
    <?php include('partials/script.php') ?>
    <!-- script html -->

</body>

</html>