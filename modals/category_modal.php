<?php


// CREATE
function createCategory($name) {
    global $pdo;

    try {
        $slug = generateSlug($name);
        $sql = "INSERT INTO categories (name, slug) VALUES (:name, :slug)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':name' => $name,
            ':slug' => $slug
        ]);
        return true;
    } catch (Exception $ex) {
        return false;
    }

}

// READ ALL
function getAllCategories() {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


// READ SINGLE
function getCategoryById($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}



function getCategoryByProductId($productId) {
    global $pdo;

    // Validate the product ID as integer to avoid any injection attempts
    if (!filter_var($productId, FILTER_VALIDATE_INT)) {
        return null; // or throw an exception
    }

    $sql = "
        SELECT c.* 
        FROM categories c
        INNER JOIN products p ON p.category_id = c.id
        WHERE p.id = :productId
        LIMIT 1
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':productId', $productId, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetch(PDO::FETCH_ASSOC);
}



// UPDATE
function updateCategory($id, $name, $description) {
    global $pdo;
    $slug = generateSlug($name);
    $sql = "UPDATE categories SET name = :name, slug = :slug, description = :description WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([
        ':id' => $id,
        ':name' => $name,
        ':slug' => $slug,
        ':description' => $description
    ]);
}

// DELETE
function deleteCategory($id) {
    global $pdo;

    $pdo->beginTransaction();
    try {
        // Delete all order_items for products in this category
        $stmt = $pdo->prepare("DELETE ci FROM order_items ci 
                               INNER JOIN products p ON ci.product_id = p.id 
                               WHERE p.category_id = ?");
        $stmt->execute([$id]);

        // Delete all cart_items for products in this category
        $stmt = $pdo->prepare("DELETE ci FROM cart_items ci 
                               INNER JOIN products p ON ci.product_id = p.id 
                               WHERE p.category_id = ?");
        $stmt->execute([$id]);

        // Delete product images for products in this category
        $stmt = $pdo->prepare("DELETE pi FROM product_images pi 
                               INNER JOIN products p ON pi.product_id = p.id 
                               WHERE p.category_id = ?");
        $stmt->execute([$id]);

        // Delete products in this category
        $pdo->prepare("DELETE FROM products WHERE category_id = ?")->execute([$id]);

        // Finally delete the category
        $pdo->prepare("DELETE FROM categories WHERE id = ?")->execute([$id]);

        $pdo->commit();
        return true;
    } catch (Exception $e) {
        $pdo->rollBack();
        return false;
    }
}




function getCategoryBySlug($slug) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE slug = :slug");
    $stmt->execute([':slug' => $slug]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

?>