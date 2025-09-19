<?php
require_once "modals/brand_modal.php"; // New modal for brands
require_once "modals/category_modal.php";

$categorySlug = $_GET['category'] ?? null;
$brands = [];

if ($categorySlug) {
    $category = getCategoryBySlug($categorySlug);
    if ($category) {
        // Get brands linked to this category
        $brands = getBrandsByCategoryId($category['id']);
    }
}
?>

<h2 class="header">Brands</h2>
<div class="categoryMenu">
  <ul class="items">
    <?php if (!empty($brands)): ?>
      <?php foreach ($brands as $brand): ?>
        <li>
          <a href="brandProducts.php?category=<?= urlencode($categorySlug) ?>&brand=<?= urlencode($brand['slug']) ?>">
            <?= htmlspecialchars($brand['name']) ?>
          </a>
        </li>
      <?php endforeach; ?>
    <?php else: ?>
      <li>No brands found.</li>
    <?php endif; ?>
  </ul>
</div>
