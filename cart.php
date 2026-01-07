<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Get cart items
$userId = $_SESSION['user_id'] ?? null;
$sessionId = session_id();
$cartItems = getCartItems($userId, $sessionId);

// Calculate pricing breakdown
$fullPriceTotal = 0;      // Sum of regular prices * qty
$subtotal = 0;            // Sum of sale prices (or regular) * qty

foreach ($cartItems as $item) {
    $regularPrice = floatval($item['price']);
    $salePrice = $item['sale_price'] ? floatval($item['sale_price']) : null;
    $effectivePrice = $salePrice ?: $regularPrice;
    $qty = (int)$item['quantity'];
    
    $fullPriceTotal += $regularPrice * $qty;
    $subtotal += $effectivePrice * $qty;
}

$saleDiscountTotal = max(0, $fullPriceTotal - $subtotal);
$cartTotal = $subtotal;   // For backward compatibility

// Check if user is logged in (frontend should ignore admin-only logins)
$user = null;
if (isset($_SESSION['user_id'])) {
    $maybeUser = getUserById($_SESSION['user_id']);
    if ($maybeUser) {
        $user = $maybeUser;
    }
}

// Pricing base total (no coupons)
$finalTotal = $cartTotal;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - Kamboj Digital</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="assets/css/style.css?v=2.1" rel="stylesheet">
    <link href="assets/css/ecommerce-enhancements.css" rel="stylesheet">
</head>
<body>
    <?php $activePage = 'cart'; ?>
    <!-- Navigation -->
    <?php include __DIR__ . '/partials/navbar.php'; ?>

    <!-- Cart Section -->
    <section class="py-5">
        <div class="container">
            <?php if (isset($error)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i><?php echo $error; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <?php if (isset($success)): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i><?php echo $success; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="row">
                <div class="col-12">
                    <h1 class="display-6 fw-bold mb-4">
                        <i class="bi bi-cart3 me-2"></i>Shopping Cart
                        <small class="text-muted fs-6">(<?php echo count($cartItems); ?> items)</small>
                    </h1>
                </div>
            </div>

            <?php if (empty($cartItems)): ?>
                <!-- Empty Cart -->
                <div class="row">
                    <div class="col-12 text-center py-5">
                        <i class="bi bi-cart-x display-1 text-muted"></i>
                        <h3 class="mt-4">Your cart is empty</h3>
                        <p class="text-muted mb-4">Looks like you haven't added any products to your cart yet.</p>
                        <a href="products.php" class="btn btn-primary btn-lg">
                            <i class="bi bi-arrow-left me-2"></i>Continue Shopping
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <div class="row">
                    <!-- Cart Items -->
                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">Cart Items</h5>
                            </div>
                            <div class="card-body p-0">
                                <?php foreach ($cartItems as $item): ?>
                                    <?php
                                    $images = $item['images'] ? json_decode($item['images'], true) : [];
                                    $mainImage = !empty($images) ? 'uploads/products/' . $images[0] : 'assets/images/placeholder.jpg';
                                    $salePrice = $item['sale_price'] ? floatval($item['sale_price']) : null;
                                    $regularPrice = floatval($item['price']);
                                    $finalPrice = $salePrice ?: $regularPrice;
                                    $itemTotal = $finalPrice * $item['quantity'];
                                    ?>
                                    <div class="cart-item p-4" data-cart-id="<?php echo $item['id']; ?>">
                                        <div class="row align-items-center">
                                            <div class="col-md-2 col-3">
                                                <img src="<?php echo $mainImage; ?>" class="img-fluid rounded" 
                                                     alt="<?php echo htmlspecialchars($item['title']); ?>">
                                            </div>
                                            <div class="col-md-4 col-9">
                                                <h6 class="mb-1"><?php echo htmlspecialchars($item['title']); ?></h6>
                                                <div class="price">
                                                    <span class="text-primary fw-bold">₹<?php echo number_format($finalPrice, 2); ?></span>
                                                    <?php if ($salePrice): ?>
                                                        <small class="text-muted text-decoration-line-through ms-2">
                                                            ₹<?php echo number_format($regularPrice, 2); ?>
                                                        </small>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                            <div class="col-md-3 col-6 mt-3 mt-md-0">
                                                <div class="quantity-controls">
                                                    <div class="input-group">
                                                        <button class="btn btn-outline-secondary btn-sm" type="button" 
                                                                onclick="updateQuantity(<?php echo $item['id']; ?>, <?php echo $item['quantity'] - 1; ?>)">
                                                            <i class="bi bi-dash"></i>
                                                        </button>
                                                        <input type="number" class="form-control form-control-sm text-center" 
                                                               value="<?php echo $item['quantity']; ?>" min="1" 
                                                               onchange="updateQuantity(<?php echo $item['id']; ?>, this.value)">
                                                        <button class="btn btn-outline-secondary btn-sm" type="button" 
                                                                onclick="updateQuantity(<?php echo $item['id']; ?>, <?php echo $item['quantity'] + 1; ?>)">
                                                            <i class="bi bi-plus"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-2 col-4 mt-3 mt-md-0 text-end">
                                                <div class="item-total fw-bold">₹<?php echo number_format($itemTotal, 2); ?></div>
                                            </div>
                                            <div class="col-md-1 col-2 mt-3 mt-md-0 text-end">
                                                <button class="btn btn-outline-danger btn-sm remove-from-cart-btn" 
                                                        data-cart-id="<?php echo $item['id']; ?>" title="Remove item">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        
                        <!-- Continue Shopping -->
                        <div class="mt-4">
                            <a href="products.php" class="btn btn-outline-primary">
                                <i class="bi bi-arrow-left me-2"></i>Continue Shopping
                            </a>
                        </div>
                    </div>

                    <!-- Cart Summary -->
                    <div class="col-lg-4 mt-4 mt-lg-0">
                        <div class="card cart-summary">
                            <div class="card-header">
                                <h5 class="mb-0">Order Summary</h5>
                            </div>
                            <div class="card-body">
                                <!-- Price Breakdown -->
                                <?php
                                    // Shipping configuration: read from settings (default 0)
                                    $shippingCharge = (float) getSetting('shipping_cost', 0);

                                    // Recalculate tax and grand total based on final total
                                    $taxAmount = $finalTotal * 0.18;
                                    $grandTotal = $finalTotal + $taxAmount + $shippingCharge;
                                ?>
                                <div class="price-breakdown">
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Full Price:</span>
                                        <span>₹<?php echo number_format($fullPriceTotal, 2); ?></span>
                                    </div>

                                    <div class="d-flex justify-content-between mb-2 text-success">
                                        <span>Sale Discount:</span>
                                        <span>-₹<?php echo number_format($saleDiscountTotal, 2); ?></span>
                                    </div>

                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Subtotal:</span>
                                        <span>₹<?php echo number_format($subtotal, 2); ?></span>
                                    </div>

                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Tax (18% GST):</span>
                                        <span>₹<?php echo number_format($taxAmount, 2); ?></span>
                                    </div>

                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Shipping:</span>
                                        <span>₹<?php echo number_format($shippingCharge, 2); ?></span>
                                    </div>

                                    <hr>

                                    <div class="d-flex justify-content-between mb-3">
                                        <strong>Total:</strong>
                                        <strong class="text-primary">₹<?php echo number_format($grandTotal, 2); ?></strong>
                                    </div>
                                </div>

                                <!-- Checkout Button -->
                                <div class="d-grid">
                                    <?php if ($user): ?>
                                        <a href="checkout.php" class="btn btn-primary btn-lg">
                                            <i class="bi bi-credit-card me-2"></i>Proceed to Checkout
                                        </a>
                                    <?php else: ?>
                                        <a href="auth/login.php?redirect=checkout.php" class="btn btn-primary btn-lg">
                                            <i class="bi bi-person me-2"></i>Login to Checkout
                                        </a>
                                    <?php endif; ?>
                                </div>

                                <!-- Security Features -->
                                <div class="security-features mt-4">
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="bi bi-shield-check text-success me-2"></i>
                                        <small>Secure SSL encryption</small>
                                    </div>
                                    <div class="d-flex align-items-center mb-2">
                                        <i class="bi bi-arrow-clockwise text-info me-2"></i>
                                        <small>30-day money back guarantee</small>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-download text-primary me-2"></i>
                                        <small>Instant download after payment</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Footer -->
    <?php include 'partials/footer.php'; ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script src="assets/js/main.js"></script>
    
    <script>
        // Update quantity function
        async function updateQuantity(cartId, newQuantity) {
            if (newQuantity < 1) {
                if (confirm('Remove this item from cart?')) {
                    removeFromCart(cartId);
                }
                return;
            }
            
            try {
                const response = await fetch('api/cart.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        action: 'update',
                        cart_id: cartId,
                        quantity: newQuantity
                    })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    // Reload page to update totals
                    location.reload();
                } else {
                    showNotification(data.message || 'Failed to update quantity', 'error');
                }
            } catch (error) {
                console.error('Error updating quantity:', error);
                showNotification('Failed to update quantity', 'error');
            }
        }
        
        // Clear cart function
        async function clearCart() {
            if (!confirm('Are you sure you want to clear your cart?')) {
                return;
            }
            
            try {
                const response = await fetch('api/cart.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        action: 'clear'
                    })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    location.reload();
                } else {
                    showNotification(data.message || 'Failed to clear cart', 'error');
                }
            } catch (error) {
                console.error('Error clearing cart:', error);
                showNotification('Failed to clear cart', 'error');
            }
        }
        
        // Update cart count on page load
        updateCartCount();
    </script>
</body>
</html>
