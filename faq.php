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
    <title>FAQ - Kamboj Digital</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="assets/css/ecommerce-enhancements.css" rel="stylesheet">
</head>
<body>
    <?php $activePage = 'faq'; ?>
    <?php include 'partials/navbar.php'; ?>

    <section class="py-5">
        <div class="container">
            <div class="row mb-4">
                <div class="col-lg-8 mx-auto text-center">
                    <h1 class="display-5 fw-bold text-gradient">Frequently Asked Questions</h1>
                    <p class="lead text-muted mt-3">Quick answers to common questions about Kamboj Digital, payments, and downloads.</p>
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="accordion" id="faqAccordionPage">
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingOne">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                    How do I access my purchased products?
                                </button>
                            </h2>
                            <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordionPage">
                                <div class="accordion-body">
                                    After successful payment, you will receive an email with download links. You can also login to your account and go to the <strong>Orders / Downloads</strong> section to re-download your products anytime.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingTwo">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                    Which payment methods are supported?
                                </button>
                            </h2>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordionPage">
                                <div class="accordion-body">
                                    We support multiple gateways such as Razorpay, Stripe, and PayPal. You can pay using UPI, credit/debit cards, net banking, or wallets depending on your region.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingThree">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                    Do you offer refunds?
                                </button>
                            </h2>
                            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordionPage">
                                <div class="accordion-body">
                                    Yes. Please read our <a href="refund.php">Refund Policy</a> for detailed conditions and instructions on how to request a refund.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingFour">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                    Can I use products for commercial projects?
                                </button>
                            </h2>
                            <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordionPage">
                                <div class="accordion-body">
                                    In most cases, yes, but usage is governed by the license of each product. Please review the <a href="license.php">License</a> page or individual product details for allowed usage.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingFive">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">
                                    I have another question. How can I contact support?
                                </button>
                            </h2>
                            <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordionPage">
                                <div class="accordion-body">
                                    You can reach us via the <a href="contact.php">Contact</a> page or open a ticket from the <a href="support.php">Support</a> page after logging into your account.
                                </div>
                            </div>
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
