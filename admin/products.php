<?php 
    session_start();
    require_once '../utilities/helpers.php';
    isAdminLoggedIn();

    require_once "header.php";
    include '../db/db.php';
    require_once "../modals/products_modal.php";
    require_once "../modals/category_modal.php";
    require_once "../modals/subCategory_modal.php";
    require_once "../modals/brand_modal.php";

    $products = getAllProducts();

?>

<div class="wrapper">
    <?php require_once "sideNav.php"; ?>
    <div id="container">
        <h1 class="title">All Products</h1>
        <a class="addBtn button" href="addProduct.php">Add New</a>
        
        <table class="table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>original Price</th>
                    <th>Price</th>
                    <th>stock</th>
                    <th>category</th>
                    <th>sub category</th>
                    <th>brand</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                
                <?php if($products && is_array($products)): ?>
                    <?php foreach($products as $product): ?>
                        <?php $category = getCategoryByProductId($product['id']); ?>
                        <?php $subCategory = getSubCategoryByProductId($product['id']); ?>
                        <?php $brand = getBrandByProductId($product['id']); ?>
                        <tr>
                            <td><?= $product['name']; ?></td>
                            <td><?= $product['original_price']; ?></td>
                            <td><?= $product['price']; ?></td>
                            <td><?= $product['stock']; ?></td>
                            <td><?= $category['name']; ?></td>
                            <td><?= $subCategory['name']; ?></td>
                            <td><?= $brand['name']; ?></td>
                            <td class="actionTd">
                                <form action="../controllers/delete_product_contr.php" method="post" class="deleteProductForm">
                                    <input type="hidden" name="productId" value="<?= $product['id']; ?>">
                                    <button class="editBtn" type="button">Edit</button>
                                    <button type="submit" onclick="deleteProduct(event, this)" class="deleteBtn">Del</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <td>No Data Available</td>
                </tr>
                <?php endif; ?>

            </tbody>
        </table>
    </div>
</div>




<?php require_once "footer.php"; ?>