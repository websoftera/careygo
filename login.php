<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/lib/auth.php';


// Already logged in — redirect appropriately
$user = auth_user();
if ($user) {
    if ($user['role'] === 'admin') {
        header('Location: admin/dashboard.php'); exit;
    }
    if ($user['status'] === 'approved') {
        header('Location: customer/dashboard.php'); exit;
    }
    header('Location: customer/pending.php'); exit;
}
$isAuthModal = isset($_GET['modal']) && $_GET['modal'] === '1';
$pageTitle = 'Login — Careygo Logistics';
if (!$isAuthModal) {
    $bodyClass = 'login-page';
    $pageAdditionalStyles = ['css/auth.css?v=' . (@filemtime(__DIR__ . '/css/auth.css') ?: time())];
    require __DIR__ . '/includes/header.php';
} else {
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/webp" href="assets/images/favicon-careygo.webp">
    <title>Login — Careygo Logistics</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/auth.css?v=<?= @filemtime(__DIR__ . '/css/auth.css') ?: time() ?>">
</head>
<body class="auth-body<?= $isAuthModal ? ' auth-modal-page' : '' ?>">
<?php } ?>

    <div class="auth-wrapper<?= $isAuthModal ? '' : ' auth-standalone' ?>">
        <!-- Left Panel -->
        <div class="auth-panel-left d-none d-lg-flex">
            <div class="auth-panel-overlay"></div>
            <div class="auth-panel-content">
                <a href="index.php">
                    <img src="assets/images/Main-Careygo-logo-white.png" alt="Careygo Logo" class="auth-logo">
                </a>
                <h2 class="auth-panel-title">Welcome Back!</h2>
                <p class="auth-panel-subtitle">Log in to manage your shipments, track deliveries, and stay connected with your logistics partner.</p>
                <div class="auth-panel-features">
                    <div class="auth-feature-item"><i class="bi bi-check-circle-fill"></i> Real-time shipment tracking</div>
                    <div class="auth-feature-item"><i class="bi bi-check-circle-fill"></i> Dedicated pickup & delivery</div>
                    <div class="auth-feature-item"><i class="bi bi-check-circle-fill"></i> 24/7 customer support</div>
                </div>
            </div>
        </div>

        <!-- Right Panel: Form -->
        <div class="auth-panel-right">
            <div class="auth-form-wrap">
                <div class="auth-mobile-home d-lg-none"><a href="index.php" target="_top" class="home-page-action"><i class="bi bi-house-door"></i> Back to Home</a></div>
                <!-- Mobile Logo -->
                <div class="text-center d-lg-none mb-4">
                    <a href="index.php">
                        <img src="assets/images/Main-Careygo-logo-blue.png" alt="Careygo" class="auth-logo-mobile">
                    </a>
                </div>

                <div class="page-title-row auth-login-title-row"><h3 class="auth-form-title">Sign In</h3><a href="index.php" target="_top" class="home-page-action d-none d-lg-inline-flex"><i class="bi bi-house-door"></i> Back to Home</a></div>
                <p class="auth-form-subtitle">Enter your credentials to access your account.</p>


                <div id="alert-box" class="alert d-none" role="alert"></div>

                <form id="loginForm" novalidate>
                    <div class="mb-4">
                        <label for="email" class="form-label auth-label">Email Address</label>
                        <div class="input-group auth-input-group">
                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                            <input type="email" class="form-control auth-input" id="email" name="email"
                                placeholder="you@company.com" required autocomplete="email">
                        </div>
                        <div class="invalid-feedback" id="email-error"></div>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label auth-label">Password</label>
                        <div class="input-group auth-input-group">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input type="password" class="form-control auth-input" id="password" name="password"
                                placeholder="••••••••" required autocomplete="current-password">
                            <button class="btn auth-eye-btn" type="button" id="togglePassword" tabindex="-1">
                                <i class="bi bi-eye" id="eyeIcon"></i>
                            </button>
                        </div>
                        <div class="invalid-feedback" id="password-error"></div>
                    </div>

                    <div class="auth-form-row">
                        <span></span>
                        <a href="forgot-password.php<?= $isAuthModal ? '?modal=1' : '' ?>" class="auth-small-link">Forgot password?</a>
                    </div>

                    <button type="submit" class="btn btn-primary-custom w-100 auth-submit-btn" id="submitBtn">
                        <span id="submitText">Sign In</span>
                        <span id="submitSpinner" class="spinner-border spinner-border-sm d-none ms-2"></span>
                    </button>
                </form>

                <div class="auth-divider"><span>New to Careygo?</span></div>

                <a href="register.php<?= $isAuthModal ? '?modal=1' : '' ?>" class="btn auth-alt-btn w-100">Create an Account</a>

            </div>
        </div>
    </div>

    <script src="js/login.js"></script>
    <?php if ($isAuthModal): ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            function sendHeight() {
                window.parent.postMessage({
                    careygoAuthHeight: document.querySelector('.auth-form-wrap').getBoundingClientRect().height + 14
                }, window.location.origin);
            }
            window.addEventListener('load', sendHeight);
            window.addEventListener('resize', sendHeight);
            new MutationObserver(sendHeight).observe(document.body, {
                attributes: true,
                childList: true,
                subtree: true
            });
            setTimeout(sendHeight, 150);
        })();
    </script>
</body>
</html>
    <?php else: ?>
    <?php require __DIR__ . '/includes/footer.php'; ?>
    <?php endif; ?>
