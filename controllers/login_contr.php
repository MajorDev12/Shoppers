<?php
session_start();
require_once '../db/db.php';
require_once '../modals/user_modal.php';
require_once '../modals/cart_modal.php';


// If already logged in, redirect
if (isset($_SESSION['user_id'])) {
    $redirect = $_GET['redirect'] ?? 'index.php';
    header("Location: {$redirect}");
    exit;
}

// Validate POST data
$emailOrPhone = trim($_POST['emailorPhone'] ?? '');
$type         = trim($_POST['loginType'] ?? '');
$password     = $_POST['password'] ?? '';
$error = '';

if (!$emailOrPhone || !$password) {
    $error = "Please fill in all required fields.";
}

// Validate based on type
if ($type === "email") {
    if (!filter_var($emailOrPhone, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    }
} elseif ($type === "phone") {
    if (!preg_match('/^\d{10,15}$/', $emailOrPhone)) {
        $error = "Invalid phone number.";
    }
} else {
    $error = "Invalid login type.";
}

// Validate password length
if (strlen($password) < 6) {
    $error = "Password must be at least 6 characters.";
}

if ($error) {
    $redirect = $_GET['redirect'] ?? '../login.php?error=' . urlencode($error);
    header("Location: {$redirect}");
    exit;
}

// Check if user exists (email or phone)
if (!userExists($emailOrPhone, $type)) {
    $redirect = $_GET['redirect'] ?? '../login.php?error=' . urlencode("Email or phone number does not exist.");
    header("Location: {$redirect}");
    exit;
}


$column = $type === "phone" ? "phone" : "email";
$user = getUserByLogin($column, $emailOrPhone);


if (!$user || !password_verify($password, $user['password'])) {
    $redirect = $_GET['redirect'] ?? '../login.php?error=' . urlencode("Invalid credentials. Please try again.");
    header("Location: {$redirect}");
    exit;
}


// Log the user in
$_SESSION['user_id']   = $user['id'];
$_SESSION['user_name'] = $user['first_name'];

// If session cart exists, move to DB
if (!empty($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $productId => $item) {
        addToCart($user['id'], $productId, $item['quantity']);
    }
    unset($_SESSION['cart']);
}

// Redirect
$redirect = $_GET['redirect'] ?? '../index.php?s=success';
header("Location: {$redirect}");
exit;