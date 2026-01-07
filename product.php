<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Get product slug from URL
$slug = $_GET['slug'] ?? '';

if (empty($slug)) {
    header('Location: products.php');
    exit;
}

// Get product details
$product = getProductBySlug($slug);

if (!$product) {
    header('Location: products.php');
    exit;
}

// Increment product views
incrementProductViews($product['id']);

// Get related products
$relatedProducts = getProducts($product['category_slug'], null, 4);
$relatedProducts = array_filter($relatedProducts, function($p) use ($product) {
    return $p['id'] !== $product['id'];
});

// Check if user is logged in (frontend should ignore admin-only logins)
$user = null;
if (isset($_SESSION['user_id'])) {
    $maybeUser = getUserById($_SESSION['user_id']);
    if ($maybeUser && empty($maybeUser['is_admin'])) {
        $user = $maybeUser;
    }
}

// Parse product images
$images = $product['images'] ? json_decode($product['images'], true) : [];
$mainImage = !empty($images) ? 'uploads/products/' . $images[0] : 'assets/images/placeholder.jpg';

// Calculate prices
$salePrice = $product['sale_price'] ? floatval($product['sale_price']) : null;
$regularPrice = floatval($product['price']);
$finalPrice = $salePrice ?: $regularPrice;
$discountPercent = $salePrice ? round((($regularPrice - $salePrice) / $regularPrice) * 100) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['title']); ?> - Kamboj Digital</title>
    <meta name="description" content="<?php echo htmlspecialchars($product['short_description'] ?: substr($product['description'], 0, 160)); ?>">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="assets/css/ecommerce-enhancements.css" rel="stylesheet">
</head>
<body>
    <?php $activePage = 'products'; ?>
    <!-- Navigation -->
    <?php include __DIR__ . '/partials/navbar.php'; ?>

    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="d-none d-lg-block bg-light py-2">
        <div class="container">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="products.php">Products</a></li>
                <?php if ($product['category_name']): ?>
                    <li class="breadcrumb-item">
                        <a href="products.php?category=<?php echo $product['category_slug']; ?>">
                            <?php echo htmlspecialchars($product['category_name']); ?>
                        </a>
                    </li>
                <?php endif; ?>
                <li class="breadcrumb-item active" aria-current="page">
                    <?php echo htmlspecialchars($product['title']); ?>
                </li>
            </ol>
        </div>
    </nav>

    <!-- Product Details Section -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <!-- Product Images -->
                <div class="col-lg-6 mb-4">
                    <div class="product-images">
                        <!-- Main Image -->
                        <div class="main-image mb-3">
                            <img src="<?php echo $mainImage; ?>" class="img-fluid rounded shadow" 
                                 alt="<?php echo htmlspecialchars($product['title']); ?>" id="main-product-image">
                            <?php if ($discountPercent > 0): ?>
                                <span class="badge bg-danger position-absolute top-0 end-0 m-3 fs-6">
                                    <?php echo $discountPercent; ?>% OFF
                                </span>
                            <?php endif; ?>
                            <?php if ($product['is_featured']): ?>
                                <span class="badge bg-warning position-absolute top-0 start-0 m-3">Featured</span>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Thumbnail Images -->
                        <?php if (count($images) > 1): ?>
                            <div class="thumbnail-images">
                                <div class="row g-2">
                                    <?php foreach ($images as $index => $image): ?>
                                        <div class="col-3">
                                            <img src="uploads/products/<?php echo $image; ?>" 
                                                 class="img-fluid rounded thumbnail-img <?php echo $index === 0 ? 'active' : ''; ?>" 
                                                 alt="<?php echo htmlspecialchars($product['title']); ?>"
                                                 onclick="changeMainImage(this.src)">
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Product Info -->
                <div class="col-lg-6">
                    <div class="product-info">
                        <!-- Category -->
                        <?php if ($product['category_name']): ?>
                            <p class="text-muted mb-2">
                                <a href="products.php?category=<?php echo $product['category_slug']; ?>" 
                                   class="text-decoration-none">
                                    <?php echo htmlspecialchars($product['category_name']); ?>
                                </a>
                            </p>
                        <?php endif; ?>

                        <!-- Title -->
                        <h1 class="display-6 fw-bold mb-3"><?php echo htmlspecialchars($product['title']); ?></h1>

                        <!-- Price -->
                        <div class="price-section mb-4">
                            <div class="d-flex align-items-center mb-2">
                                <span class="display-6 text-primary fw-bold me-3">₹<?php echo number_format($finalPrice, 2); ?></span>
                                <?php if ($salePrice): ?>
                                    <span class="h4 text-muted text-decoration-line-through">₹<?php echo number_format($regularPrice, 2); ?></span>
                                    <span class="badge bg-success ms-2">Save ₹<?php echo number_format($regularPrice - $salePrice, 2); ?></span>
                                <?php endif; ?>
                            </div>
                            <p class="text-muted">Inclusive of all taxes</p>
                        </div>

                        <!-- Short Description -->
                        <?php if ($product['short_description']): ?>
                            <div class="short-description mb-4">
	                            <?php
	                            $allowedShortDescTags = '<b><strong><i><em>';
	                            $cleanShortDesc = strip_tags($product['short_description'], $allowedShortDescTags);
	                            echo '<p class="lead">' . nl2br($cleanShortDesc) . '</p>';
	                            ?>
                            </div>
                        <?php endif; ?>

                        <!-- Product Stats -->
                        <div class="product-stats mb-4">
                            <div class="row text-center">
                                <div class="col-4">
                                    <div class="stat-item">
                                        <i class="bi bi-eye text-primary fs-4"></i>
                                        <p class="mb-0 fw-bold"><?php echo number_format($product['views']); ?></p>
                                        <small class="text-muted">Views</small>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="stat-item">
                                        <i class="bi bi-download text-success fs-4"></i>
                                        <p class="mb-0 fw-bold"><?php echo number_format($product['sales_count']); ?></p>
                                        <small class="text-muted">Sales</small>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <div class="stat-item">
                                        <i class="bi bi-star-fill text-warning fs-4"></i>
                                        <p class="mb-0 fw-bold">4.8</p>
                                        <small class="text-muted">Rating</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="action-buttons mb-4">
                            <div class="d-grid gap-2">
                                <button class="btn btn-primary btn-lg add-to-cart-btn" data-product-id="<?php echo $product['id']; ?>">
                                    <i class="bi bi-cart-plus me-2"></i>Add to Cart
                                </button>
                                <button class="btn btn-success btn-lg" onclick="buyNow(<?php echo $product['id']; ?>)">
                                    <i class="bi bi-lightning-fill me-2"></i>Buy Now
                                </button>
                            </div>
                        </div>

                        <!-- EMI Calculator -->
                        <?php if ($finalPrice >= 10000): ?>
                        <div class="emi-calculator">
                            <h4><i class="bi bi-credit-card me-2"></i>No Cost EMI Available</h4>
                            <div class="emi-options">
                                <div class="emi-option active" data-months="3">
                                    <div class="emi-months">3 Months</div>
                                    <div class="emi-amount">₹<?php echo number_format($finalPrice / 3, 0); ?></div>
                                    <div class="emi-label">per month</div>
                                </div>
                                <div class="emi-option" data-months="6">
                                    <div class="emi-months">6 Months</div>
                                    <div class="emi-amount">₹<?php echo number_format($finalPrice / 6, 0); ?></div>
                                    <div class="emi-label">per month</div>
                                </div>
                                <div class="emi-option" data-months="9">
                                    <div class="emi-months">9 Months</div>
                                    <div class="emi-amount">₹<?php echo number_format($finalPrice / 9, 0); ?></div>
                                    <div class="emi-label">per month</div>
                                </div>
                                <div class="emi-option" data-months="12">
                                    <div class="emi-months">12 Months</div>
                                    <div class="emi-amount">₹<?php echo number_format($finalPrice / 12, 0); ?></div>
                                    <div class="emi-label">per month</div>
                                </div>
                            </div>
                            <p class="mt-3 mb-0 small"><i class="bi bi-info-circle me-1"></i>No Cost EMI available on Credit Cards & Debit Cards</p>
                        </div>
                        <?php endif; ?>

                        <!-- Pincode Checker -->
                        <div class="pincode-checker">
                            <h5><i class="bi bi-geo-alt me-2"></i>Check Delivery</h5>
                            <div class="pincode-input-group">
                                <input type="text" id="pincode-input" placeholder="Enter Pincode" maxlength="6" pattern="[0-9]{6}">
                                <button type="button" id="check-pincode-btn">Check</button>
                            </div>
                            <div class="delivery-info" id="delivery-info"></div>
                        </div>

                        <!-- Trust Badges -->
                        <div class="product-features">
                            <ul class="list-unstyled">
                                <li class="mb-2">
                                    <i class="bi bi-shield-check text-success me-2"></i>
                                    <strong>1 Year Manufacturer Warranty</strong>
                                </li>
                                <li class="mb-2">
                                    <i class="bi bi-arrow-repeat text-success me-2"></i>
                                    <strong>7-Day Replacement Policy</strong>
                                </li>
                                <li class="mb-2">
                                    <i class="bi bi-receipt text-success me-2"></i>
                                    <strong>GST Invoice Available</strong>
                                </li>
                                <li class="mb-2">
                                    <i class="bi bi-truck text-success me-2"></i>
                                    <strong>Free Delivery</strong>
                                </li>
                                <li class="mb-2">
                                    <i class="bi bi-cash-coin text-success me-2"></i>
                                    <strong>Cash on Delivery Available</strong>
                                </li>
                            </ul>
                        </div>

                        <!-- Demo Link -->
                        <?php if ($product['demo_url']): ?>
                            <div class="demo-section mt-4">
                                <a href="<?php echo htmlspecialchars($product['demo_url']); ?>" 
                                   target="_blank" class="btn btn-outline-primary">
                                    <i class="bi bi-play-circle me-2"></i>View Demo
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Product Description & Specifications -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <!-- Tabs for Description and Specs -->
                    <ul class="nav nav-tabs mb-4" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="description-tab" data-bs-toggle="tab" data-bs-target="#description" type="button" role="tab">
                                <i class="bi bi-file-text me-2"></i>Description
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="specifications-tab" data-bs-toggle="tab" data-bs-target="#specifications" type="button" role="tab">
                                <i class="bi bi-list-check me-2"></i>Specifications
                            </button>
                        </li>
                    </ul>
                    
                    <div class="tab-content">
                        <!-- Description Tab -->
                        <div class="tab-pane fade show active" id="description" role="tabpanel">
                            <h2 class="mb-4">Product Description</h2>
                            <div class="description-content">
                                <?php echo nl2br(htmlspecialchars($product['description'])); ?>
                            </div>
                            
                            <!-- Tags -->
                            <?php if ($product['tags']): ?>
                                <div class="tags-section mt-4">
                                    <h5>Tags:</h5>
                                    <div class="tags">
                                        <?php
                                        $tags = explode(',', $product['tags']);
                                        foreach ($tags as $tag):
                                            $tag = trim($tag);
                                            if (!empty($tag)):
                                        ?>
                                            <span class="badge bg-secondary me-2 mb-2"><?php echo htmlspecialchars($tag); ?></span>
                                        <?php
                                            endif;
                                        endforeach;
                                        ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Specifications Tab -->
                        <div class="tab-pane fade" id="specifications" role="tabpanel">
                            <h2 class="mb-4">Technical Specifications</h2>
                            <table class="spec-table table table-bordered">
                                <tbody>
                                    <tr>
                                        <td>Brand</td>
                                        <td><?php echo htmlspecialchars($product['category_name'] ?? 'Kamboj Digital'); ?></td>
                                    </tr>
                                    <tr>
                                        <td>Model</td>
                                        <td><?php echo htmlspecialchars($product['title']); ?></td>
                                    </tr>
                                    <?php if (stripos($product['title'], 'laptop') !== false || stripos($product['title'], 'desktop') !== false): ?>
                                    <tr>
                                        <td>Processor</td>
                                        <td>Intel Core i7 12th Gen / AMD Ryzen 7</td>
                                    </tr>
                                    <tr>
                                        <td>RAM</td>
                                        <td>16GB DDR4</td>
                                    </tr>
                                    <tr>
                                        <td>Storage</td>
                                        <td>512GB SSD</td>
                                    </tr>
                                    <tr>
                                        <td>Display</td>
                                        <td>15.6" Full HD (1920x1080)</td>
                                    </tr>
                                    <tr>
                                        <td>Graphics</td>
                                        <td>NVIDIA GeForce RTX 3050 4GB</td>
                                    </tr>
                                    <tr>
                                        <td>Operating System</td>
                                        <td>Windows 11 Home</td>
                                    </tr>
                                    <tr>
                                        <td>Battery</td>
                                        <td>56Wh, Up to 8 hours</td>
                                    </tr>
                                    <?php elseif (stripos($product['title'], 'phone') !== false || stripos($product['title'], 'smartphone') !== false): ?>
                                    <tr>
                                        <td>Display</td>
                                        <td>6.7" AMOLED, 120Hz</td>
                                    </tr>
                                    <tr>
                                        <td>Processor</td>
                                        <td>Snapdragon 8 Gen 2 / Apple A16 Bionic</td>
                                    </tr>
                                    <tr>
                                        <td>RAM</td>
                                        <td>8GB / 12GB</td>
                                    </tr>
                                    <tr>
                                        <td>Storage</td>
                                        <td>128GB / 256GB / 512GB</td>
                                    </tr>
                                    <tr>
                                        <td>Camera</td>
                                        <td>48MP + 12MP + 8MP (Rear), 32MP (Front)</td>
                                    </tr>
                                    <tr>
                                        <td>Battery</td>
                                        <td>5000mAh with 65W Fast Charging</td>
                                    </tr>
                                    <tr>
                                        <td>Operating System</td>
                                        <td>Android 13 / iOS 17</td>
                                    </tr>
                                    <tr>
                                        <td>5G</td>
                                        <td>Yes</td>
                                    </tr>
                                    <?php endif; ?>
                                    <tr>
                                        <td>Warranty</td>
                                        <td>1 Year Manufacturer Warranty</td>
                                    </tr>
                                    <tr>
                                        <td>In the Box</td>
                                        <td>Device, Charger, USB Cable, User Manual, Warranty Card</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Related Products -->
    <?php if (!empty($relatedProducts)): ?>
        <section class="py-5">
            <div class="container">
                <h2 class="mb-4">Related Products</h2>
                <div class="row">
                    <?php foreach (array_slice($relatedProducts, 0, 4) as $relatedProduct): ?>
                        <?php
                        $relatedImages = $relatedProduct['images'] ? json_decode($relatedProduct['images'], true) : [];
                        $relatedMainImage = !empty($relatedImages) ? 'uploads/products/' . $relatedImages[0] : 'assets/images/placeholder.jpg';
                        $relatedSalePrice = $relatedProduct['sale_price'] ? floatval($relatedProduct['sale_price']) : null;
                        $relatedRegularPrice = floatval($relatedProduct['price']);
                        $relatedFinalPrice = $relatedSalePrice ?: $relatedRegularPrice;
                        ?>
                        <div class="col-lg-3 col-md-6 mb-4">
                            <div class="card product-card h-100">
                                <div class="position-relative">
                                    <img src="<?php echo $relatedMainImage; ?>" class="card-img-top" 
                                         alt="<?php echo htmlspecialchars($relatedProduct['title']); ?>"
                                         data-slug="<?php echo htmlspecialchars($relatedProduct['slug']); ?>">
                                </div>
                                <div class="card-body">
                                    <h5 class="card-title"><?php echo htmlspecialchars($relatedProduct['title']); ?></h5>
                                    <p class="card-text">
                                        <?php echo htmlspecialchars(substr($relatedProduct['description'], 0, 100) . '...'); ?>
                                    </p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="price">
                                            <span class="h5 text-primary">₹<?php echo number_format($relatedFinalPrice, 2); ?></span>
                                            <?php if ($relatedSalePrice): ?>
                                                <small class="text-muted text-decoration-line-through ms-2">
                                                    ₹<?php echo number_format($relatedRegularPrice, 2); ?>
                                                </small>
                                            <?php endif; ?>
                                        </div>
                                        <div class="btn-group" role="group">
                                            <a href="product.php?slug=<?php echo $relatedProduct['slug']; ?>" 
                                               class="btn btn-outline-primary btn-sm">View</a>
                                            <button class="btn btn-primary btn-sm add-to-cart-btn" 
                                                    data-product-id="<?php echo $relatedProduct['id']; ?>">
                                                <i class="bi bi-cart-plus"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- Footer -->
    <?php include 'partials/footer.php'; ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script src="assets/js/main.js"></script>
    <script src="assets/js/ecommerce.js"></script>
    <script src="assets/js/interactive-features.js"></script>
    
    <script>
        // Change main image when thumbnail is clicked
        function changeMainImage(src) {
            document.getElementById('main-product-image').src = src;
            
            // Update active thumbnail
            document.querySelectorAll('.thumbnail-img').forEach(img => {
                img.classList.remove('active');
            });
            event.target.classList.add('active');
        }
        
        // Buy now functionality
        function buyNow(productId) {
            // Add to cart first
            addToCart(productId, 1).then(() => {
                // Redirect to checkout
                window.location.href = 'checkout.php';
            });
        }
        
        // Image zoom functionality
        document.getElementById('main-product-image').addEventListener('click', function() {
            // Create modal for image zoom
            const modal = document.createElement('div');
            modal.className = 'modal fade';
            modal.innerHTML = `
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title"><?php echo htmlspecialchars($product['title']); ?></h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body text-center">
                            <img src="${this.src}" class="img-fluid" alt="<?php echo htmlspecialchars($product['title']); ?>">
                        </div>
                    </div>
                </div>
            `;
            
            document.body.appendChild(modal);
            const bsModal = new bootstrap.Modal(modal);
            bsModal.show();
            
            modal.addEventListener('hidden.bs.modal', function() {
                modal.remove();
            });
        });
        
        // Add CSS for thumbnail active state
        const style = document.createElement('style');
        style.textContent = `
            .thumbnail-img {
                cursor: pointer;
                opacity: 0.7;
                transition: opacity 0.3s ease;
            }
            .thumbnail-img:hover,
            .thumbnail-img.active {
                opacity: 1;
                border: 2px solid var(--bs-primary);
            }
            .main-image {
                position: relative;
                cursor: zoom-in;
            }
        `;
        document.head.appendChild(style);
    </script>
    </script>

</body>
</html>
