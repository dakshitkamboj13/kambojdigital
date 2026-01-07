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
    <title>Support Center - Kamboj Digital</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="assets/css/ecommerce-enhancements.css" rel="stylesheet">

    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
            --glass-bg: rgba(255, 255, 255, 0.9);
        }

        .support-hero {
            background: linear-gradient(rgba(15, 23, 42, 0.8), rgba(15, 23, 42, 0.8)), url('https://images.unsplash.com/photo-1486312338219-ce68d2c6f44d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
            padding: 100px 0;
            color: white;
            text-align: center;
        }

        .search-container {
            max-width: 600px;
            margin: 30px auto 0;
            position: relative;
        }

        .search-container input {
            padding: 15px 25px 15px 50px;
            border-radius: 50px;
            border: none;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            font-size: 1.1rem;
            width: 100%;
        }

        .search-container i {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
            font-size: 1.2rem;
        }

        .category-card {
            border: none;
            border-radius: 20px;
            transition: all 0.3s ease;
            cursor: pointer;
            height: 100%;
            background: white;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }

        .category-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }

        .category-icon {
            width: 70px;
            height: 70px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
            font-size: 1.8rem;
            background: #f8fafc;
            color: #6366f1;
            transition: all 0.3s ease;
        }

        .category-card:hover .category-icon {
            background: var(--primary-gradient);
            color: white;
        }

        .faq-section {
            background-color: #f8fafc;
            padding: 80px 0;
        }

        .accordion-item {
            border: none;
            margin-bottom: 15px;
            border-radius: 12px !important;
            overflow: hidden;
            box-shadow: 0 2px 5px rgba(0,0,0,0.02);
        }

        .accordion-button {
            padding: 20px;
            font-weight: 600;
            color: #1e293b;
            background: white;
        }

        .accordion-button:not(.collapsed) {
            background: white;
            color: #6366f1;
            box-shadow: none;
        }

        .accordion-button:focus {
            box-shadow: none;
        }

        .contact-box {
            background: var(--primary-gradient);
            border-radius: 30px;
            padding: 60px;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .contact-box::before {
            content: '';
            position: absolute;
            top: -50px;
            right: -50px;
            width: 200px;
            height: 200px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
        }

        .btn-glass {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: white;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-glass:hover {
            background: white;
            color: #6366f1;
        }
    </style>
</head>
<body class="bg-light">
    <?php $activePage = 'support'; ?>
    <?php include 'partials/navbar.php'; ?>

    <!-- Hero Section -->
    <section class="support-hero">
        <div class="container">
            <h1 class="display-4 fw-bold mb-3">How can we help you?</h1>
            <p class="lead opacity-75">Search our knowledge base or browse categories below</p>
            <div class="search-container">
                <i class="bi bi-search"></i>
                <input type="text" placeholder="Search for articles, guides...">
            </div>
        </div>
    </section>

    <!-- Support Categories -->
    <section class="py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card category-card p-4">
                        <div class="category-icon">
                            <i class="bi bi-box-seam"></i>
                        </div>
                        <h4 class="fw-bold">Orders & Shipping</h4>
                        <p class="text-muted">Track your package, change delivery address, or view order history.</p>
                        <a href="#" class="stretched-link text-primary text-decoration-none fw-bold mt-auto">View Articles <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card category-card p-4">
                        <div class="category-icon">
                            <i class="bi bi-credit-card"></i>
                        </div>
                        <h4 class="fw-bold">Payments & Billing</h4>
                        <p class="text-muted">Invoices, payment methods, failed transactions, and refund status.</p>
                        <a href="#" class="stretched-link text-primary text-decoration-none fw-bold mt-auto">View Articles <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card category-card p-4">
                        <div class="category-icon">
                            <i class="bi bi-gear"></i>
                        </div>
                        <h4 class="fw-bold">Technical Support</h4>
                        <p class="text-muted">Troubleshooting guides, setup instructions, and software updates.</p>
                        <a href="#" class="stretched-link text-primary text-decoration-none fw-bold mt-auto">View Articles <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card category-card p-4">
                        <div class="category-icon">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </div>
                        <h4 class="fw-bold">Returns & Refunds</h4>
                        <p class="text-muted">Return policy, how to initiate a return, and refund timelines.</p>
                        <a href="#" class="stretched-link text-primary text-decoration-none fw-bold mt-auto">View Articles <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card category-card p-4">
                        <div class="category-icon">
                            <i class="bi bi-shield-lock"></i>
                        </div>
                        <h4 class="fw-bold">Account & Security</h4>
                        <p class="text-muted">Password resets, privacy settings, and account verification.</p>
                        <a href="#" class="stretched-link text-primary text-decoration-none fw-bold mt-auto">View Articles <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card category-card p-4">
                        <div class="category-icon">
                            <i class="bi bi-gift"></i>
                        </div>
                        <h4 class="fw-bold">Warranty & Offers</h4>
                        <p class="text-muted">Register your product for warranty or check latest promo codes.</p>
                        <a href="#" class="stretched-link text-primary text-decoration-none fw-bold mt-auto">View Articles <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Highlights -->
    <section class="faq-section">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Popular Questions</h2>
                <p class="text-muted">Quick solutions to common queries</p>
            </div>
            
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="accordion" id="supportFaq">
                        <div class="accordion-item shadow-sm">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                    How can I track my order?
                                </button>
                            </h2>
                            <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#supportFaq">
                                <div class="accordion-body">
                                    You can track your order by clicking the "Track Order" link in your shipment confirmation email or by logging into your account and visiting the "Orders" section.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item shadow-sm">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                    What is your return policy?
                                </button>
                            </h2>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#supportFaq">
                                <div class="accordion-body">
                                    We offer a 15-day return policy for most items. The product must be in its original packaging and unused. Check our <a href="refund.php">Refund Policy</a> page for more details.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item shadow-sm">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                    How do I reset my password?
                                </button>
                            </h2>
                            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#supportFaq">
                                <div class="accordion-body">
                                    Go to the Login page and click "Forgot Password". Enter your email and we'll send you a link to reset it.
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="text-center mt-4">
                        <a href="faq.php" class="text-primary fw-bold text-decoration-none">View All FAQs <i class="bi bi-chevron-right small"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact CTA -->
    <section class="py-5 bg-white">
        <div class="container">
            <div class="contact-box shadow">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <h2 class="display-6 fw-bold mb-3">Still need help?</h2>
                        <p class="lead mb-4 opacity-75">Our support team is available Mon-Sat, 10 AM to 7 PM (IST). We typically respond within 24 hours.</p>
                        <div class="d-flex flex-wrap gap-3">
                            <a href="contact.php" class="btn btn-white btn-lg rounded-pill fw-bold" style="background: white; color: #6366f1;">Send Message</a>
                            <a href="mailto:support@kambojdigital.com" class="btn btn-glass btn-lg">Email Support</a>
                        </div>
                    </div>
                    <div class="col-lg-4 d-none d-lg-block text-end">
                        <i class="bi bi-chat-dots" style="font-size: 8rem; opacity: 0.2;"></i>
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
