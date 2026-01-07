<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

$user = null;
if (isset($_SESSION['user_id'])) {
    $maybeUser = getUserById($_SESSION['user_id']);
    if ($maybeUser && empty($maybeUser['is_admin'])) {
        $user = $maybeUser;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product License - Kamboj Digital</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="assets/css/ecommerce-enhancements.css" rel="stylesheet">
</head>
<body>
    <?php $activePage = 'license'; ?>
    <?php include 'partials/navbar.php'; ?>

    <section class="py-5">
        <div class="container">
            <div class="row mb-4">
                <div class="col-lg-8 mx-auto">
                    <h1 class="display-5 fw-bold text-gradient mb-3">Product License</h1>
                    <p class="text-muted">General license terms for digital products sold on Kamboj Digital.</p>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body">
                            <h3 class="h4 fw-bold mb-3">1. Permitted Usage</h3>
                            <ul class="text-muted mb-0">
                                <li>Use in personal and commercial projects for yourself or your clients.</li>
                                <li>Modify files to fit your project needs.</li>
                                <li>Use in multiple end projects, unless otherwise limited by a specific product license.</li>
                            </ul>
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body">
                            <h3 class="h4 fw-bold mb-3">2. Restricted Usage</h3>
                            <ul class="text-muted mb-0">
                                <li>Do not resell, redistribute, or share the source files as standalone products.</li>
                                <li>Do not claim the products as your own original work.</li>
                                <li>Do not use products in illegal, offensive, or harmful contexts.</li>
                            </ul>
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <h3 class="h4 fw-bold mb-3">3. Product-Specific Licenses</h3>
                            <p class="text-muted mb-0">Some products may include their own license files with more specific permissions or restrictions. In such cases, the product-specific license will override the general terms above.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include 'partials/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>
