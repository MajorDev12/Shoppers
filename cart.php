<?php
session_start();
include 'header.php';
include 'topper.php';
include 'topBar.php';
include 'navBar.php';
include 'advertisement.php';
require_once 'db/db.php';
require_once 'modals/products_modal.php';

$cartItems = [];
$totalAmount = 0;

if (isset($_SESSION['user_id'])) {
    // Logged-in user – get cart from DB
    $userId = $_SESSION['user_id'];
    $cartItems = getCartItems($userId);
} 
elseif (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    // Guest – get cart from session
    foreach ($_SESSION['cart'] as $productId => $item) {
        $product = getProductById($productId);
        if ($product) {
            $cartItems[] = [
                'product_id' => $productId,
                'name' => $product['name'],
                'price' => $product['price'],
                'main_image' => $product['images'][0],
                'quantity' => $item['quantity']
            ];
        }
    }
}
?>

<div id="cart">
    <div class="wrapper">
        <h2>Your Cart</h2>

        <?php if (count($cartItems) > 0): ?>
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Image</th>
                        <th>Price</th>
                        <th>Qty</th>
                        <th>Subtotal</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($cartItems as $item): 
                    $subtotal = $item['price'] * $item['quantity'];
                    $totalAmount += $subtotal;
                ?>
                    <tr>
                        <td><?= htmlspecialchars($item['name']) ?></td>
                        <td><img src="images/products/<?= htmlspecialchars($item['main_image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" width="60"></td>
                        <td>Ksh <?= number_format($item['price'], 2) ?></td>
                        <td><?= $item['quantity'] ?></td>
                        <td>Ksh <?= number_format($subtotal, 2) ?></td>
                        <td>
                            <form method="post" action="controllers/remove_from_cart.php" style="display:inline;">
                                <input type="hidden" name="product_id" value="<?= $item['product_id'] ?>">
                                <button type="submit" style="background:none;border:none;cursor:pointer;">
                                <i class='bx bx-trash' style="color:#c00;font-size:18px;"></i>
                                </button>
                            </form>
                        </td>

                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <div class="cart-total">
                <div class="left">
                    <a href="index.php" class="checkout-btn">Continue Shopping</a>
                    <i class='bx bx-arrow-left-circle'></i> 
                </div>
                <div class="right">
                    <h3>Total: Ksh <?= number_format($totalAmount, 2) ?></h3>
                    <?php $_SESSION['total_amount'] = $totalAmount; ?>
                    <a href="checkout.php" class="checkout-btn">Proceed to Checkout</a>
                    <i class='bx  bx-arrow-right-circle'></i> 
                </div>
            </div>
        <?php else: ?>
            <p>Your cart is currently empty.</p>
            <div class="cart-total">
                <div class="left">
                    <a href="index.php" class="checkout-btn">Continue Shopping</a>
                    <i class='bx bx-arrow-left-circle'></i> 
                </div>
                <div class="right">
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'footer.php'; ?>
