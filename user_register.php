<?php
require_once 'includes/db.php';
require_once 'includes/auth.php';
require_once 'components/ui_helpers.php';
require_once 'components/ui_components.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if ($fullName === '' || $email === '' || $phone === '' || $password === '' || $confirmPassword === '') {
        $error = 'Please fill all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($password !== $confirmPassword) {
        $error = 'Password and confirm password do not match.';
    } else {
        $result = auth_register_user($pdo, $fullName, $email, $phone, $password);
        if ($result['ok']) {
            $message = $result['message'];
        } else {
            $error = $result['message'];
        }
    }
}

include 'includes/header.php';
?>

<style>
    .register-card { max-width: 560px; margin: 38px auto; padding: 32px; }
    .register-card h2 { margin-bottom: 8px; }
    .register-card p { color: var(--text-dim); margin-bottom: 18px; }
    .form-group { margin-bottom: 14px; }
    label { display: block; color: var(--text-dim); margin-bottom: 6px; font-size: 0.9rem; }
    input { width: 100%; padding: 12px; background: #0f172a; border: 1px solid rgba(255,255,255,0.1); border-radius: 8px; color: white; font-size: 1rem; }
    .alert-box { margin-bottom: 12px; padding: 10px 12px; border-radius: 8px; }
    .alert-box.success { border: 1px solid rgba(16,185,129,0.45); background: rgba(16,185,129,0.12); color: #6ee7b7; }
    .alert-box.error { border: 1px solid rgba(239,68,68,0.45); background: rgba(239,68,68,0.12); color: #fca5a5; }
    .meta-link { margin-top: 14px; color: var(--text-dim); font-size: 0.9rem; }
    .meta-link a { color: var(--neon-cyan); text-decoration: none; }
</style>

<?php sz_render_page_intro('User Registration', 'Create your account with email and number for team registration.'); ?>

<div class="sz-card register-card">
    <h2>Create Account</h2>
    <p>Create your account and sign in with email + password.</p>

    <?php if ($message !== ''): ?>
        <div class="alert-box success"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>

    <?php if ($error !== ''): ?>
        <div class="alert-box error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="full_name" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>
        <div class="form-group">
            <label>Phone Number</label>
            <input type="text" name="phone" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" minlength="6" required>
        </div>
        <div class="form-group">
            <label>Confirm Password</label>
            <input type="password" name="confirm_password" minlength="6" required>
        </div>
        <button type="submit" class="sz-btn sz-btn-primary sz-btn-block">Create Account</button>
    </form>

    <p class="meta-link">Already registered? <a href="/sportzone/login.php">Go to Login</a></p>
</div>

<?php include 'includes/footer.php'; ?>
