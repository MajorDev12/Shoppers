<?php
session_start();
require_once 'utilities/helpers.php';
include 'messageModal.php';
include 'header.php';
include 'topper.php';
include 'db/db.php';
include 'topBar.php';
include 'navBar.php';
require_once 'modals/products_modal.php';
require_once 'modals/category_modal.php';
require_once 'modals/subCategory_modal.php';

$categorySlug = $_GET['category'] ?? null;
$subCategorySlug = $_GET['sub-category'] ?? null;
$productSlug = $_GET['product'] ?? null;

$product = null;
$productImages = [];
if ($productSlug) {
  $product = getProductBySlug($productSlug);
    $productImages = getProductImages($product['id']);
    $keyFeatures = getKeyFeatures($product['id']) ?? [];
    $productSpecifications = getProductSpecifications($product['id']) ?? [];
    $category = getCategoryById($product['category_id'] ?? 0);
} else {
    echo "<p>Product not found.</p>";
    include 'footer.php';
    exit;
}

$breadcrumb = [];

if ($category && $subCategorySlug && $product) {
    // $category = getCategoryBySlug($categorySlug);
    $subCategory = getSubCategoryBySlug($subCategorySlug);
    if ($category) {
        $breadcrumb[] = [
            'name' => $category['name'],
            'url' => 'categoryProducts.php?category=' . urlencode($category['slug'])
        ];
    }

    if ($subCategory) {
        $breadcrumb[] = [
            'name' => $subCategory['name'],
            'url' => 'subCategoryProducts.php?category=' . urlencode($category['slug']) . '&sub-category=' . urlencode($subCategory['slug'])
        ];
    }

    if ($product) {
        $breadcrumb[] = [
            'name' => $product['name']
        ];
    }
}

?>


<!-- viewProduct.php -->
<div id="viewProductPage">
    <?php renderBreadcrumb($breadcrumb); ?>
  <div class="container">
    <!-- Left: Product Image -->
    <div class="image-section">
      <!-- Main Image -->
        <img src="images/products/<?= htmlspecialchars($productImages[0]['image_url'] ?? 'placeholder.jpg') ?>" alt="<?= htmlspecialchars($product['name']) ?>" id="mainImage" class="main-image">

      <!-- Thumbnails -->
      <div class="thumbnails">
        <?php foreach ($productImages as $i => $img): ?>
          <img src="images/products/<?= htmlspecialchars($img['image_url']) ?>" alt="Thumbnail <?= $i + 1 ?>" class="thumb <?= $i === 0 ? 'active' : '' ?>" onclick="changeImage(this)">
        <?php endforeach; ?>
      </div>
    </div>


    <!-- Right: Product Info -->
    <div class="info-section">
      <h1 class="product-title"><?= htmlspecialchars($product['name']) ?></h1>
      <p class="product-category">Category: <?= htmlspecialchars($category['name'] ?? 'N/A') ?></p>
      <div class="price-section">
        <p class="current-price">Ksh <?= number_format($product['price'], 2) ?></p>
        <?php if ($product['original_price'] > $product['price']): ?>
          <div class="old-price-wrapper">
            <span class="original-price">Ksh <?= number_format($product['original_price'], 2) ?></span>
            <span class="discount-percent">
              -<?= round((($product['original_price'] - $product['price']) / $product['original_price']) * 100) ?>% OFF
            </span>
          </div>
        <?php endif; ?>
      </div>


      <!-- ⭐ Rating -->
      <div class="rating">
        <span class="star">&#9733;</span>
        <span class="star">&#9733;</span>
        <span class="star">&#9733;</span>
        <span class="star">&#9733;</span>
        <span class="star empty">&#9734;</span>
        <span class="rating-number">(4.0 / 5)</span>
      </div>

      <!-- Description -->
      <p class="product-description">
        <?= htmlspecialchars($product['description']) ?>
      </p>

      <!-- Stock Progress -->
      <div class="stock">
        <div class="stock-bar">
          <div class="stock-progress" style="width: <?= ($product['stock'] / $product['initial_stock']) * 100 ?>%;"></div>
        </div>
        <p class="stock-text">Only <?= $product['stock'] ?> of <?= $product['initial_stock'] ?> left!</p>
      </div>

      <!-- Quantity + Add to Cart -->
      <form class="purchase-form" method="post" action="controllers/add_to_cart_contr.php">
          <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
          <label for="quantity">Quantity:</label>
          <input type="number" id="quantity" name="quantity" min="1" max="<?= $product['stock'] ?>" value="1">
          <button type="submit" class="add-to-cart product">Add to Cart</button>
      </form>


      <!-- Wishlist -->
      <a href="#" class="wishlist-link">❤️ Add to Wishlist</a>
    </div>
  </div>

  <!-- 🔑 Key Features -->
  <div class="features-specs">
    <?php if (!empty($keyFeatures) && is_array($keyFeatures)): ?>
      <h2>Key Features</h2>
          
      <ul class="features">
        <?php foreach ($keyFeatures as $feature): ?>
          <li><?= htmlspecialchars($feature['feature']) ?></li>
        <?php endforeach; ?>
      </ul>
      <?php else: ?>
        <p>No key features available.</p>
    <?php endif; ?>
  </div>

    <!-- ⚙️ Specifications -->
    <?php if (empty($productSpecifications) || !is_array($productSpecifications)): ?>
      <p></p>
    <?php else: ?>
      <h2>Specifications</h2>
      <table class="spec-table">
        <?php foreach ($productSpecifications as $spec): ?>
          <tr>
            <th><?= htmlspecialchars($spec['specification_name']) ?></th>
            <td><?= htmlspecialchars($spec['specification_value']) ?></td>
          </tr>
        <?php endforeach; ?>
      </table>
    <?php endif; ?>
      </tr>

    </table>
  </div>
  <div class="right">
    <?php //include 'RecommendedItems.php'; ?>
  </div>
</div>


<?php
include 'footer.php';
?>