<?php
session_start();
require_once '../utilities/helpers.php';
mustBeLoggedIn();


if($_SERVER["REQUEST_METHOD"] == "POST"){
    require_once "../db/db.php";
    require_once "../modals/products_modal.php";
    require_once "../modals/stk_modal.php";
    require_once "../modals/cart_modal.php";
    require_once "../includes/config.php";
    require_once "../modals/mpesa_modal.php";


    // Validate and sanitize input data
    $errors = [];

    $userId = $_SESSION['user_id'] ?? null;
    $pickupLocation = isset($_POST['pickup_delivery']) ? trim($_POST['pickup_delivery']) : '';
    $doorDelivery = isset($_POST['door_delivery']) ? trim($_POST['door_delivery']) : '';
    $deliveryMethod = $_GET['delivery_method'] ?? '';
    $totalAmount = $_SESSION['total_amount'] ?? 0;
    $phoneNumber = isset($_POST['phone_number']) ? (int) trim($_POST['phone_number']) : '';
    $pickupLocationCharges = 390;
    $doorDeliveryCharges = 890;


    if($pickupLocation){
        $totalAmount += $pickupLocationCharges;
    }else if($doorDelivery){
        $totalAmount += $doorDeliveryCharges;
    }

    

    
    // create an stk push request to mpesa
    if (empty($errors)) {
        // add 254 to phone number
        $phoneNumber = '254' . substr($phoneNumber, 0);
        $phoneNumber = (int) $phoneNumber;
        $response = darajaStkPush($phoneNumber, $totalAmount);
        
        if ($response['status'] === 'success') {
            // Handle successful payment
            $cart = clearCart($userId);
            header("Location: ../payment_processing.php");
        } else {
            $errors[] = "Payment failed: " . $response['message'];
        }
    }

    var_dump($errors);
    exit;

    // Handle errors
    if (!empty($errors)) {
        
        header("Location: ../checkout.php?message=something+went+wrong&error=" . urlencode($errors[0]));
        exit;
    }
}