<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'components/ui_helpers.php';
require_once 'components/ui_components.php';

$returnPath = auth_get_return_path('/sportzone/upcoming_matches.php');
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (auth_login_with_password($pdo, $email, $password)) {
        if (auth_is_admin()) {
            header('Location: /sportzone/admin/admin_dashboard.php');
            exit;
        }

        header('Location: ' . $returnPath);
        exit;
    }

    $error = 'Invalid email or password.';
}

include 'includes/header.php';
?>

<style>
    .auth-wrap { max-width: 560px; margin: 36px auto; }
    .auth-card { padding: 30px; }
    .auth-card h2 { margin-bottom: 6px; }
    .auth-card p { color: var(--text-dim); margin-bottom: 18px; font-size: 0.92rem; }
    .form-group { margin-bottom: 14px; }
    label { display: block; color: var(--text-dim); margin-bottom: 6px; font-size: 0.9rem; }
    input { width: 100%; padding: 12px; background: #0f172a; border: 1px solid rgba(255,255,255,0.1); border-radius: 8px; color: white; font-size: 1rem; }
    .error-box { max-width: 950px; margin: 0 auto 14px; padding: 10px 12px; border-radius: 8px; border: 1px solid rgba(239,68,68,0.45); background: rgba(239,68,68,0.12); color: #fca5a5; }
    .meta-link { margin-top: 14px; color: var(--text-dim); font-size: 0.9rem; }
    .meta-link a { color: var(--neon-cyan); text-decoration: none; }
</style>

<?php sz_render_page_intro('Login', 'Login is required for team registration and admin actions.'); ?>

<?php if ($error !== ''): ?>
    <div class="error-box"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<div class="auth-wrap">
    <div class="sz-card auth-card">
        <h2>Sign In</h2>
        <p>Use your email and password. Admin account redirects to dashboard automatically.</p>
        <form method="POST">
            <input type="hidden" name="return" value="<?php echo htmlspecialchars($returnPath); ?>">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" class="sz-btn sz-btn-primary sz-btn-block">Login</button>
        </form>
        <p class="meta-link">No account yet? <a href="/sportzone/user_register.php">Register here</a></p>
        <p class="meta-link">Demo admin: admin@gmail.com / 1234</p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
