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
    <title>Refund Policy - Kamboj Digital</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="assets/css/ecommerce-enhancements.css" rel="stylesheet">

    <style>
        .policy-hero {
            background: linear-gradient(135deg, #0F172A 0%, #1E293B 100%);
            padding: 80px 0;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .policy-hero::after {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 300px;
            height: 300px;
            background: rgba(0, 102, 255, 0.1);
            filter: blur(100px);
            border-radius: 50%;
        }

        .policy-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            margin-bottom: 30px;
            overflow: hidden;
            transition: transform 0.3s ease;
        }

        .policy-card:hover {
            transform: translateY(-5px);
        }

        .policy-card .card-header {
            background: white;
            border-bottom: 1px solid #f1f5f9;
            padding: 25px 30px;
        }

        .policy-card .card-body {
            padding: 30px;
        }

        .icon-box {
            width: 50px;
            height: 50px;
            background: rgba(0, 102, 255, 0.1);
            color: var(--primary);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 15px;
        }

        .step-item {
            display: flex;
            gap: 20px;
            margin-bottom: 25px;
        }

        .step-number {
            width: 35px;
            height: 35px;
            background: var(--primary);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            flex-shrink: 0;
        }

        .badge-policy {
            padding: 8px 16px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.85rem;
        }
    </style>
</head>
<body class="bg-light">
    <?php $activePage = 'refund'; ?>
    <?php include 'partials/navbar.php'; ?>

    <!-- Hero Section -->
    <section class="policy-hero">
        <div class="container text-center">
            <span class="badge bg-primary badge-policy mb-3">Trust & Transparency</span>
            <h1 class="display-4 fw-bold mb-3">Refund Policy</h1>
            <p class="lead opacity-75">Everything you need to know about our refund process</p>
            <p class="small opacity-50 mt-4">Last updated: <?php echo date('F d, Y'); ?></p>
        </div>
    </section>

    <!-- Policy Content -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <!-- Section 1 -->
                    <div class="policy-card card">
                        <div class="card-body">
                            <div class="icon-box">
                                <i class="bi bi-file-earmark-arrow-down"></i>
                            </div>
                            <h3 class="fw-bold mb-3">Digital Products & Refunds</h3>
                            <p class="text-muted lead">Because our products are digital and instantly downloadable, we generally do not offer refunds once a purchase is completed and the files have been accessed.</p>
                            <hr class="my-4">
                            <h5 class="fw-bold mb-3">Eligible Situations:</h5>
                            <p class="text-muted">However, we believe in fairness. A refund or credit may be issued if:</p>
                            <ul class="list-unstyled">
                                <li class="mb-2 text-muted"><i class="bi bi-check-circle-fill text-success me-2"></i> Technical problems preventing you from accessing the files correctly.</li>
                                <li class="mb-2 text-muted"><i class="bi bi-check-circle-fill text-success me-2"></i> Duplicate purchase of the same product within a 24-hour window.</li>
                                <li class="mb-2 text-muted"><i class="bi bi-check-circle-fill text-success me-2"></i> Major discrepancy between product description and actual files.</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Section 2 -->
                    <div class="policy-card card">
                        <div class="card-body">
                            <div class="icon-box">
                                <i class="bi bi-card-checklist"></i>
                            </div>
                            <h3 class="fw-bold mb-4">How to Request a Refund</h3>
                            
                            <div class="step-item">
                                <div class="step-number">1</div>
                                <div>
                                    <h5 class="fw-bold mb-1">Visit Support Center</h5>
                                    <p class="text-muted m-0">Go to our <a href="support.php">Support Page</a> to initiate the request.</p>
                                </div>
                            </div>
                            
                            <div class="step-item">
                                <div class="step-number">2</div>
                                <div>
                                    <h5 class="fw-bold mb-1">Open a Ticket</h5>
                                    <p class="text-muted m-0">Select "Refund Request" as the subject to ensure it reaches the right department.</p>
                                </div>
                            </div>

                            <div class="step-item">
                                <div class="step-number">3</div>
                                <div>
                                    <h5 class="fw-bold mb-1">Provide Details</h5>
                                    <p class="text-muted m-0">Include your Order ID, product name, and a detailed reason for the refund.</p>
                                </div>
                            </div>

                            <div class="step-item mb-0">
                                <div class="step-number">4</div>
                                <div>
                                    <h5 class="fw-bold mb-1">Await Review</h5>
                                    <p class="text-muted m-0">Our team will review your case and respond within 2-3 business days.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-4">Non-Refundable Cases</h5>
                            <div class="d-flex mb-3">
                                <i class="bi bi-x-circle-fill text-danger me-3 fs-5"></i>
                                <p class="text-muted small m-0">Change of mind after the product has been downloaded.</p>
                            </div>
                            <div class="d-flex mb-3">
                                <i class="bi bi-x-circle-fill text-danger me-3 fs-5"></i>
                                <p class="text-muted small m-0">Incompatibility due to usage of unsupported software versions.</p>
                            </div>
                            <div class="d-flex mb-0">
                                <i class="bi bi-x-circle-fill text-danger me-3 fs-5"></i>
                                <p class="text-muted small m-0">Products purchased during specific "No-Refund" promotional events.</p>
                            </div>
                        </div>
                    </div>

                    <div class="card bg-primary text-white border-0 shadow-sm rounded-4 p-4 text-center">
                        <i class="bi bi-headset display-4 mb-3"></i>
                        <h4 class="fw-bold mb-2">Need Help?</h4>
                        <p class="small opacity-75 mb-4">Have questions regarding our refund policy? Our support team is here to help.</p>
                        <a href="contact.php" class="btn btn-light rounded-pill fw-bold">Contact Support</a>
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
