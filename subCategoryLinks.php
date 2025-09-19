<?php
require_once "modals/subCategory_modal.php";
require_once "modals/category_modal.php";

$categorySlug = $_GET['category'] ?? null;
$subcategories = [];

if ($categorySlug) {
    $category = getCategoryBySlug($categorySlug);
    if ($category) {
        $subcategories = getSubcategoriesByCategoryId($category['id']);
    }
}
?>

<h2 class="header">SUB CATEGORIES</h2>
<div class="categoryMenu">
  <ul class="items">
    <?php if (!empty($subcategories)): ?>
      <?php foreach ($subcategories as $sub): ?>
        <li>
          <a href="subCategoryProducts.php?category=<?= urlencode($categorySlug) ?>&sub-category=<?= urlencode($sub['slug']) ?>">
            <?= htmlspecialchars($sub['name']) ?>
          </a>
        </li>
      <?php endforeach; ?>
    <?php else: ?>
      <li>No subcategories found.</li>
    <?php endif; ?>
  </ul>
</div>
