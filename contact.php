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
    <title>Contact Us - Kamboj Digital</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="assets/css/ecommerce-enhancements.css" rel="stylesheet">
</head>
<body>
    <?php $activePage = 'contact'; ?>
    <!-- Desktop Navbar -->
    <!-- Navigation -->
    <?php include __DIR__ . '/partials/navbar.php'; ?>

    <!-- Contact Content -->
    <section class="py-5">
        <div class="container">
            <div class="row mb-4">
                <div class="col-lg-8 mx-auto text-center">
                    <h1 class="display-5 fw-bold text-gradient">Contact Us</h1>
                    <p class="lead text-muted mt-3">
                        Have questions about a product, payments, or support? Send us a message and well get back to you.
                    </p>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <h3 class="fw-bold mb-3">Send a Message</h3>
                            <form id="contact-form">
                                <div class="mb-3">
                                    <label class="form-label" for="name">Name</label>
                                    <input type="text" class="form-control" id="name" name="name" value="<?php echo $user ? htmlspecialchars($user['name']) : ''; ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label" for="email">Email</label>
                                    <input type="email" class="form-control" id="email" name="email" value="<?php echo $user ? htmlspecialchars($user['email']) : ''; ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label" for="subject">Subject</label>
                                    <input type="text" class="form-control" id="subject" name="subject" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label" for="message">Message</label>
                                    <textarea class="form-control" id="message" name="message" rows="4" required></textarea>
                                </div>
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-send me-2"></i>Send Message
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <h3 class="fw-bold mb-3">Contact Details</h3>
                            <p class="text-muted">You can also reach us via email or follow us on social media.</p>
                            <ul class="list-unstyled">
                                <li class="mb-3">
                                    <i class="bi bi-envelope-fill text-primary me-2"></i>
                                    <strong>Email:</strong> support@kambojdigital.com
                                </li>
                                <li class="mb-3">
                                    <i class="bi bi-chat-dots-fill text-success me-2"></i>
                                    <strong>Support Hours:</strong> MonSat, 10:00 AM  7:00 PM (IST)
                                </li>
                                <li class="mb-3">
                                    <i class="bi bi-geo-alt-fill text-danger me-2"></i>
                                    <strong>Location:</strong> India (Online-first business)
                                </li>
                            </ul>
                            <h4 class="h6 fw-bold mt-4 mb-2">Follow Us</h4>
                            <div class="social-links">
                                <a href="#" class="text-dark me-2 fs-5"><i class="bi bi-facebook"></i></a>
                                <a href="#" class="text-dark me-2 fs-5"><i class="bi bi-twitter"></i></a>
                                <a href="#" class="text-dark me-2 fs-5"><i class="bi bi-instagram"></i></a>
                                <a href="#" class="text-dark fs-5"><i class="bi bi-linkedin"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <?php include 'partials/footer.php'; ?>

    <!-- Mobile Bottom Navigation -->


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>
