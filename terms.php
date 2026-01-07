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
    <title>Terms & Conditions - Kamboj Digital</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="assets/css/ecommerce-enhancements.css" rel="stylesheet">

    <style>
        .page-header {
            background: linear-gradient(135deg, #0F172A 0%, #1E293B 100%);
            padding: 80px 0;
            color: white;
            text-align: center;
        }

        .terms-card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            margin-bottom: 30px;
            border: 1px solid #f1f5f9;
        }

        .terms-number {
            font-size: 3rem;
            font-weight: 800;
            color: rgba(0, 102, 255, 0.1);
            line-height: 1;
            margin-bottom: 10px;
        }

        .terms-sidebar {
            position: sticky;
            top: 100px;
        }

        .terms-summary {
            background: #f8fafc;
            border-radius: 20px;
            padding: 30px;
            border: 1px dashed #cbd5e1;
        }
    </style>
</head>
<body class="bg-light">
    <?php $activePage = 'terms'; ?>
    <?php include 'partials/navbar.php'; ?>

    <header class="page-header">
        <div class="container">
            <h1 class="display-4 fw-bold mb-3">Terms of Service</h1>
            <p class="lead opacity-75">Establishing the rules for using our platform</p>
            <p class="small opacity-50 mt-4">Last Updated: <?php echo date('F d, Y'); ?></p>
        </div>
    </header>

    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <!-- Term 1 -->
                    <div class="terms-card">
                        <div class="terms-number">01</div>
                        <h3 class="fw-bold mb-3">Acceptance of Terms</h3>
                        <p class="text-muted lead">By accessing or using the Kamboj Digital website, you agree to be bound by these Terms and Conditions and all applicable laws and regulations.</p>
                        <p class="text-muted">If you do not agree with any of these terms, you are prohibited from using or accessing this site. The materials contained in this website are protected by applicable copyright and trademark law.</p>
                    </div>

                    <!-- Term 2 -->
                    <div class="terms-card">
                        <div class="terms-number">02</div>
                        <h3 class="fw-bold mb-3">Account Responsibility</h3>
                        <p class="text-muted">If you create an account on the Website, you are responsible for maintaining the security of your account and you are fully responsible for all activities that occur under the account.</p>
                        <p class="text-muted">You must immediately notify Kamboj Digital of any unauthorized uses of your account or any other breaches of security. Kamboj Digital will not be liable for any acts or omissions by you.</p>
                    </div>

                    <!-- Term 3 -->
                    <div class="terms-card">
                        <div class="terms-number">03</div>
                        <h3 class="fw-bold mb-3">Digital Product License</h3>
                        <p class="text-muted">Products purchased are licensed to you, not sold. We grant you a limited, non-exclusive, non-transferable license to use the products for your personal or commercial projects according to the specific license type purchased.</p>
                        <p class="text-muted">You may not redistribute, resell, or sublicense the raw files of the products in any way that competes with the original product.</p>
                        <a href="license.php" class="btn btn-outline-primary btn-sm rounded-pill mt-2">View License Details</a>
                    </div>

                    <!-- Term 4 -->
                    <div class="terms-card">
                        <div class="terms-number">04</div>
                        <h3 class="fw-bold mb-3">Payments & Billing</h3>
                        <p class="text-muted">Kamboj Digital uses secure third-party payment processors. By purchasing a product, you agree to provide valid payment information and authorize us to charge the specified amount.</p>
                        <ul class="text-muted">
                            <li>Prices are subject to change without notice.</li>
                            <li>All sales are final once the product is downloaded.</li>
                            <li>Taxes are calculated based on your billing region.</li>
                        </ul>
                    </div>

                    <!-- Term 5 -->
                    <div class="terms-card">
                        <div class="terms-number">05</div>
                        <h3 class="fw-bold mb-3">Termination</h3>
                        <p class="text-muted">We may terminate or suspend your account and bar access to the Service immediately, without prior notice or liability, under our sole discretion, for any reason whatsoever and without limitation, including but not limited to a breach of the Terms.</p>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4">
                    <div class="terms-sidebar">
                        <div class="terms-summary shadow-sm mb-4">
                            <h5 class="fw-bold mb-3"><i class="bi bi-info-circle me-2 text-primary"></i>Quick Summary</h5>
                            <ul class="list-unstyled mb-0 small text-muted">
                                <li class="mb-2"><i class="bi bi-check2 me-2"></i> Agree to terms by using the site.</li>
                                <li class="mb-2"><i class="bi bi-check2 me-2"></i> Keep your login details safe.</li>
                                <li class="mb-2"><i class="bi bi-check2 me-2"></i> Follow product license rules.</li>
                                <li class="mb-2"><i class="bi bi-check2 me-2"></i> Payments are secure and final.</li>
                                <li><i class="bi bi-check2 me-2"></i> Respect our intellectual property.</li>
                            </ul>
                        </div>

                        <div class="card bg-dark text-white rounded-4 border-0 p-4">
                            <h5 class="fw-bold mb-3">Questions?</h5>
                            <p class="small opacity-75">If you're unsure about any part of these terms, please reach out to us for clarification.</p>
                            <a href="contact.php" class="btn btn-primary rounded-pill w-100">Talk to Support</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include 'partials/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>
