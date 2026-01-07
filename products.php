<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Get filters from URL
$category = $_GET['category'] ?? null;
$search = $_GET['search'] ?? null;
$sort = $_GET['sort'] ?? 'newest';
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$limit = 12;
$offset = ($page - 1) * $limit;

// Get products
$products = getProducts($category, $search, $limit, $offset);
$categories = getCategories();

// Get current category info
$currentCategory = null;
if ($category) {
    $currentCategory = getCategoryBySlug($category);
}

// User setup
$user = null;
if (isset($_SESSION['user_id'])) {
    $maybeUser = getUserById($_SESSION['user_id']);
    if ($maybeUser && empty($maybeUser['is_admin'])) {
        $user = $maybeUser;
    }
}

$pageTitle = 'Products';
if ($currentCategory) {
    $pageTitle = $currentCategory['name'];
} elseif ($search) {
    $pageTitle = 'Search Results';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?> - Kamboj Digital</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/style.css?v=<?php echo time(); ?>" rel="stylesheet">
</head>
<body class="bg-light">
    <?php $activePage = 'products'; ?>
    <?php include 'partials/navbar.php'; ?>

    <!-- Header Section -->
    <div class="bg-white border-bottom py-4 mb-4">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 mb-3 mb-md-0">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-1 small text-muted">
                            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                            <li class="breadcrumb-item active">Products</li>
                        </ol>
                    </nav>
                    <h1 class="h3 fw-bold mb-0 text-dark">
                        <?php echo htmlspecialchars($pageTitle); ?>
                        <?php if ($search): ?>
                            <small class="text-muted fs-6 font-monospace">"<?php echo htmlspecialchars($search); ?>"</small>
                        <?php endif; ?>
                    </h1>
                </div>
                <div class="col-md-6 text-md-end">
                    <form class="d-inline-flex gap-2" method="GET">
                        <?php if ($category): ?>
                            <input type="hidden" name="category" value="<?php echo htmlspecialchars($category); ?>">
                        <?php endif; ?>
                        <?php if ($search): ?>
                            <input type="hidden" name="search" value="<?php echo htmlspecialchars($search); ?>">
                        <?php endif; ?>
                        
                        <select class="form-select w-auto" name="sort" onchange="this.form.submit()">
                            <option value="newest" <?php echo $sort === 'newest' ? 'selected' : ''; ?>>Newest</option>
                            <option value="price_low" <?php echo $sort === 'price_low' ? 'selected' : ''; ?>>Price: Low to High</option>
                            <option value="price_high" <?php echo $sort === 'price_high' ? 'selected' : ''; ?>>Price: High to Low</option>
                        </select>
                    </form>
                </div>
            </div>
            
            <!-- Category Pills -->
            <div class="mt-4 d-flex gap-2 overflow-auto pb-2" style="scrollbar-width: none;">
                <a href="products.php" class="btn btn-sm rounded-pill <?php echo !$category ? 'btn-dark' : 'btn-filter'; ?>">All</a>
                <?php foreach ($categories as $cat): ?>
                    <a href="products.php?category=<?php echo $cat['slug']; ?>" class="btn btn-sm rounded-pill <?php echo $category === $cat['slug'] ? 'btn-dark' : 'btn-filter'; ?> text-nowrap">
                        <?php echo htmlspecialchars($cat['name']); ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Products Grid -->
    <section class="container pb-5">
        <?php if (empty($products)): ?>
            <div class="text-center py-5">
                <div class="mb-3">
                    <i class="bi bi-search display-1 text-muted opacity-25"></i>
                </div>
                <h3 class="fw-bold">No products found</h3>
                <p class="text-muted">Try adjusting your filters or search criteria.</p>
                <a href="products.php" class="btn btn-primary-custom px-4 mt-3">Reset Filters</a>
            </div>
        <?php else: ?>
            <div class="row g-4 items-grid">
                <?php foreach ($products as $product): ?>
                    <?php 
                        $images = !empty($product['images']) ? json_decode($product['images'], true) : [];
                        $mainImage = !empty($images) ? 'uploads/products/' . $images[0] : 'assets/images/placeholder.jpg';
                        $price = $product['sale_price'] ?: $product['price'];
                        $isSale = !empty($product['sale_price']) && $product['sale_price'] < $product['price'];
                    ?>
                    <div class="col-6 col-md-4 col-lg-3 reveal">
                        <div class="card card-hover border-0 h-100 bg-white">
                            <div class="position-relative p-2 p-md-3">
                                <a href="product.php?slug=<?php echo $product['slug']; ?>" class="d-block" style="aspect-ratio: 1; overflow: hidden; border-radius: 12px;">
                                    <img src="<?php echo htmlspecialchars($mainImage); ?>" alt="<?php echo htmlspecialchars($product['title']); ?>" class="img-fluid w-100 h-100 p-3" style="object-fit: contain; transition: transform 0.5s;">
                                </a>
                                <?php if ($isSale): ?>
                                    <span class="badge bg-danger position-absolute top-0 start-0 m-3 shadow-sm text-uppercase" style="font-size: 0.7rem;">Sale</span>
                                <?php endif; ?>
                            </div>
                            <div class="card-body pt-0">
                                <div class="text-muted small mb-1 text-uppercase text-truncate" style="font-size: 0.7rem; letter-spacing: 0.5px;">
                                    <?php echo htmlspecialchars($product['category_name'] ?? 'Electronics'); ?>
                                </div>
                                <h5 class="card-title fw-bold mb-2 text-truncate" style="font-size: 1rem;">
                                    <a href="product.php?slug=<?php echo $product['slug']; ?>" class="text-decoration-none text-dark stretched-link">
                                        <?php echo htmlspecialchars($product['title']); ?>
                                    </a>
                                </h5>
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="price-wrapper">
                                        <span class="fw-bold fs-5 text-primary">₹<?php echo number_format($price); ?></span>
                                        <?php if ($isSale): ?>
                                            <small class="text-muted text-decoration-line-through ms-1" style="font-size: 0.8rem;">₹<?php echo number_format($product['price']); ?></small>
                                        <?php endif; ?>
                                    </div>
                                    <button class="btn btn-light rounded-circle text-primary add-to-cart-btn shadow-sm" 
                                            data-product-id="<?php echo $product['id']; ?>" 
                                            style="width: 36px; height: 36px; z-index: 2; position: relative;"
                                            title="Add to Cart">
                                        <i class="bi bi-plus-lg"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Pagination (if needed) -->
            <?php if (count($products) >= $limit): ?>
            <div class="text-center mt-5">
                <a href="products.php?page=<?php echo $page + 1; ?>&category=<?php echo htmlspecialchars($category ?? ''); ?>&search=<?php echo htmlspecialchars($search ?? ''); ?>" class="btn btn-outline-dark rounded-pill px-4">
                    Load More <i class="bi bi-chevron-down ms-1"></i>
                </a>
            </div>
            <?php endif; ?>
            
        <?php endif; ?>
    </section>

    <?php include 'partials/footer.php'; ?>


    <!-- JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>
