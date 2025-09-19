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
    <h2>Register</h2>
    <form
        class="registerForm" 
        action="controllers/register_contr.php<?= isset($_GET['redirect']) ? '?redirect=' . urlencode($_GET['redirect']) : '' ?>" 
        method="post"
    >
        
        <div class="row">
            <div class="col">
                <label for="first_name">First Name:</label>
            <input type="text" name="first_name" id="first_name" required>
            </div>

            <div class="col">
                <label for="last_name">Last Name:</label>
                <input type="text" name="last_name" id="last_name" required>
            </div>
        </div>

        <div class="row">
            <div class="col">
                <label for="email">Email Address:</label>
                <input type="email" name="email" id="email" required>
            </div>

            <div class="col">
                <label for="phone">Phone Number:</label>
                <input type="text" name="phone" id="phone" required>
            </div>
        </div>

        <label for="password">Physical Address:</label>
        <input type="text" name="address" id="address" required>

        <label for="password">Password:</label>
        <input type="password" name="password" id="password" required>

        <p class="errorMessage registerFormError" style="color: #ff4d4f;"></p>
        <button type="button" onclick="initRegistrationValidation(event)" class="button">Register</button>
    </form>
    <p>Already have an account? <a href="login.php<?= isset($_GET['redirect']) ? '?redirect=' . urlencode($_GET['redirect']) : '' ?>">Login</a></p>
</div>

<?php include 'footer.php'; ?>