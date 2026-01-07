<?php
session_start();
require_once __DIR__ . '/includes/functions.php';

// Force login first, with redirect back to profile
if (!isLoggedIn()) {
    header('Location: auth/login.php?redirect=../profile.php');
    exit;
}

$pdo  = getConnection();
$user = getUserById($_SESSION['user_id']);

if (!$user) {
    // If user record is missing or inactive, log out and force re-login
    session_destroy();
    header('Location: auth/login.php');
    exit;
}

$errors  = [];
$success = '';

$addressStreet  = '';
$addressCity    = '';
$addressState   = '';
$addressZip     = '';
$addressCountry = '';

if (isset($user['address']) && $user['address'] !== '') {
    $addressData = json_decode($user['address'], true);
    if (is_array($addressData)) {
        $addressStreet  = $addressData['street'] ?? '';
        $addressCity    = $addressData['city'] ?? '';
        $addressState   = $addressData['state'] ?? '';
        $addressZip     = $addressData['zip'] ?? '';
        $addressCountry = $addressData['country'] ?? '';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'update_profile') {
        $name         = trim($_POST['name'] ?? '');
        $email        = trim($_POST['email'] ?? $user['email']);
        $streetInput  = trim($_POST['address_street'] ?? '');
        $cityInput    = trim($_POST['address_city'] ?? '');
        $stateInput   = trim($_POST['address_state'] ?? '');
        $zipInput     = trim($_POST['address_zip'] ?? '');
        $countryInput = trim($_POST['address_country'] ?? '');

        // Keep current form values so they persist on validation error
        $addressStreet  = $streetInput;
        $addressCity    = $cityInput;
        $addressState   = $stateInput;
        $addressZip     = $zipInput;
        $addressCountry = $countryInput;

        if ($name === '') {
            $errors[] = 'Name is required.';
        }

        if (!validateEmail($email)) {
            $errors[] = 'Please enter a valid email address.';
        }

        if (!$errors) {
            $addressData = [
                'street'  => $streetInput,
                'city'    => $cityInput,
                'state'   => $stateInput,
                'zip'     => $zipInput,
                'country' => $countryInput,
            ];
            $addressJson = json_encode($addressData);

            $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? AND id != ?');
            $stmt->execute([$email, $user['id']]);
            if ($stmt->fetch()) {
                $errors[] = 'This email is already in use by another account.';
            } else {
                $stmt = $pdo->prepare('UPDATE users SET name = ?, email = ?, address = ? WHERE id = ?');
                $stmt->execute([$name, $email, $addressJson, $user['id']]);

                $user = getUserById($user['id']);
                $_SESSION['user_name']  = $user['name'];
                $_SESSION['user_email'] = $user['email'];

                $success = 'Profile updated successfully.';
            }
        }
    } elseif ($action === 'change_password') {
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword     = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if ($currentPassword === '' || $newPassword === '' || $confirmPassword === '') {
            $errors[] = 'Please fill in all password fields.';
        } elseif (!verifyPassword($currentPassword, $user['password'])) {
            $errors[] = 'Current password is incorrect.';
        } elseif (strlen($newPassword) < 6) {
            $errors[] = 'New password must be at least 6 characters.';
        } elseif ($newPassword !== $confirmPassword) {
            $errors[] = 'New password and confirmation do not match.';
        }

        if (!$errors) {
            $hashed = password_hash($newPassword, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('UPDATE users SET password = ? WHERE id = ?');
            $stmt->execute([$hashed, $user['id']]);
            $success = 'Password changed successfully.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Kamboj Digital</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="assets/css/ecommerce-enhancements.css" rel="stylesheet">
</head>
<body>
<?php $activePage = 'profile'; ?>
<?php include __DIR__ . '/partials/navbar.php'; ?>

<section class="py-5">
    <div class="container">
        <div class="row mb-4">
            <div class="col-lg-10 mx-auto">
                <div class="card border-0 shadow-sm overflow-hidden">
                    <div class="row g-0 align-items-center">
                        <div class="col-md-3 text-center py-4" style="background: var(--kd-gradient-primary, linear-gradient(135deg, #f6d365 0%, #fda085 100%));">
                            <?php
                            $initials = '';
                            if (!empty($user['name'])) {
                                $parts = preg_split('/\s+/', trim($user['name']));
                                $first = strtoupper(substr($parts[0] ?? '', 0, 1));
                                $last  = strtoupper(substr(end($parts) ?: '', 0, 1));
                                $initials = $first . ($last !== $first ? $last : '');
                            }
                            ?>
                            <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-white shadow" style="width:80px;height:80px;">
                                <span class="fw-bold fs-3 text-primary"><?php echo htmlspecialchars($initials ?: 'KD'); ?></span>
                            </div>
                        </div>
                        <div class="col-md-9">
                            <div class="p-4 p-md-4">
                                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                                    <div class="mb-3 mb-md-0">
                                        <h1 class="h3 fw-bold mb-1">Hi, <?php echo htmlspecialchars($user['name']); ?></h1>
                                        <p class="mb-1 text-muted small">
                                            <i class="bi bi-envelope me-1"></i><?php echo htmlspecialchars($user['email']); ?>
                                        </p>
                                        <span class="badge rounded-pill bg-primary-subtle text-primary small">
                                            <i class="bi bi-person-badge me-1"></i><?php echo $user['is_admin'] ? 'Admin' : 'Customer'; ?> account
                                        </span>
                                    </div>
                                    <div class="d-flex gap-3 text-end small text-muted">
                                        <a href="orders.php" class="text-decoration-none text-dark">
                                            <div class="fw-semibold">Orders</div>
                                            <div class="small text-muted">View Order History</div>
                                        </a>
                                        <div>
                                            <div class="fw-semibold">Security</div>
                                            <div class="small">Keep your password safe</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php if ($errors): ?>
            <div class="row mb-3">
                <div class="col-lg-10 mx-auto">
                    <div class="alert alert-danger mb-0">
                        <ul class="mb-0">
                            <?php foreach ($errors as $e): ?>
                                <li><?php echo htmlspecialchars($e); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="row mb-3">
                <div class="col-lg-10 mx-auto">
                    <div class="alert alert-success mb-0">
                        <?php echo htmlspecialchars($success); ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Mobile-friendly logout button -->
        <div class="row mb-3">
            <div class="col-lg-10 mx-auto">
                <a href="auth/logout.php" class="btn btn-outline-danger w-100">
                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                </a>
            </div>
        </div>

        <div class="row g-4 justify-content-center">
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-transparent border-0 pb-0">
                        <h3 class="h5 fw-bold mb-1"><i class="bi bi-person-lines-fill me-2"></i>Profile Details</h3>
                        <p class="small text-muted mb-0">Update your basic account information.</p>
                    </div>
                    <div class="card-body">
                        <form method="post" class="pt-2">
                            <input type="hidden" name="action" value="update_profile">
                            <div class="mb-3">
                                <label class="form-label small text-uppercase text-muted">Name</label>
                                <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($user['name']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small text-uppercase text-muted">Email</label>
                                <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small text-uppercase text-muted">Street</label>
                                <input type="text" name="address_street" class="form-control" placeholder="House / Flat / Street" value="<?php echo htmlspecialchars($addressStreet); ?>">
                            </div>
                            <div class="row g-2 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label small text-uppercase text-muted">City</label>
                                    <input type="text" name="address_city" class="form-control" value="<?php echo htmlspecialchars($addressCity); ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small text-uppercase text-muted">State</label>
                                    <input type="text" name="address_state" class="form-control" value="<?php echo htmlspecialchars($addressState); ?>">
                                </div>
                            </div>
                            <div class="row g-2 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label small text-uppercase text-muted">Pincode</label>
                                    <input type="text" name="address_zip" class="form-control" value="<?php echo htmlspecialchars($addressZip); ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small text-uppercase text-muted">Country</label>
                                    <input type="text" name="address_country" class="form-control" value="<?php echo htmlspecialchars($addressCountry ?: 'India'); ?>">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small text-uppercase text-muted">Role</label>
                                <input type="text" class="form-control" value="<?php echo $user['is_admin'] ? 'Admin' : 'Customer'; ?>" disabled>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-save me-1"></i>Save Changes
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-transparent border-0 pb-0">
                        <h3 class="h5 fw-bold mb-1"><i class="bi bi-box-seam me-2"></i>My Orders</h3>
                        <p class="small text-muted mb-0">Track and manage your orders.</p>
                    </div>
                    <div class="card-body d-flex flex-column justify-content-center align-items-center">
                        <div class="mb-3 text-primary-subtle">
                            <i class="bi bi-bag-check display-4"></i>
                        </div>
                        <p class="text-center text-muted small mb-3">View all your past orders and their status updates.</p>
                        <a href="orders.php" class="btn btn-outline-primary w-100 mt-auto">
                            <i class="bi bi-list-ul me-1"></i>View All Orders
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-transparent border-0 pb-0">
                        <h3 class="h5 fw-bold mb-1"><i class="bi bi-shield-lock me-2"></i>Change Password</h3>
                        <p class="small text-muted mb-0">Use a strong, unique password for better security.</p>
                    </div>
                    <div class="card-body">
                        <form method="post" class="pt-2">
                            <input type="hidden" name="action" value="change_password">
                            <div class="mb-3">
                                <label class="form-label small text-uppercase text-muted">Current Password</label>
                                <input type="password" name="current_password" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small text-uppercase text-muted">New Password</label>
                                <input type="password" name="new_password" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small text-uppercase text-muted">Confirm New Password</label>
                                <input type="password" name="confirm_password" class="form-control" required>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-outline-primary">
                                    <i class="bi bi-key me-1"></i>Update Password
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/partials/footer.php'; ?>
<?php include __DIR__ . '/partials/mobile-nav.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
