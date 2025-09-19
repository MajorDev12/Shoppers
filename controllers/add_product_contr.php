<?php

if($_SERVER["REQUEST_METHOD"] == "POST"){
    require_once "../db/db.php";
    require_once "../modals/category_modal.php";
    require_once "../utilities/helpers.php";
    require_once "../modals/products_modal.php";
    require_once "../modals/subCategory_modal.php";
    require_once "../modals/brand_modal.php";
    require_once "../modals/images_modal.php";

    // Validate and sanitize product data
    $errors = [];

    $productData = [
        'title'          => isset($_POST['productTitle']) ? $_POST['productTitle'] : '',
        'category_id'    => isset($_POST['productCategory']) ? (int) $_POST['productCategory'] : 0,
        'sub_category_id'=> isset($_POST['productSubCategory']) ? (int) $_POST['productSubCategory'] : 0,
        'brand_id'       => isset($_POST['productBrand']) ? (int) $_POST['productBrand'] : 0,
        'current_price'  => isset($_POST['currentPrice']) ? (int) $_POST['currentPrice'] : 0,
        'original_price' => isset($_POST['originalPrice']) ? (int) $_POST['originalPrice'] : 0,
        'description'    => isset($_POST['productDescription']) ? $_POST['productDescription'] : '',
        'stock'          => isset($_POST['productStock']) ? (int) $_POST['productStock'] : 0,
        'initial_stock'    => isset($_POST['totalStock']) ? (int) $_POST['totalStock'] : 0,
        'features'  => isset($_POST['features']) ? (array) $_POST['features'] : [],
        'specName'  => isset($_POST['specName']) ? (array) $_POST['specName'] : [],
        'specValue' => isset($_POST['specValue']) ? (array) $_POST['specValue'] : [],

    ];


    $productData['specifications'] = [
        'name'  => $productData['specName'],
        'value' => $productData['specValue']
    ];


    // ✅ Validation rules
    if (empty($productData['title'])) {
        $errors[] = "Product title is required.";
    }
    if ($productData['category_id'] <= 0) {
        $errors[] = "Category is required.";
    }
    if ($productData['sub_category_id'] <= 0) {
        $errors[] = "Sub Category is required.";
    }
    if ($productData['brand_id'] <= 0) {
        $errors[] = "Brand is required.";
    }
    if ($productData['current_price'] <= 0 || $productData['current_price'] > $productData['original_price']) {
        $errors[] = "Current price must be greater than 0 and less than original price.";
    }
    if ($productData['original_price'] <= 0) {
        $errors[] = "Original price must be greater than 0.";
    }
    if (empty($productData['description'])) {
        $errors[] = "Description is required.";
    }
    if ($productData['stock'] <= 0) {
        $errors[] = "Stock must be greater than 0.";
    }
    if ($productData['initial_stock'] <= 0 || $productData['initial_stock'] < $productData['stock']) {
        $errors[] = "Initial stock must be greater than 0 and greater than the stock.";
    }

    // calculate discount percentage
    $discount = (($productData['original_price'] - $productData['current_price']) / $productData['original_price']) * 100;
    if ($discount < 0) {
        $errors[] = "Current price cannot be greater than original price.";
    }

    $productData['discount_percent'] = round($discount, 2);


    // Key features check (at least 3)
    if (count($productData['features']) < 3) {
        $errors[] = "At least 3 key features are required.";
    }

    // Specifications check (at least 3)
    if (count($productData['specifications']['name']) < 3 
        || count($productData['specifications']['value']) < 3) {
        $errors[] = "At least 3 specifications are required.";
    }

    // ✅ If there are errors, stop and return them
    if (!empty($errors)) {
        foreach ($errors as $err) {
            echo "<p style='color:red;'>$err</p>";
        }
        exit;
    }

   // Handle image uploads
    try {
        $uploadedImages = handleImageUploads($_FILES['mainImage'], $_FILES['thumbnailImage']);
    } catch (Exception $e) {
        $errors[] = "Something went wrong." . $e->getMessage();
    }

    $productData['images'] = $uploadedImages;

    // Create the product
    $created = createProduct($productData, $uploadedImages);
    if ($created) {
        header("location: ../admin/products.php?message=Product added successfully");
    } else {
        header("location: ../admin/addProduct.php?message=Failed to add product: " . $created);
    }
}