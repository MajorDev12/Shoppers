<?php
    require_once 'modals/products_modal.php';
    require_once 'modals/subCategory_modal.php';
    $products = getAllProducts();
?>
<div id="flashSales">
  <div class="wrapper">
    <div class="left">
        <?php require_once "categoryLinks.php"; ?>
    </div>

    <div class="right">
        <div class="itemSection">
            <h2 class="header">FLASH SALES</h2>
            <a href="flashSales.php" class="see-allLink">See All</a>
            <div class="product-slider">
                <button class="slider-btn prev">&#10094;</button>
                <div class="product-track">
                    <?php
                        shuffle($products);
                        $products = array_slice($products, 0, 10); 
                    ?>
                    <?php foreach ($products as $product): ?>
                        <?php
                            $category = getCategoryByProductId($product['id']); 
                            $subCategory = getSubCategoryByProductId($product['id']); 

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
                                <p class="price">Ksh <?= number_format($product['price'], 0) ?></p>
                                <p class="old-price">Ksh <?= number_format($product['original_price'], 0) ?></p>
                                <p class="discount">
                                    -<?= round((($product['original_price'] - $product['price']) / $product['original_price']) * 100) ?>% off
                                </p>
                            <?php else: ?>
                                <p class="price">Ksh <?= number_format($product['price'], 2) ?></p>
                            <?php endif; ?>


                            <div class="progress-bar">
                                <?php
                                    $progress = 0;
                                    if (!empty($product['initial_stock']) && $product['initial_stock'] > 0) {
                                        $progress = ($product['stock'] / $product['initial_stock']) * 100;
                                    }
                                ?>
                                <div class="progress-fill" style="width: <?= $progress ?>%;"></div>
                            </div>
                            <small><?= $product['stock'] ?>/<?= $product['initial_stock'] ?> left</small>
                        </div>
                    <?php endforeach; ?>
                </div>


                <button class="slider-btn next">&#10095;</button>
            </div>
        </div>


        <div class="itemSection">
            <h2 class="header">TOP SELLING ITEMS</h2>
            <a href="flashSales.php" class="see-allLink">See All</a>
            <div class="product-slider">
                <button class="slider-btn prev">&#10094;</button>

                <div class="product-track">
                    <?php
                        shuffle($products);
                        $products = array_slice($products, 0, 10); 
                    ?>
                    <?php foreach ($products as $product): ?>
                        <?php
                            $category = getCategoryByProductId($product['id']); 
                            $subCategory = getSubCategoryByProductId($product['id']); 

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
                                <p class="price">Ksh <?= number_format($product['price'], 0) ?></p>
                                <p class="old-price">Ksh <?= number_format($product['original_price'], 0) ?></p>
                                <p class="discount">
                                    -<?= round((($product['original_price'] - $product['price']) / $product['original_price']) * 100) ?>% off
                                </p>
                            <?php else: ?>
                                <p class="price">Ksh <?= number_format($product['price'], 2) ?></p>
                            <?php endif; ?>


                            <div class="progress-bar">
                                <?php
                                    $progress = 0;
                                    if (!empty($product['initial_stock']) && $product['initial_stock'] > 0) {
                                        $progress = ($product['stock'] / $product['initial_stock']) * 100;
                                    }
                                ?>
                                <div class="progress-fill" style="width: <?= $progress ?>%;"></div>
                            </div>
                            <small><?= $product['stock'] ?>/<?= $product['initial_stock'] ?> left</small>
                        </div>
                    <?php endforeach; ?>
                </div>


                <button class="slider-btn next">&#10095;</button>
            </div>
        </div>


        <div class="itemSection">
            <h2 class="header">FEATURED ITEMS</h2>
            <a href="flashSales.php" class="see-allLink">See All</a>
            <div class="product-slider">
                <button class="slider-btn prev">&#10094;</button>

                <div class="product-track">
                    <?php
                        shuffle($products);
                        $products = array_slice($products, 0, 10); 
                    ?>
                    <?php foreach ($products as $product): ?>
                        <?php
                            $category = getCategoryByProductId($product['id']); 
                            $subCategory = getSubCategoryByProductId($product['id']); 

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
                                <p class="price">Ksh <?= number_format($product['price'], 0) ?></p>
                                <p class="old-price">Ksh <?= number_format($product['original_price'], 0) ?></p>
                                <p class="discount">
                                    -<?= round((($product['original_price'] - $product['price']) / $product['original_price']) * 100) ?>% off
                                </p>
                            <?php else: ?>
                                <p class="price">Ksh <?= number_format($product['price'], 2) ?></p>
                            <?php endif; ?>


                            <div class="progress-bar">
                                <?php
                                    $progress = 0;
                                    if (!empty($product['initial_stock']) && $product['initial_stock'] > 0) {
                                        $progress = ($product['stock'] / $product['initial_stock']) * 100;
                                    }
                                ?>
                                <div class="progress-fill" style="width: <?= $progress ?>%;"></div>
                            </div>
                            <small><?= $product['stock'] ?>/<?= $product['initial_stock'] ?> left</small>
                        </div>
                    <?php endforeach; ?>
                </div>


                <button class="slider-btn next">&#10095;</button>
            </div>
        </div>



    </div>
  </div>
</div>
