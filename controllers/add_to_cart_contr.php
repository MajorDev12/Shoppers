<?php
session_start();
require_once '../db/db.php'; // your PDO connection
require_once '../utilities/helpers.php'; 
require_once '../modals/products_modal.php';
require_once '../modals/category_modal.php';
require_once '../modals/subCategory_modal.php';
require_once '../modals/cart_modal.php';

// Basic validation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productId = $_POST['product_id'] ?? null;
    $product = getProductById($productId);
    $category = getCategoryById($product['category_id']);
    $subCategory = getSubcategoryById($product['subcategory_id']);
    $quantity = (int) $_POST['quantity'] ?? 1;

    if (!$productId || $quantity < 1) {
        // handle invalid request
        header("Location: ../viewProduct.php?error=Invalid+input");
        exit;
    }

    if (isUserLoggedIn()) {
        // ✅ Store in DB
        $userId = $_SESSION['user_id'];

        // Check if product is already in cart
        $stmt = $pdo->prepare("SELECT * FROM cart_items WHERE user_id = :user_id AND product_id = :product_id");
        $stmt->execute([':user_id' => $userId, ':product_id' => $productId]);
        $existing = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($existing) {
            // Update quantity
            $newQty = $existing['quantity'] + $quantity;
            updateCartQuantity($userId, $productId, $newQty); 
        } else {
            // Insert new cart item
            addToCart($userId, $productId, $quantity);
        }

    } else {
        // ✅ Store in session
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        // If the cart already contains this product
        if (isset($_SESSION['cart'][$productId]) && is_array($_SESSION['cart'][$productId])) {
            $_SESSION['cart'][$productId]['quantity'] += $quantity;
        } else {
            // Overwrite anything that's not an array (even if scalar)
            $_SESSION['cart'][$productId] = [
                'quantity' => $quantity
            ];
        }

    }

    // Redirect back with success
    header("Location: ../viewProduct.php?category={$category['slug']}&sub-category={$subCategory['slug']}&product={$product['slug']}");

    exit;
} else {
    header("Location: index.php");
    exit;
}
