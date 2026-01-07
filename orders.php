<?php
session_start();
require_once __DIR__ . '/includes/functions.php';

// Require login
if (!isLoggedIn()) {
    header('Location: auth/login.php?redirect=../orders.php');
    exit;
}

$pdo  = getConnection();
$user = getUserById($_SESSION['user_id']);

// Fetch all orders for this user
$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user['id']]);
$orders = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - Kamboj Digital</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/style.css?v=<?php echo time(); ?>" rel="stylesheet">
    <link href="assets/css/ecommerce-enhancements.css?v=<?php echo time(); ?>" rel="stylesheet">
</head>
<body>
<?php $activePage = 'orders'; ?>
<?php include __DIR__ . '/partials/navbar.php'; ?>

<section class="py-5">
    <div class="container">
        <div class="row mb-4">
            <div class="col-lg-8 mx-auto text-center">
                <h1 class="display-5 fw-bold text-gradient">My Orders</h1>
                <p class="lead text-muted">View your previous purchases and download your digital products.</p>
            </div>
        </div>

        <?php if (empty($orders)): ?>
            <div class="text-center py-5">
                <i class="bi bi-bag-x display-3 text-muted"></i>
                <h3 class="mt-3">No orders yet</h3>
                <p class="text-muted">Browse our products and place your first order.</p>
                <a href="products.php" class="btn btn-primary">Browse Products</a>
            </div>
        <?php else: ?>
            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table mb-0 align-middle">
                            <thead>
                                <tr>
                                    <th>Order #</th>
                                    <th>Date</th>
                                    <th>Total</th>
                                    <th>Payment</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($orders as $order): ?>
                                    <?php
                                    // Map status to bootstrap classes for reliability
                                    $statusClasses = [
                                        'pending' => 'bg-warning text-dark',
                                        'processing' => 'bg-info text-dark',
                                        'completed' => 'bg-success text-white',
                                        'cancelled' => 'bg-danger text-white'
                                    ];
                                    $statusClass = isset($statusClasses[$order['status']]) ? $statusClasses[$order['status']] : 'bg-secondary text-white';
                                    ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($order['order_number']); ?></td>
                                        <td><?php echo htmlspecialchars(date('d M Y H:i', strtotime($order['created_at']))); ?></td>
                                        <td><?php echo formatPrice($order['final_amount']); ?></td>
                                        <td><?php echo htmlspecialchars(ucfirst($order['payment_status'])); ?></td>
                                        <td>
                                            <span class="badge <?php echo $statusClass; ?>">
                                                <?php echo ucfirst($order['status']); ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/partials/footer.php'; ?>
<?php include __DIR__ . '/partials/mobile-nav.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
