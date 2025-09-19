<?php
// If user is logged in
$cartCount = 0;

if (isset($_SESSION['user_id'])) {
    // ✅ Fetch cart items from the database
    require_once 'db/db.php';
    require_once 'modals/cart_modal.php';
    $userId = $_SESSION['user_id'];

    $cartItems = getCartItems($userId);
    $cartCount = 0;

    foreach ($cartItems as $item) {
        $cartCount += $item['quantity'];
    }

} elseif (isset($_SESSION['cart'])) {
    // ✅ Guest user - cart in session
    foreach ($_SESSION['cart'] as $item) {
        if (isset($item['quantity'])) {
            $cartCount += (int)$item['quantity'];
        }
    }

}
?>

<div id="topbar">
    <div class="wrapper">
        <div class="left">
            <div class="logo"></div>
            <a href="index.php" class="home-link">
                <h1 class="name"><span>Sh-</span>oppers</h1>
            </a>
        </div>
        <div class="right">
            <div class="cart-cont">
                <div class="cart-icon">
                    <i class='bx bx-cart icon'></i>
                    <span class="badge" <?= $cartCount == 0 ? 'style="display:none;"' : '' ?>><?= $cartCount ?></span>
                </div>
                <p class="name">Cart</p>
            </div>

            <div class="user-cont" onclick="toggleUserDropdown()">
                <i class='bx bx-user user-icon'></i>
                <p class="name"><?= htmlspecialchars($_SESSION['user_name'] ?? 'Login') ?></p>

                <div class="userDropdown">
                    <a href="#">Profile</a>
                    <a href="#">My Orders</a>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="controllers/logout_contr.php">Logout</a>
                    <?php else: ?>
                        <a href="login.php">Login</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>