<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Check if user is logged in
$user = null;
if (isset($_SESSION['user_id'])) {
    $maybeUser = getUserById($_SESSION['user_id']);
    if ($maybeUser && empty($maybeUser['is_admin'])) {
        $user = $maybeUser;
    }
}

// Get products
$bestSellers = getProducts(null, null, 4); // Fetch 4 best sellers
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Kamboj Digital - Official Electronics Store</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="assets/css/ecommerce-enhancements.css?v=<?php echo time(); ?>">
    
    <style>
        /* Local overrides for Hero */
        .hero-section {
            background: linear-gradient(135deg, #f0f4ff 0%, #fff 100%);
            padding: 80px 0;
            overflow: hidden;
            position: relative;
        }
        .hero-img {
            max-width: 100%;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            animation: float 6s ease-in-out infinite;
        }
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
            100% { transform: translateY(0px); }
        }
    </style>
</head>
<body class="bg-light">

    <?php include 'partials/navbar.php'; ?>

    <!-- Main Hero Carousel -->
    <div id="heroCarousel" class="carousel slide hero-carousel" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>
        <div class="carousel-inner">
            <!-- Slide 1 -->
            <div class="carousel-item active" style="background: linear-gradient(135deg, #0F172A 0%, #1E293B 100%);">
                <div class="container h-100">
                    <div class="row h-100 align-items-center">
                        <div class="col-lg-6 text-white carousel-caption d-none d-md-block" style="position: static; text-align: left; padding: 0;">
                            <span class="badge bg-primary mb-3">New Arrivals</span>
                            <h2 class="display-3 fw-bold mb-4">Next Gen <span class="text-primary">Performance</span></h2>
                            <p class="lead mb-4 opacity-75">Experience the future with our latest collection of premium gadgets and accessories.</p>
                            <a href="products.php" class="btn btn-primary-custom btn-lg">Shop Now <i class="bi bi-arrow-right ms-2"></i></a>
                        </div>
                        <div class="col-lg-6 d-flex align-items-center justify-content-center">
                            <img src="assets/images/hero_gadgets.png" class="img-fluid reveal" alt="Gadgets" style="max-height: 450px; filter: drop-shadow(0 10px 20px rgba(0,0,0,0.3));">
                        </div>
                    </div>
                </div>
            </div>
            <!-- Slide 2 -->
            <div class="carousel-item" style="background: linear-gradient(135deg, #000000 0%, #1a1a1a 100%);">
                <div class="container h-100">
                    <div class="row h-100 align-items-center">
                        <div class="col-lg-6 text-white carousel-caption d-none d-md-block" style="position: static; text-align: left; padding: 0;">
                            <span class="badge bg-danger mb-3">Limited Time Offer</span>
                            <h2 class="display-3 fw-bold mb-4">Premium <span class="text-danger">Audio</span></h2>
                            <p class="lead mb-4 opacity-75">Immerse yourself in crystal clear sound with our new range of noise-cancelling headphones.</p>
                            <a href="products.php?category=audio" class="btn btn-light btn-lg rounded-pill fw-bold text-dark">Explore Audio <i class="bi bi-headphones ms-2"></i></a>
                        </div>
                        <div class="col-lg-6 d-flex align-items-center justify-content-center">
                            <img src="assets/images/cat_tv.png" class="img-fluid" alt="Audio" style="max-height: 450px;">
                        </div>
                    </div>
                </div>
            </div>
             <!-- Slide 3 -->
             <div class="carousel-item" style="background: linear-gradient(135deg, #1a237e 0%, #283593 100%);">
                <div class="container h-100">
                    <div class="row h-100 align-items-center">
                        <div class="col-lg-6 text-white carousel-caption d-none d-md-block" style="position: static; text-align: left; padding: 0;">
                            <span class="badge bg-warning text-dark mb-3">Back in Stock</span>
                            <h2 class="display-3 fw-bold mb-4">Ultimate <span class="text-warning">Gaming</span></h2>
                            <p class="lead mb-4 opacity-75">Level up your game with high-performance laptops and gear designed for champions.</p>
                            <a href="products.php?category=laptops" class="btn btn-warning btn-lg rounded-pill fw-bold">Shop Gaming <i class="bi bi-controller ms-2"></i></a>
                        </div>
                        <div class="col-lg-6 d-flex align-items-center justify-content-center">
                            <img src="assets/images/cat_laptop.png" class="img-fluid" alt="Gaming" style="max-height: 450px;">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

    <!-- Categories -->
    <section class="py-5 bg-white">
        <div class="container">
            <div class="d-flex justify-content-between align-items-end mb-4 text-center text-md-start">
                <div>
                    <h2 class="fw-bold mb-1">Shop by Category</h2>
                    <p class="text-muted mb-0">Browse our wide range of premium electronics</p>
                </div>
                <a href="products.php" class="text-decoration-none fw-bold d-none d-md-block">View All <i class="bi bi-arrow-right"></i></a>
            </div>

            <div class="row g-4">
                <!-- Smartphones -->
                <div class="col-6 col-md-3 reveal">
                    <a href="products.php?category=smartphones" class="card card-hover h-100 text-decoration-none border-0 shadow-sm">
                        <div class="p-4 text-center">
                            <img src="assets/images/cat_mobile.png" alt="Mobiles" class="img-fluid mb-3" style="height: 120px; object-fit: contain;">
                            <h5 class="fw-bold text-dark">Mobiles</h5>
                            <p class="text-muted small">Flagships & 5G</p>
                        </div>
                    </a>
                </div>
                <!-- Laptops -->
                <div class="col-6 col-md-3 reveal">
                    <a href="products.php?category=laptops" class="card card-hover h-100 text-decoration-none border-0 shadow-sm">
                        <div class="p-4 text-center">
                            <img src="assets/images/cat_laptop.png" alt="Laptops" class="img-fluid mb-3" style="height: 120px; object-fit: contain;">
                            <h5 class="fw-bold text-dark">Laptops</h5>
                            <p class="text-muted small">Work & Gaming</p>
                        </div>
                    </a>
                </div>
                <!-- Audio -->
                <div class="col-6 col-md-3 reveal">
                    <a href="products.php?category=audio" class="card card-hover h-100 text-decoration-none border-0 shadow-sm">
                        <div class="p-4 text-center">
                            <img src="assets/images/cat_tv.png" alt="Audio" class="img-fluid mb-3" style="height: 120px; object-fit: contain;">
                            <h5 class="fw-bold text-dark">TV & Audio</h5>
                            <p class="text-muted small">Cinematic Sound</p>
                        </div>
                    </a>
                </div>
                <!-- Accessories -->
                <div class="col-6 col-md-3 reveal">
                    <a href="products.php?category=accessories" class="card card-hover h-100 text-decoration-none border-0 shadow-sm">
                        <div class="p-4 text-center">
                            <img src="assets/images/cat_accessories.png" alt="Accessories" class="img-fluid mb-3" style="height: 120px; object-fit: contain;">
                            <h5 class="fw-bold text-dark">Accessories</h5>
                            <p class="text-muted small">Smart & Useful</p>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Best Sellers -->
    <section class="py-5 bg-soft">
        <div class="container">
            <h2 class="fw-bold text-center mb-5">Trending Products</h2>
            
            <div class="row g-4">
                <?php foreach ($bestSellers as $product): ?>
                    <?php 
                        $images = !empty($product['images']) ? json_decode($product['images'], true) : [];
                        $mainImage = !empty($images) ? 'uploads/products/' . $images[0] : 'assets/images/placeholder.jpg';
                    ?>
                    <div class="col-md-3 col-sm-6 reveal">
                        <div class="card card-hover border-0 h-100 bg-white">
    <div class="position-relative p-3">
                                <?php if (!empty($product['sale_price']) && $product['sale_price'] < $product['price']): ?>
                                    <span class="badge bg-danger position-absolute top-0 start-0 m-3">Sale</span>
                                <?php else: ?>
                                    <span class="badge bg-primary position-absolute top-0 start-0 m-3">New</span>
                                <?php endif; ?>
                                <a href="product.php?slug=<?php echo $product['slug']; ?>">
                                    <img src="<?php echo htmlspecialchars($mainImage); ?>" class="card-img-top rounded-3" alt="<?php echo htmlspecialchars($product['title']); ?>">
                                </a>
                            </div>
                            <div class="card-body">
                                <p class="small text-muted mb-1"><?php echo htmlspecialchars($product['category_name'] ?? 'Gadget'); ?></p>
                                <a href="product.php?slug=<?php echo $product['slug']; ?>" class="text-decoration-none text-dark">
                                    <h5 class="card-title fw-bold text-truncate"><?php echo htmlspecialchars($product['title']); ?></h5>
                                </a>
                                
                                <!-- Rating -->
                                <div class="mb-2">
                                    <small class="text-warning">
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-fill"></i>
                                        <i class="bi bi-star-half"></i>
                                    </small>
                                    <small class="text-muted">(4.5)</small>
                                </div>

                                <div class="mt-2">
                                    <?php if (!empty($product['sale_price']) && $product['sale_price'] < $product['price']): ?>
                                        <div class="d-flex align-items-center gap-2 mb-1">
                                            <span class="text-decoration-line-through text-muted small">₹<?php echo number_format($product['price']); ?></span>
                                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2 py-0 border border-success border-opacity-25" style="font-size: 0.7rem;">
                                                <?php echo round(($product['price'] - $product['sale_price']) / $product['price'] * 100); ?>% OFF
                                            </span>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="fs-5 fw-bold text-primary">₹<?php echo number_format($product['sale_price']); ?></span>
                                            <button class="btn btn-light rounded-circle text-primary add-to-cart-btn hover-scale shadow-sm" data-product-id="<?php echo $product['id']; ?>"><i class="bi bi-cart-plus"></i></button>
                                        </div>
                                    <?php else: ?>
                                        <div class="d-flex justify-content-between align-items-center mt-3">
                                            <span class="fs-5 fw-bold text-primary">₹<?php echo number_format($product['price']); ?></span>
                                            <button class="btn btn-light rounded-circle text-primary add-to-cart-btn hover-scale shadow-sm" data-product-id="<?php echo $product['id']; ?>"><i class="bi bi-cart-plus"></i></button>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div class="text-center mt-5">
                <a href="products.php" class="btn btn-outline-dark px-5 rounded-pill">View All Products</a>
            </div>
        </div>
    </section>

    <!-- Brand Trust -->
    <section class="py-5 bg-white border-top">
        <div class="container">
            <div class="row g-4 text-center">
                <div class="col-md-3 col-6">
                    <div class="p-3">
                        <i class="bi bi-truck display-5 text-primary mb-3"></i>
                        <h5 class="fw-bold">Fast Delivery</h5>
                        <p class="small text-muted">Across India</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="p-3">
                        <i class="bi bi-shield-check display-5 text-primary mb-3"></i>
                        <h5 class="fw-bold">Authentic</h5>
                        <p class="small text-muted">100% Original</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="p-3">
                        <i class="bi bi-credit-card display-5 text-primary mb-3"></i>
                        <h5 class="fw-bold">Secure Pay</h5>
                        <p class="small text-muted">Safe Transactions</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="p-3">
                        <i class="bi bi-headset display-5 text-primary mb-3"></i>
                        <h5 class="fw-bold">Support</h5>
                        <p class="small text-muted">Online 24/7</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include 'partials/footer.php'; ?>
    
    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js?v=<?php echo time(); ?>"></script>
</body>
</html>
