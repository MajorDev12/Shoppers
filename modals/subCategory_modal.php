<?php

// 🔹 Create Subcategory
function createSubcategory($name, $category_id) {
    global $pdo;

    try {
        $slug = generateSlug($name);
        $stmt = $pdo->prepare("INSERT INTO subcategories (name, slug, category_id) VALUES (:name, :slug, :category_id)");
        $stmt->execute([
            ':name' => $name,
            ':slug' => $slug,
            ':category_id' => $category_id
        ]);

        return true;
    } catch (\Exception $ex) {
        return false;
    }


}

// 🔹 Read All Subcategories
function getAllSubcategories() {
    global $pdo;
    $stmt = $pdo->query("SELECT subcategories.*, categories.name AS category_name 
                         FROM subcategories 
                         JOIN categories ON subcategories.category_id = categories.id 
                         ORDER BY subcategories.name");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// 🔹 Read Subcategories by Category ID
function getSubcategoriesByCategoryId($category_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM subcategories WHERE category_id = :category_id");
    $stmt->execute([':category_id' => $category_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


// 🔹 Get Single Subcategory by ID
function getSubcategoryById($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM subcategories WHERE id = :id");
    $stmt->execute([':id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// 🔹 Update Subcategory
function updateSubcategory($id, $name, $slug, $category_id) {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE subcategories 
                           SET name = :name, slug = :slug, category_id = :category_id 
                           WHERE id = :id");
    return $stmt->execute([
        ':name' => $name,
        ':slug' => $slug,
        ':category_id' => $category_id,
        ':id' => $id
    ]);
}

// 🔹 Delete Subcategory
function deleteSubcategory($id) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM subcategories WHERE id = :id");
    return $stmt->execute([':id' => $id]);
}



function getSubCategoryBySlug($slug) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM subcategories WHERE slug = :slug");
    $stmt->execute([':slug' => $slug]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}


function getSubCategoryByProductId($productId) {
    global $pdo;

    // Validate the product ID as integer to avoid any injection attempts
    if (!filter_var($productId, FILTER_VALIDATE_INT)) {
        return null; // or throw an exception
    }

    $sql = "
        SELECT c.* 
        FROM subcategories c
        INNER JOIN products p ON p.subcategory_id = c.id
        WHERE p.id = :productId
        LIMIT 1
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':productId', $productId, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetch(PDO::FETCH_ASSOC);
}