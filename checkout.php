<?php
session_start();
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

// Require login for checkout
if (!isLoggedIn()) {
    header('Location: auth/login.php?redirect=../checkout.php');
    exit;
}

$user = getUserById($_SESSION['user_id']);
$pdo  = getConnection();

// Load profile address if available
$profileStreet  = '';
$profileCity    = '';
$profileState   = '';
$profileZip     = '';
$profileCountry = '';

if (!empty($user['address'])) {
    $addr = json_decode($user['address'], true);
    if (is_array($addr)) {
        $profileStreet  = $addr['street'] ?? '';
        $profileCity    = $addr['city'] ?? '';
        $profileState   = $addr['state'] ?? '';
        $profileZip     = $addr['zip'] ?? '';
        $profileCountry = $addr['country'] ?? '';
    }
}

// Form address values (default to profile address if present)
$billingStreet  = $profileStreet;
$billingCity    = $profileCity;
$billingState   = $profileState;
$billingZip     = $profileZip;
$billingCountry = $profileCountry ?: 'India';
$addressSource  = 'profile';

// Determine cart owner and totals (subtotal already uses sale_price when available)
$sessionId = session_id();
$items     = getCartItems($user['id'], $sessionId);
$subtotal  = getCartTotal($user['id'], $sessionId);

// Compute regular (non-sale) subtotal to show how much is saved by sale prices
$regularSubtotal = 0;
foreach ($items as $item) {
    $regularSubtotal += (float)$item['price'] * (int)$item['quantity'];
}
$saleDiscount = max($regularSubtotal - $subtotal, 0);

$taxRate   = (float)getSetting('tax_rate', 18); // default 18%
$taxAmount = ($subtotal * $taxRate) / 100;
$shippingCost = (float)getSetting('shipping_cost', 0); // default shipping cost

// Recalculate final totals (no coupon discount, includes shipping)
$grandTotal = max($subtotal + $taxAmount + $shippingCost, 0);

$success = '';
$error   = '';

// Handle checkout form submission (no real gateway yet, just create order)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    if (empty($items)) {
        $error = 'Your cart is empty. Please add some products first.';
    } else {
        // Billing data
        $billingName  = trim($_POST['billing_name'] ?? $user['name']);
        $billingEmail = trim($_POST['billing_email'] ?? $user['email']);
        $addressSource = $_POST['address_source'] ?? 'profile';

        if ($addressSource === 'profile' && $profileStreet !== '') {
            // Use saved profile address
            $billingStreet  = $profileStreet;
            $billingCity    = $profileCity;
            $billingState   = $profileState;
            $billingZip     = $profileZip;
            $billingCountry = $profileCountry ?: 'India';
        } else {
            // Use address from form (new address)
            $addressSource  = 'new';
            $billingStreet  = trim($_POST['billing_street'] ?? '');
            $billingCity    = trim($_POST['billing_city'] ?? '');
            $billingState   = trim($_POST['billing_state'] ?? '');
            $billingZip     = trim($_POST['billing_zip'] ?? '');
            $billingCountry = trim($_POST['billing_country'] ?? 'India');
        }
        $paymentMethod = trim($_POST['payment_method'] ?? 'manual');

        if ($billingName === '' || $billingEmail === '' || !validateEmail($billingEmail)) {
            $error = 'Please provide a valid billing name and email.';
        } elseif ($billingStreet === '' || $billingCity === '' || $billingZip === '' || $billingCountry === '') {
            $error = 'Please fill in your full address (street, city, pincode, country).';
        } else {
            $billingAddress = [
                'name'    => $billingName,
                'email'   => $billingEmail,
                'street'  => $billingStreet,
                'city'    => $billingCity,
                'state'   => $billingState,
                'zip'     => $billingZip,
                'country' => $billingCountry,
            ];

            // Optionally save back to profile when using a new address
            $saveToProfile = isset($_POST['save_to_profile']) && $_POST['save_to_profile'] === '1';
            if ($addressSource === 'new' && $saveToProfile) {
                $stmtProfile = $pdo->prepare("UPDATE users SET address = ? WHERE id = ?");
                $stmtProfile->execute([json_encode($billingAddress), $user['id']]);
            }

            // Create order (base subtotal used as total_amount)
            $orderId = createOrder($user['id'], $items, $subtotal, $paymentMethod);
            if ($orderId) {
                // Mark payment as completed, update amounts and billing address
                $stmt = $pdo->prepare("UPDATE orders SET shipping_amount = ?, tax_amount = ?, final_amount = ?, billing_address = ?, payment_status = 'completed', status = 'completed' WHERE id = ?");
                $stmt->execute([$shippingCost, $taxAmount, $grandTotal, json_encode($billingAddress), $orderId]);

                // (Optional) clear cart for this user
                $clear = $pdo->prepare("DELETE FROM shopping_cart WHERE user_id = ?");
                $clear->execute([$user['id']]);

                $success = 'Order placed successfully! Your order ID is #' . $orderId . '. (Payment simulation only)';
                $items = [];
                $subtotal = $taxAmount = $shippingCost = 0;
                $grandTotal = 0;
            } else {
                $error = 'Could not create order. Please try again.';
            }
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Kamboj Digital</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/style.css?v=2.1" rel="stylesheet">
    <link href="assets/css/ecommerce-enhancements.css" rel="stylesheet">
</head>
<body>
<?php $activePage = 'cart'; ?>
<?php include __DIR__ . '/partials/navbar.php'; ?>

<section class="py-5">
    <div class="container">
        <div class="row mb-4">
            <div class="col-lg-8 mx-auto text-center">
                <h1 class="display-5 fw-bold text-gradient">Checkout</h1>
                <p class="lead text-muted">Review your order and enter your billing details to complete the purchase.</p>
            </div>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <form method="post" class="row g-4">
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <h3 class="h5 fw-bold mb-3">Billing & Delivery Details</h3>
                            <div class="mb-3">
                                <label class="form-label">Full Name</label>
                                <input type="text" name="billing_name" class="form-control" value="<?php echo htmlspecialchars($user['name']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email Address</label>
                                <input type="email" name="billing_email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                            </div>

                            <?php $hasProfileAddress = ($profileStreet !== '' || $profileCity !== '' || $profileZip !== ''); ?>

                            <?php if ($hasProfileAddress): ?>
                                <div class="mb-3">
                                    <label class="form-label">Delivery Address</label>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="address_source" id="addrProfile" value="profile" <?php echo ($addressSource === 'profile') ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="addrProfile">
                                            Use my saved profile address
                                        </label>
                                    </div>
                                    <div class="ms-4 small text-muted mb-2">
                                        <?php echo htmlspecialchars(trim($profileStreet)); ?><br>
                                        <?php echo htmlspecialchars(trim($profileCity . ($profileState ? ', ' . $profileState : ''))); ?><br>
                                        <?php echo htmlspecialchars(trim(($profileZip ? $profileZip . ' ' : '') . $profileCountry)); ?>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="address_source" id="addrNew" value="new" <?php echo ($addressSource === 'new') ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="addrNew">
                                            Use a different address for this order
                                        </label>
                                    </div>
                                </div>
                            <?php else: ?>
                                <input type="hidden" name="address_source" value="new">
                            <?php endif; ?>

                            <div class="border rounded p-3 mb-3 bg-light-subtle">
                                <div class="mb-3">
                                    <label class="form-label">Street Address</label>
                                    <input type="text" name="billing_street" class="form-control" placeholder="House / Flat / Street" value="<?php echo htmlspecialchars($billingStreet); ?>">
                                </div>
                                <div class="row g-2 mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label">City</label>
                                        <input type="text" name="billing_city" class="form-control" value="<?php echo htmlspecialchars($billingCity); ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">State</label>
                                        <input type="text" name="billing_state" class="form-control" value="<?php echo htmlspecialchars($billingState); ?>">
                                    </div>
                                </div>
                                <div class="row g-2 mb-2">
                                    <div class="col-md-6">
                                        <label class="form-label">Pincode</label>
                                        <input type="text" name="billing_zip" class="form-control" value="<?php echo htmlspecialchars($billingZip); ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Country</label>
                                        <input type="text" name="billing_country" class="form-control" value="<?php echo htmlspecialchars($billingCountry); ?>">
                                    </div>
                                </div>
                                <div class="form-check small mt-1">
                                    <input class="form-check-input" type="checkbox" name="save_to_profile" id="saveToProfile" value="1">
                                    <label class="form-check-label" for="saveToProfile">
                                        Save this address to my profile
                                    </label>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Payment Method</label>
                                <select name="payment_method" class="form-select" required>
                                    <option value="manual">Manual (Demo)</option>
                                    <option value="razorpay" disabled>Razorpay (coming soon)</option>
                                    <option value="stripe" disabled>Stripe (coming soon)</option>
                                    <option value="paypal" disabled>PayPal (coming soon)</option>
                                </select>
                            </div>


                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card border-0 shadow-sm checkout-summary">
                    <div class="card-body">
                        <h3 class="h5 fw-bold mb-3">Order Summary</h3>
                        <?php if ($items): ?>
                            <ul class="list-group mb-3">
                                <?php foreach ($items as $item): ?>
                                    <?php $price = $item['sale_price'] ?: $item['price']; ?>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <div>
                                            <div class="fw-semibold"><?php echo htmlspecialchars($item['title']); ?></div>
                                            <small class="text-muted">Qty: <?php echo (int)$item['quantity']; ?></small>
                                        </div>
                                        <span><?php echo formatPrice($price * $item['quantity']); ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>

                            <ul class="list-unstyled mb-0">
                                <li class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Full Price</span>
                                    <strong><?php echo formatPrice($regularSubtotal); ?></strong>
                                </li>
                                <?php if ($saleDiscount > 0): ?>
                                    <li class="d-flex justify-content-between mb-2 text-success">
                                        <span class="text-muted">Sale Discount</span>
                                        <strong>-<?php echo formatPrice($saleDiscount); ?></strong>
                                    </li>
                                <?php endif; ?>
                                <li class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Subtotal</span>
                                    <strong><?php echo formatPrice($subtotal); ?></strong>
                                </li>
                                <li class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Tax (<?php echo $taxRate; ?>%)</span>
                                    <strong><?php echo formatPrice($taxAmount); ?></strong>
                                </li>
                                <li class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Shipping Cost</span>
                                    <strong><?php echo formatPrice($shippingCost); ?></strong>
                                </li>
                                <li class="d-flex justify-content-between border-top pt-2">
                                    <span class="fw-bold">Total</span>
                                    <strong><?php echo formatPrice($grandTotal); ?></strong>
                                </li>
                            </ul>
                        <?php else: ?>
                            <p class="text-muted mb-0">Your cart is empty.</p>
                        <?php endif; ?>
                        <div class="d-grid mt-4">
                            <button type="submit" name="place_order" class="btn btn-primary btn-lg" <?php echo empty($items) ? 'disabled' : ''; ?>>
                                <i class="bi bi-lock-fill me-2"></i>Place Order (Demo)
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>

<?php include __DIR__ . '/partials/footer.php'; ?>
<?php include __DIR__ . '/partials/mobile-nav.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
    <!-- Mobile Bottom Navigation -->
</body>
</html>
