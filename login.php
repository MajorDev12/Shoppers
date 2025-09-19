<?php
session_start();
require_once 'header.php';
require_once 'db/db.php'; // Your DB connection file

// If already logged in, redirect
if (isset($_SESSION['user_id'])) {
    $redirect = $_GET['redirect'] ?? 'index.php';
    header("Location: {$redirect}");
    exit;
}
?>

<div class="login-container">
    <h2>Login</h2>
    <?php if (!empty($error)): ?>
        <div class="error-message"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form 
        class="loginForm" 
        action="controllers/login_contr.php<?= isset($_GET['redirect']) ? '?redirect=' . urlencode($_GET['redirect']) : '' ?>" 
        method="post"
    >
        <label for="emailorPhone">Email or Phone Number:</label>
        <input type="text" name="emailorPhone" id="emailorPhone" required>

        <label for="password">Password:</label>
        <input type="password" name="password" id="password" required>

        <input type="hidden" name="loginType" id="loginType" value="">

        <p class="errorMessage loginFormError" style="color: #ff4d4f;">
            <?= htmlspecialchars($_GET['error'] ?? '') ?>
        </p>
        <button type="button" onclick="initLoginValidation(event)" class="button">Login</button>
    </form>
    <p>Don't have an account? <a href="register.php<?= isset($_GET['redirect']) ? '?redirect=' . urlencode($_GET['redirect']) : '' ?>">Register</a></p>
</div>

<?php include 'footer.php'; ?>