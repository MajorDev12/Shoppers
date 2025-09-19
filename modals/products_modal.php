<?php

// CREATE product
function createProduct($data, $images = []) {
    global $pdo;

    $pdo->beginTransaction();
    try {
        $sql = "INSERT INTO products 
            (name, slug, description, price, original_price, discount_percent, category_id, subcategory_id, brand_id, stock, initial_stock, created_at)
            VALUES (:name, :slug, :description, :price, :original_price, :discount_percent, :category_id, :subcategory_id, :brand_id, :stock, :initial_stock, NOW())";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'name'          => $data['title'],
            'slug'          => generateSlug($data['title']), // helper to generate SEO slug
            'description'   => $data['description'],
            'original_price' => $data['original_price'],
            'discount_percent' => $data['discount_percent'],
            'price'         => $data['current_price'],
            'initial_stock' => $data['initial_stock'],
            'stock'         => $data['stock'],
            'category_id'   => $data['category_id'],
            'subcategory_id'=> $data['sub_category_id'],
            'brand_id'     => $data['brand_id']
        ]);

        $productId = $pdo->lastInsertId();

        // Insert images
        $imageStmt = $pdo->prepare("INSERT INTO product_images (product_id, image_url, is_main) VALUES (?, ?, ?)");

        // Insert main image first
        if (!empty($images['main'])) {
            $imageStmt->execute([$productId, $images['main'], 1]); // main = true
        }

        // Insert thumbnails
        if (!empty($images['thumbnails'])) {
            foreach ($images['thumbnails'] as $thumb) {
                $imageStmt->execute([$productId, $thumb, 0]); // not main
            }
        }


        // Insert features
        if (!empty($data['features'])) {
            $featureStmt = $pdo->prepare("INSERT INTO product_key_features (product_id, feature) VALUES (?, ?)");
            foreach ($data['features'] as $feature) {
                if (!empty($feature)) {
                    $featureStmt->execute([$productId, $feature]);
                }
            }
        }



        // Insert specifications
        if (!empty($data['specifications']['name']) && !empty($data['specifications']['value'])) {
            $specStmt = $pdo->prepare("INSERT INTO product_specifications (product_id, specification_name, specification_value) VALUES (?, ?, ?)");
            foreach ($data['specifications']['name'] as $index => $specName) {
                $specValue = $data['specifications']['value'][$index] ?? '';
                if (!empty($specName) && !empty($specValue)) {
                    $specStmt->execute([$productId, $specName, $specValue]);
                }
            }
        }



        $pdo->commit();
        return true;
    } catch (Exception $e) {
        $pdo->rollBack();
        return false;
    }
}


// READ all products with main image
function getAllProducts() {
    global $pdo;
    $sql = "SELECT p.*, pi.image_url AS main_image
            FROM products p
            LEFT JOIN product_images pi ON pi.product_id = p.id AND pi.is_main = 1
            ORDER BY p.created_at DESC";
    $stmt = $pdo->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


// READ: Get single product with all images
function getProductById($id) {
    global $pdo;
    $productStmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $productStmt->execute([$id]);
    $product = $productStmt->fetch(PDO::FETCH_ASSOC);

    $imageStmt = $pdo->prepare("SELECT image_url FROM product_images WHERE product_id = ?");
    $imageStmt->execute([$id]);
    $images = $imageStmt->fetchAll(PDO::FETCH_COLUMN);

    if ($product) {
        $product['images'] = $images;
    }
    return $product;
}


// READ: Get products by category slug with main image
function getProductsByCategorySlug($slug) {
    global $pdo;
    $sql = "SELECT p.*, pi.image_url AS main_image
            FROM products p
            JOIN categories c ON p.category_id = c.id
            LEFT JOIN product_images pi ON pi.product_id = p.id AND pi.is_main = 1
            WHERE c.slug = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$slug]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


function getProductsBySubCategorySlug($subCategorySlug) {
    global $pdo;

    $sql = "
        SELECT 
            p.*,
            c.slug AS category_slug,
            sc.slug AS sub_category_slug,
            (
                SELECT image_url 
                FROM product_images 
                WHERE product_id = p.id 
                ORDER BY is_main DESC, id ASC 
                LIMIT 1
            ) AS main_image
        FROM products p
        JOIN subcategories sc ON p.subcategory_id = sc.id
        JOIN categories c ON sc.category_id = c.id
        WHERE sc.slug = :slug
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([':slug' => $subCategorySlug]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


// UPDATE product (no image changes here)
function updateProduct($id, $data) {
    global $pdo;
    $sql = "UPDATE products SET 
        name = :name,
        slug = :slug,
        description = :description,
        price = :price,
        initial_price = :initial_price,
        category_id = :category_id,
        stock = :stock,
        initial_stock = :initial_stock,
        updated_at = NOW()
        WHERE id = :id";

    $stmt = $pdo->prepare($sql);
    return $stmt->execute([
        'id' => $id,
        'name' => $data['name'],
        'slug' => $data['slug'],
        'description' => $data['description'],
        'price' => $data['price'],
        'initial_price' => $data['initial_price'],
        'category_id' => $data['category_id'],
        'stock' => $data['stock'],
        'initial_stock' => $data['initial_stock'],
    ]);
}


// DELETE product and images
function deleteProduct($id) {
    global $pdo;

    $pdo->beginTransaction();
    try {
        $pdo->prepare("DELETE FROM reviews WHERE product_id = ?")->execute([$id]);
        $pdo->prepare("DELETE FROM cart_items WHERE product_id = ?")->execute([$id]);
        $pdo->prepare("DELETE FROM order_items WHERE product_id = ?")->execute([$id]);
        $pdo->prepare("DELETE FROM product_images WHERE product_id = ?")->execute([$id]);
        $pdo->prepare("DELETE FROM products WHERE id = ?")->execute([$id]);
        $pdo->commit();
        return true;
    } catch (Exception $e) {
        $pdo->rollBack();
        var_dump($e->getMessage());
        return false;
    }
}


function getProductImages($productId) {
    global $pdo;

    $stmt = $pdo->prepare("SELECT image_url FROM product_images WHERE product_id = :product_id");
    $stmt->execute([':product_id' => $productId]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


function getProductBySlug($productSlug) {
    global $pdo;

    $stmt = $pdo->prepare("
        SELECT p.*, c.slug AS category_slug, sc.slug AS sub_category_slug
        FROM products p
        LEFT JOIN categories c ON p.id = c.id
        LEFT JOIN subcategories sc ON p.id = sc.id
        WHERE p.slug = :slug
        LIMIT 1
    ");

    $stmt->execute([':slug' => $productSlug]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}




function getKeyFeatures($productId) {
    global $pdo;

    // Prepare and execute the SQL statement
    $stmt = $pdo->prepare("SELECT feature FROM product_key_features WHERE product_id = ?");
    $stmt->execute([$productId]);

    // Fetch all features for the product
    $features = $stmt->fetchAll(PDO::FETCH_ASSOC);

    return $features;
}



function getProductSpecifications($productId) {
    global $pdo;

    // Prepare and execute the SQL statement
    $stmt = $pdo->prepare("SELECT specification_name, specification_value FROM product_specifications WHERE product_id = ?");
    $stmt->execute([$productId]);

    // Fetch all specifications for the product
    $specifications = $stmt->fetchAll(PDO::FETCH_ASSOC);

    return $specifications;
}
