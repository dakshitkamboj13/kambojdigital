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
    <title>About Us - Kamboj Digital</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="assets/css/ecommerce-enhancements.css" rel="stylesheet">
</head>
<body>
    <?php $activePage = 'about'; ?>
    <!-- Desktop Navbar -->
    <!-- Navigation -->
    <?php include __DIR__ . '/partials/navbar.php'; ?>

    <!-- About Content -->
    <section class="py-5">
        <div class="container">
            <div class="row mb-4">
                <div class="col-lg-8 mx-auto text-center">
                    <h1 class="display-5 fw-bold text-gradient">About Kamboj Digital</h1>
                    <p class="lead text-muted mt-3">
                        Kamboj Digital is a modern marketplace for premium digital products built for creators, developers, and businesses.
                    </p>
                </div>
            </div>

            <div class="row g-4 align-items-center">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <h3 class="fw-bold mb-3">Our Mission</h3>
                            <p class="text-muted">
                                We help creators and professionals save time and grow faster by providing high-quality digital assets:
                                website templates, UI kits, graphics, tools, and courses.
                            </p>
                            <ul class="list-unstyled mt-3">
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Curated premium digital products</li>
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Instant, secure downloads</li>
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Fair pricing and regular discounts</li>
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-success me-2"></i>Dedicated support for every customer</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <h3 class="fw-bold mb-3">Why Choose Us?</h3>
                            <div class="row g-3">
                                <div class="col-6">
                                    <div class="p-3 rounded bg-light h-100">
                                        <h4 class="h6 fw-bold mb-1">100% Digital</h4>
                                        <p class="small text-muted mb-0">Instant access to your files after successful payment.</p>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-3 rounded bg-light h-100">
                                        <h4 class="h6 fw-bold mb-1">Secure Payments</h4>
                                        <p class="small text-muted mb-0">Powered by trusted gateways like Razorpay, Stripe, and PayPal.</p>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-3 rounded bg-light h-100">
                                        <h4 class="h6 fw-bold mb-1">Lifetime Access</h4>
                                        <p class="small text-muted mb-0">Re-download your purchases anytime from your account.</p>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-3 rounded bg-light h-100">
                                        <h4 class="h6 fw-bold mb-1">Made for India</h4>
                                        <p class="small text-muted mb-0">Supports INR, GST, and local payment options.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-5">
                <div class="col-lg-8 mx-auto">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <h3 class="fw-bold mb-3">How It Works</h3>
                            <ol class="mb-0 text-muted">
                                <li class="mb-2">Browse digital products from our curated catalog.</li>
                                <li class="mb-2">Add items to your cart and proceed to secure checkout.</li>
                                <li class="mb-2">Complete payment using your preferred gateway.</li>
                                <li class="mb-2">Get instant access to download your products.</li>
                                <li>Access your purchases anytime from your profile dashboard.</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer (same as index) -->
    <?php include 'partials/footer.php'; ?>

    <!-- Mobile Bottom Navigation -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>
