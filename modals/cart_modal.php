<?php


// ✅ CREATE / ADD TO CART
function addToCart($userId, $productId, $quantity = 1) {
    global $pdo;

    // Check if product is already in cart
    $stmt = $pdo->prepare("SELECT * FROM cart_items WHERE user_id = ? AND product_id = ?");
    $stmt->execute([$userId, $productId]);
    $existing = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($existing) {
        // Update quantity
        $newQty = $existing['quantity'] + $quantity;
        $update = $pdo->prepare("UPDATE cart_items SET quantity = ? WHERE id = ?");
        return $update->execute([$newQty, $existing['id']]);
    } else {
        // Insert new
        $insert = $pdo->prepare("INSERT INTO cart_items (user_id, product_id, quantity) VALUES (?, ?, ?)");
        return $insert->execute([$userId, $productId, $quantity]);
    }
}

// ✅ READ / GET CART ITEMS
function getCartItems($userId) {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT 
            c.product_id, 
            c.quantity, 
            p.name, 
            p.price, 
            pi.image_url AS main_image
        FROM cart_items c
        JOIN products p ON c.product_id = p.id
        LEFT JOIN product_images pi 
            ON pi.product_id = p.id AND pi.is_main = 1
        WHERE c.user_id = ?
    ");
    $stmt->execute([$userId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


// ✅ UPDATE CART ITEM (quantity)
function updateCartQuantity($userId, $productId, $newQty) {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE cart_items SET quantity = ? WHERE user_id = ? AND product_id = ?");
    return $stmt->execute([$newQty, $userId, $productId]);
}

// ✅ DELETE ITEM FROM CART
function removeFromCart($userId, $productId) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM cart_items WHERE user_id = ? AND product_id = ?");
    return $stmt->execute([$userId, $productId]);
}

// ✅ DELETE ALL CART ITEMS (clear cart)
function clearCart($userId) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM cart_items WHERE user_id = ?");
    return $stmt->execute([$userId]);
}
