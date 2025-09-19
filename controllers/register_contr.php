<?php
session_start();
require_once '../db/db.php';
require_once '../modals/user_modal.php';
require_once '../modals/cart_modal.php';


// If already logged in, redirect
if (isset($_SESSION['user_id'])) {
    $redirect = $_GET['redirect'] ?? '../index.php';
    header("Location: {$redirect}");
    exit;
}

// Validate POST data
$first_name = trim($_POST['first_name'] ?? '');
$last_name  = trim($_POST['last_name'] ?? '');
$email      = trim($_POST['email'] ?? '');
$phone      = trim($_POST['phone'] ?? '');
$address    = trim($_POST['address'] ?? '');
$password   = $_POST['password'] ?? '';

if (!$first_name || !$last_name || !$email || !$phone || !$address || !$password) {
    die("Please fill in all required fields.");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Invalid email format.");
}

if (!preg_match('/^\d{10,15}$/', $phone)) {
    die("Invalid phone number.");
}

if (strlen($password) < 6) {
    die("Password must be at least 6 characters.");
}

// Check if email already exists
if (emailExists($email)) {
    die("Email already registered.");
}

// Hash password
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Insert user
$success = insertUser($first_name, $last_name, $email, $phone, $address, $hashedPassword);

if ($success) {
    // Get new user ID
    $userId = $pdo->lastInsertId();

    // Log the user in
    $_SESSION['user_id'] = $userId;
    $_SESSION['user_name'] = $first_name;

    // If session cart exists, move to DB
    if (!empty($_SESSION['cart']) && is_array($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $productId => $item) {
            addToCart($userId, $productId, $item['quantity']);
        }
        unset($_SESSION['cart']);
    }

    // Redirect
    $redirect = $_GET['redirect'] ?? '../index.php';
    header("Location: {$redirect}");
    exit;
} else {
    die("Error registering user. Please try again.");
}

