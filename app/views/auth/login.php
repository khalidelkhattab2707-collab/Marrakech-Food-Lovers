<?php
// Set page title for header.php to use
$pageTitle = 'Login - Marrakech Food Lovers';

// Include header (opens HTML, navbar, main container)
require_once __DIR__ . '/../layout/header.php';
?>

<div class="auth-wrapper">
    <div class="auth-card">
        <h2>Sign In to Your Account</h2>
        <p class="auth-subtitle">Welcome back to our food community</p>
        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <h4>⚠️ Login Failed</h4>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success">
                ✅ <?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>

        <form id="loginForm" action="" method="POST" class="auth-form" novalidate>

            <!-- EMAIL FIELD -->
            <div class="form-group">
                <label for="email">Email Address</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-input"
                    placeholder="your@email.com"
                    value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                    maxlength="100"
                    required
                    autocomplete="email"
                >

            </div>

            <!-- PASSWORD FIELD -->
            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-input"
                    placeholder="Enter your password"
                    maxlength="255"
                    required
                    autocomplete="current-password"
                >

            </div>

            <!-- SUBMIT BUTTON -->
            <button type="submit" class="btn btn-primary btn-block">
                Sign In
            </button>

        </form>

        <!-- LOGIN FOOTER - Link to registration -->
        <div class="auth-footer">
            <p>Don't have an account? <a href="<?= BASE_URL ?>/users/register" class="link">Register here</a></p>
            <p><a href="#" class="link link-small">Forgot password?</a></p>
            <!-- Note: "Forgot password" is a bonus feature, not required for MVP -->
        </div>
    </div>
</div>

<?php
// Include footer (closes main, adds footer, closes HTML)
require_once __DIR__ . '/../layout/footer.php';
?>