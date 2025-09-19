<?php

if($_SERVER["REQUEST_METHOD"] == "POST"){
    require_once "../db/db.php";
    require_once "../modals/products_modal.php";

    if (isset($_SESSION['user_id'])) {
        $redirect = $_GET['redirect'] ?? 'index.php';
        header("Location: {$redirect}");
        exit;
    }

    $productId = isset($_POST['productId']) ? (int) $_POST['productId'] : 0;


    $result = deleteProduct($productId);


    if($result){
        header("location: ../admin/products.php?message=Product deleted successfully");
    }else{
        header("location: ../admin/products.php?message=something went wrong");
    }
}