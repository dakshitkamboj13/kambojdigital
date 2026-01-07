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
    <title>Privacy Policy - Kamboj Digital</title>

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

        .policy-section {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            margin-bottom: 30px;
        }

        .section-icon {
            width: 45px;
            height: 45px;
            background: rgba(0, 102, 255, 0.1);
            color: var(--primary);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            margin-bottom: 20px;
        }

        .privacy-nav {
            position: sticky;
            top: 100px;
        }

        .nav-link-custom {
            display: block;
            padding: 12px 20px;
            color: var(--text-muted);
            text-decoration: none;
            border-radius: 10px;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .nav-link-custom:hover, .nav-link-custom.active {
            background: white;
            color: var(--primary);
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
    </style>
</head>
<body class="bg-light">
    <?php $activePage = 'privacy'; ?>
    <?php include 'partials/navbar.php'; ?>

    <header class="page-header">
        <div class="container">
            <h1 class="display-4 fw-bold mb-3">Privacy Policy</h1>
            <p class="lead opacity-75">How we handle and protect your personal data</p>
            <p class="small opacity-50 mt-4">Effective Date: <?php echo date('F d, Y'); ?></p>
        </div>
    </header>

    <section class="py-5">
        <div class="container">
            <div class="row">
                <!-- Sidebar Nav -->
                <div class="col-lg-3 d-none d-lg-block">
                    <div class="privacy-nav">
                        <a href="#info-collection" class="nav-link-custom active mb-2">1. Info Collection</a>
                        <a href="#info-usage" class="nav-link-custom mb-2">2. Usage</a>
                        <a href="#cookies" class="nav-link-custom mb-2">3. Cookies</a>
                        <a href="#security" class="nav-link-custom mb-2">4. Security</a>
                        <a href="#rights" class="nav-link-custom mb-2">5. Your Rights</a>
                        <a href="#contact" class="nav-link-custom">6. Contact</a>
                    </div>
                </div>

                <!-- Content -->
                <div class="col-lg-9">
                    <div id="info-collection" class="policy-section">
                        <div class="section-icon"><i class="bi bi-person-badge"></i></div>
                        <h3 class="fw-bold mb-3">1. Information We Collect</h3>
                        <p class="text-muted">We collect information you provide directly to us when you create an account, make a purchase, or communicate with our support team. This include:</p>
                        <ul class="text-muted">
                            <li><strong>Identity Data:</strong> Name, username, or similar identifier.</li>
                            <li><strong>Contact Data:</strong> Email address and billing address.</li>
                            <li><strong>Financial Data:</strong> Details about payments (processed securely via encrypted gateways).</li>
                            <li><strong>Technical Data:</strong> IP address, login data, browser type and version.</li>
                        </ul>
                    </div>

                    <div id="info-usage" class="policy-section">
                        <div class="section-icon"><i class="bi bi-briefcase"></i></div>
                        <h3 class="fw-bold mb-3">2. How We Use Your Information</h3>
                        <p class="text-muted">We use your information only when the law allows us to. Most commonly, we use your data in the following circumstances:</p>
                        <div class="row g-4 mt-2">
                            <div class="col-md-6 text-muted">
                                <h6 class="fw-bold text-dark">To provide products:</h6>
                                <p class="small">To register you as a new customer and process your orders.</p>
                            </div>
                            <div class="col-md-6 text-muted">
                                <h6 class="fw-bold text-dark">Support:</h6>
                                <p class="small">To manage our relationship with you and provide technical assistance.</p>
                            </div>
                            <div class="col-md-6 text-muted">
                                <h6 class="fw-bold text-dark">Security:</h6>
                                <p class="small">To protect our website and your data from fraudulent activities.</p>
                            </div>
                            <div class="col-md-6 text-muted">
                                <h6 class="fw-bold text-dark">Communication:</h6>
                                <p class="small">To send you updates about our services or changes to our terms.</p>
                            </div>
                        </div>
                    </div>

                    <div id="cookies" class="policy-section">
                        <div class="section-icon"><i class="bi bi-shield-check"></i></div>
                        <h3 class="fw-bold mb-3">3. Cookies & Tracking</h3>
                        <p class="text-muted">We use cookies to enhance your browsing experience. Cookies are small files that a site transfer to your computer's hard drive through your Web browser. They allow the site to recognize your browser and capture/remember certain information like items in your shopping cart.</p>
                    </div>

                    <div id="security" class="policy-section">
                        <div class="section-icon"><i class="bi bi-lock"></i></div>
                        <h3 class="fw-bold mb-3">4. Data Security</h3>
                        <p class="text-muted">We have put in place appropriate security measures to prevent your personal data from being accidentally lost, used or accessed in an unauthorized way, altered or disclosed. We use SSL encryption for all data transmissions.</p>
                    </div>

                    <div id="#rights" class="policy-section">
                        <div class="section-icon"><i class="bi bi-shield-lock"></i></div>
                        <h3 class="fw-bold mb-3">5. Your Rights</h3>
                        <p class="text-muted">Depending on your location, you may have the following rights regarding your personal data:</p>
                        <ul class="text-muted">
                            <li>Right to access your personal data.</li>
                            <li>Right to request correction of your personal data.</li>
                            <li>Right to request erasure of your personal data.</li>
                            <li>Right to object to processing of your data.</li>
                        </ul>
                    </div>

                    <div id="contact" class="policy-section">
                        <div class="section-icon"><i class="bi bi-envelope"></i></div>
                        <h3 class="fw-bold mb-3">6. Contact Us</h3>
                        <p class="text-muted mb-4">If you have any questions about this Privacy Policy or our practices, please reach out to our team.</p>
                        <div class="d-flex gap-3">
                            <a href="mailto:privacy@kambojdigital.com" class="btn btn-primary rounded-pill px-4">Email Privacy Officer</a>
                            <a href="contact.php" class="btn btn-outline-dark rounded-pill px-4">Support Form</a>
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
    <script>
        // Simple scroll spy for sidebar
        window.addEventListener('scroll', () => {
            const sections = document.querySelectorAll('.policy-section');
            const navLinks = document.querySelectorAll('.nav-link-custom');
            
            let current = '';
            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                if (pageYOffset >= sectionTop - 150) {
                    current = section.getAttribute('id');
                }
            });

            navLinks.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href') === `#${current}`) {
                    link.classList.add('active');
                }
            });
        });
    </script>
</body>
</html>
