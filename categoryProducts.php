<?php
session_start();
include 'header.php';
include 'topper.php';
include 'db/db.php';
include 'topBar.php';
include 'navBar.php';
include 'advertisement.php';
require_once 'modals/products_modal.php';
require_once 'modals/category_modal.php';
require_once 'utilities/helpers.php';


$categorySlug = $_GET['category'] ?? null;
$products = [];


if ($categorySlug) {
    $products = getProductsByCategorySlug($categorySlug);
} else {
    $products = []; // fallback if no category is selected
}

$breadcrumb = [];

if ($categorySlug) {
    $category = getCategoryBySlug($categorySlug);
    if ($category) {
        $breadcrumb[] = ['name' => $category['name']];
    }
}

?>



<div id="flashSales">
    <?php renderBreadcrumb($breadcrumb); ?>

  <div class="wrapper">
    <div class="left">
        <?php require_once "subCategoryLinks.php"; ?>
    </div>

    <div class="right">
        <div class="itemSection">
            <h2 class="header"><?= $categorySlug ? : "All Categories"; ?></h2>
            <div class="allProducts">
                    <!-- Product Card -->
                <?php if($products):?>
                    <?php foreach ($products as $product): ?>
                        <?php 
                            $category = getCategoryByProductId($product['id']); 
                            $subCategory = getSubcategoryById($product['id']); 

                            $discount = 0;
                            if ($product['original_price'] > $product['price'] && $product['original_price'] > 0) {
                                $discount = round((($product['original_price'] - $product['price']) / $product['original_price']) * 100);
                            }
                        ?>
                        <div class="product-card">
                            <input type="hidden" class="product-slug" value="<?= htmlspecialchars($product['slug']) ?>">
                            <input type="hidden" class="category-slug" value="<?= htmlspecialchars($category['slug']) ?>">
                            <input type="hidden" class="subcategory-slug" value="<?= htmlspecialchars($subCategory['slug']) ?>">

                            <img src="images/products/<?= htmlspecialchars($product['main_image'] ?? 'placeholder.jpg') ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                            <h4 class="product-name"><?= htmlspecialchars($product['name']) ?></h4>

                            <?php if (($product['original_price'] > $product['price']) || ($discount > 0)): ?>
                                <p class="price">Ksh <?= number_format($product['price'], 2) ?></p>
                                <p class="old-price">Ksh <?= number_format($product['original_price'], 2) ?></p>
                                <p class="discount">
                                    -<?= round((($product['original_price'] - $product['price']) / $product['original_price']) * 100) ?>% off
                                </p>
                            <?php else: ?>
                                <p class="price">Ksh <?= number_format($product['price'], 2) ?></p>
                            <?php endif; ?>

                            <div class="progress-bar">
                                <div class="progress-fill" style="width: <?= ($product['stock'] / $product['initial_stock']) * 100 ?>%;"></div>
                            </div>

                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="no-item">No Product(s) Available</p>
                <?php endif; ?>
            </div>
        </div>


       

    </div>
  </div>
</div>
<?php
include 'footer.php';
?>