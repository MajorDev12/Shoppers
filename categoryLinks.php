<?php require "modals/category_modal.php"; ?>
<?php 
  $categories = getAllCategories();

?>
<h2 class="header">CATEGORY</h2>
<div class="categoryMenu">
  <ul class="items">

    <?php foreach ($categories as $category): ?>
        <li><a href="categoryProducts.php?category=<?= urlencode($category['slug']) ?>"><?= $category['name'] ?></a></li>
    <?php endforeach; ?>
  </ul>
</div>