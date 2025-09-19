<?php
session_start();
require_once './utilities/helpers.php';
mustBeLoggedIn();

require_once 'header.php';
require_once 'topper.php';
require_once 'topBar.php';
require_once 'navBar.php';
require_once 'advertisement.php';
require_once 'db/db.php';
require_once 'modals/products_modal.php';
require_once 'locationModal.php';
require_once 'modals/user_modal.php';


$cartItems = [];
$totalAmount = $_SESSION['total_amount'] ?? 0;
$pickupLocation = $_GET['pickup_location'] ?? '';
$userId = $_SESSION['user_id'];
$userDetails = getUserById($userId);
$address = $userDetails['address'] ?? 'N/A';
$email = $userDetails['email'] ?? 'N/A';
$phoneNumber = $userDetails['phone'] ?? 'N/A';

if (isset($_SESSION['user_id'])) {
    $userId = $_SESSION['user_id'];
    $cartItems = getCartItems($userId);
} elseif (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $productId => $item) {
        $product = getProductById($productId);
        if ($product) {
            $cartItems[] = [
                'product_id' => $productId,
                'name' => $product['name'],
                'price' => $product['price'],
                'main_image' => $product['images'][0] ?? 'placeholder.jpg',
                'quantity' => $item['quantity']
            ];
        }
    }
}
?>




<div id="checkout">
    <div class="wrapper">
        <h2>Checkout</h2>

        <?php if (!empty($cartItems)): ?>
            <form id="checkoutForm" method="POST" action="controllers/processPayment_contr.php">

                <!-- 1. Customer Address Details -->
                <div class="checkout-section">
                    <h3>1. Customer Address Details</h3>
                    <div class="customerDetails">
                        <p class="address"><?= $address ?></p>
                        <p class="email"><?= $email ?></p>
                        <p class="number" ><?= $phoneNumber ?></p>
                        <input type="hidden" name="phone_number" id="phoneNumber" value="<?= $phoneNumber ?>">
                    </div>
                </div>

                <!-- 2. Delivery Method -->
                <div class="checkout-section">
                    <h3>2. Delivery Method</h3>
                    <div class="deliveryMethod">
                        <label>
                            <input type="radio" class="radioBtn pickup" name="pickup_delivery" value="pickup" required> 
                            <h4 class="title">Pickup Station <span>(from Ksh 390)</span></h4>
                        </label>
                        <p class="deliveryTime pickupDeliveryTime"></p>
                        <div class="pickupStation">
                            <div class="header">
                                <p>Pickup Station</p>
                                <a href="#" onclick="showModal(event)" id="openLocationModal">Choose Delivery Location</a>
                            </div>
                            <div class="description">
                                <i class='bx  bx-street-view'  ></i> 
                                <p id="pickupElement" class="<?= $pickupLocation ? 'selected' : 'not-selected' ?>"><?php if ($pickupLocation): ?><?php echo htmlspecialchars($pickupLocation); ?><?php else: ?>No pickup station selected<?php endif; ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="deliveryMethod">
                        <label>
                            <input type="radio" class="radioBtn door" name="door_delivery" value="door" required> 
                            <h4 class="title">Door Delivery <span>(from Ksh 890)</span></h4>
                        </label>
                        <p class="deliveryTime doorDeliveryTime"></p>
                        <p class="deliveryTime">You will be contacted for delivery details.</p>
                    </div>
                </div>

                <!-- 3. Payment Method -->
                <div class="checkout-section">
                    <h3>3. Payment Method</h3>
                    <div class="paymentMethod">
                        <label>
                            <img src="./images/m-pesa.png" alt="">
                             <h3>Lipa Na M-PESA</h3>
                        </label>
                    </div>
                </div>

                <input type="hidden" name="total_amount" id="totalAmount" class="totalAmount" value="<?= $totalAmount ?>">
                <p class="errorMessage checkoutErrorMessage"></p>
                <a href="#" onclick="processCheckout(event)" class="checkout-btn button">Place Order</a>
            </form>
        <?php else: ?>
            <p>Your cart is empty. <a href="index.php">Continue shopping</a></p>
        <?php endif; ?>
    </div>
</div>

<?php include 'footer.php'; ?>
