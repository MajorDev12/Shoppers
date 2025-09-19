<?php


function getAllBrands() {
    global $pdo;

    try {
        $stmt = $pdo->query("SELECT * FROM brands ORDER BY name");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Database Error: " . $e->getMessage());
        return null;
    }
}



function addBrand($name, $description = '') {
    global $pdo;
    $slug = strtolower(str_replace(' ', '-', $name));

    $stmt = $pdo->prepare("INSERT INTO brands (name, slug, description) VALUES (?, ?, ?)");
    return $stmt->execute([$name, $slug, $description]);
}


function getProductsByBrandSlug($brandSlug) {
    global $pdo;
    $sql = "
        SELECT p.*, b.name AS brand_name, b.slug AS brand_slug, sc.slug AS subcategory_slug, c.slug AS category_slug
        FROM products p
        JOIN brands b ON p.brand_id = b.id
        JOIN subcategories sc ON p.subcategory_id = sc.id
        JOIN categories c ON sc.category_id = c.id
        WHERE b.slug = :slug
    ";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':slug' => $brandSlug]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


function getBrandsByCategoryId($categoryId) {
    global $pdo;
    $stmt = $pdo->prepare("
        SELECT DISTINCT b.*
        FROM brands b
        JOIN products p ON b.id = p.brand_id
        WHERE p.category_id = ?
        ORDER BY b.name
    ");
    $stmt->execute([$categoryId]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


function getBrandByProductId($productId) {
    global $pdo;

    // Validate the product ID as integer to avoid any injection attempts
    if (!filter_var($productId, FILTER_VALIDATE_INT)) {
        return null; // or throw an exception
    }

    $sql = "
        SELECT c.* 
        FROM brands c
        INNER JOIN products p ON p.brand_id = c.id
        WHERE p.id = :productId
        LIMIT 1
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':productId', $productId, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetch(PDO::FETCH_ASSOC);
}