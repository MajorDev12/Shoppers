<?php
require_once '../db/db.php'; // your PDO connection
require_once '../utilities/helpers.php'; 
require_once '../modals/products_modal.php';
require_once '../modals/category_modal.php';
require_once '../modals/subCategory_modal.php';

// Get the search query
$keyword = trim($_GET['query'] ?? '');

if (!$keyword) {
    header('Location: index.php');
    exit;
}

// 1. Check for category match
$stmt = $pdo->prepare("SELECT slug FROM categories WHERE name LIKE :keyword LIMIT 10");
$stmt->execute([':keyword' => "%$keyword%"]);
$category = $stmt->fetch(PDO::FETCH_ASSOC);

if ($category) {
    header('Location: ../categoryProducts.php?category=' . urlencode($category['slug']));
    exit;
}

// 2. Check for subcategory match
$stmt = $pdo->prepare("
    SELECT 
        s.slug AS subcategory_slug, 
        c.slug AS category_slug
    FROM subcategories s
    JOIN categories c ON s.category_id = c.id
    WHERE s.name LIKE :keyword
    LIMIT 10
");
$stmt->execute([':keyword' => "%$keyword%"]);
$sub = $stmt->fetch(PDO::FETCH_ASSOC);

if ($sub) {
    header('Location: ../subCategoryProducts.php?category=' . urlencode($sub['category_slug']) . '&sub-category=' . urlencode($sub['subcategory_slug']));
    exit;
}


// 3. Check for product match with JOINs
$stmt = $pdo->prepare("
    SELECT 
        p.slug AS slug, 
        s.slug AS subcategory_slug, 
        c.slug AS category_slug
    FROM products p
    JOIN subcategories s ON p.subcategory_id = s.id
    JOIN categories c ON s.category_id = c.id
    WHERE p.name LIKE :keyword
    LIMIT 1
");

$stmt->execute([':keyword' => "%$keyword%"]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if ($product) {
    header('Location: ../viewProduct.php?category=' . urlencode($product['category_slug']) . '&sub-category=' . urlencode($product['subcategory_slug']) . '&product=' . urlencode($product['slug']));
    exit;
}


// 4. If no match found
header('Location: ../categoryProducts.php');
exit;
?>
<div class="search-results wrapper">
    <h2>Search Results for "<?= htmlspecialchars($query) ?>"</h2>

    <?php if ($products): ?>
        <h3>Products</h3>
        <ul>
            <?php foreach ($products as $product): ?>
                <li>
                    <a href="../viewProduct.php?category=<?= $product['category_slug'] ?>&sub-category=<?= $product['subcategory_slug'] ?>&product=<?= $product['slug'] ?>">
                        <?= htmlspecialchars($product['name']) ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <?php if ($categories): ?>
        <h3>Categories</h3>
        <ul>
            <?php foreach ($categories as $cat): ?>
                <li><a href="../categoryProducts.php?category=<?= $cat['slug'] ?>"><?= $cat['name'] ?></a></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <?php if ($subcategories): ?>
        <h3>Subcategories</h3>
        <ul>
            <?php foreach ($subcategories as $sub): ?>
                <li><a href="../subCategoryProducts.php?category=<?= $sub['category_slug'] ?>&sub-category=<?= $sub['slug'] ?>"><?= $sub['name'] ?></a></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <?php if (!$products && !$categories && !$subcategories): ?>
        <p>No results found.</p>
    <?php endif; ?>
</div>
<?php include '../footer.php'; ?>
