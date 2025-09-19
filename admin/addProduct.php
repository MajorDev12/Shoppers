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

    $categories = getAllCategories();
    $brands = getAllBrands();

?>


<div id="viewProductPage" class="viewProductPage wrapper">
    <?php require_once "sideNav.php"; ?>
    <div id="container" class="container">
        <form id="addProductForm" class="add-product-form" action="../controllers/add_product_contr.php" method="POST" enctype="multipart/form-data">
            <!-- Left: Product Image -->
            <div class="row">
                <div class="image-section">
                    <!-- Main Image Upload -->
                    <label for="mainImage" class="upload-box main-image-box">
                        <span>Drop Main Image Here or Click</span>
                        <input type="file" name="mainImage" id="mainImage" accept="image/*" hidden>
                    </label>

                    <!-- Thumbnails -->
                    <div class="thumbnails">
                        <label for="thumbnailImage1" class="upload-box thumb-box">
                            <span>+</span>
                            <input type="file" name="thumbnailImage" id="thumbnailImage1" accept="image/*" hidden>
                        </label>
                        <label for="thumbnailImage2" class="upload-box thumb-box">
                            <span>+</span>
                            <input type="file" name="thumbnailImage" id="thumbnailImage2" accept="image/*" hidden>
                        </label>
                        <label for="thumbnailImage3" class="upload-box thumb-box">
                            <span>+</span>
                            <input type="file" name="thumbnailImage" id="thumbnailImage3" accept="image/*" hidden>
                        </label>
                    </div>
                </div>
            


                <!-- Right: Product Info -->
                <div class="info-section">
                    <div class="column">
                        <div class="row">
                            <input type="text" name="productTitle" id="productTitle" placeholder="Product Title">
                        </div>
                
                        <div class="row">
                            <select id="productCategory" name="productCategory">
                                <option value="">Choose Category</option>
                                <?php foreach($categories as $category): ?>
                                <option value="<?php echo $category['id']; ?>"><?php echo $category['name']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="row">
                            <select id="productSubCategory" name="productSubCategory">
                                <option value="">Choose Category First</option>
                            </select>
                        </div>

                        <div class="row">
                            <select id="productBrand" name="productBrand">
                                <option value="">Select Brand</option>
                                <?php foreach($brands as $brand): ?>
                                <option value="<?php echo $brand['id']; ?>"><?php echo $brand['name']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="price-section">
                        <p class="current-price">Ksh <input type="text" name="currentPrice" placeholder="Current Price"></p>
                        <div class="old-price-wrapper">
                            <span class="original-price">Ksh <input type="text" name="originalPrice" placeholder="Original Price"></span>
                        </div>
                    </div>



                    <!-- Description -->
                    <textarea class="product-description" name="productDescription" placeholder="Product Description"></textarea>

                    <!-- Stock Progress -->
                    <div class="stock">
                        <!-- <div class="stock-bar">
                            <div class="stock-progress" style="width: 50%;"></div>
                        </div> -->
                        <p class="stock-text">Only <input type="number" name="productStock" placeholder="eg 5"> of <input type="number" name="totalStock" placeholder="eg 10"> left!</p>
                    </div>

                </div>
            </div>


            <!-- 🔑 Key Features -->
            <div class="featuresandSpecs">
                <div class="features-specs">
                    <h2>Key Features</h2>
                    <ul class="features" id="featuresList">
                        <li>
                            <input type="text" name="features[]" placeholder="Feature 1">
                            <button type="button" class="remove-feature">❌</button>
                        </li>
                    </ul>
                    <button type="button" id="addFeatureBtn" class="button">➕ Add Feature</button>
                </div>


                <!-- ⚙️ Specifications -->
                <div class="specifications">
                    <h2>Specifications</h2>
                    <table class="spec-table" id="specTable">
                        <tbody>
                            <tr>
                                <th><input type="text" name="specName[]" placeholder="Specification Name"></th>
                                <td><input type="text" name="specValue[]" placeholder="Specification Value"></td>
                                <td><button type="button" class="remove-spec">❌</button></td>
                            </tr>
                        </tbody>
                    </table>
                    <button type="button" id="addSpecBtn" class="button">➕ Add Specification</button>
                </div>

            </div>


            <button type="submit" id="addProductBtn" class="saveBtn button">Add Product</button>
        </form>
    </div>
</div>

<?php require_once "footer.php"; ?>