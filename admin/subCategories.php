<?php 
    session_start();
    require_once '../utilities/helpers.php';
    isAdminLoggedIn();
    require_once "header.php";
    include '../db/db.php';
    require_once "../modals/subCategory_modal.php";
    require_once "../modals/category_modal.php";

    $subCategories = getAllSubcategories();
    $categories = getAllCategories();

?>

<div class="wrapper">
    
    <!-- modal -->
    <div id="addorEditModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <h3>Add New Sub Category</h3>
            <form action="../controllers/add_subcategory_contr.php" method="post" id="subCategoryForm">
                <div class="select">
                    <label for="county">Select Category:</label>
                    <select name="categoryId" id="categoryId">
                        <option value="">--select--</option>
                        <?php if($categories && is_array($categories)): ?>
                            <?php foreach($categories as $category): ?>
                                <option value="<?= $category['id']?>"><?= $category['name'] ?></option>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <option value="">No available Category</option>
                        <?php endif; ?>
                        
                    </select>
                </div>

                <div class="select">
                    <label for="county">Sub Category Name:</label>
                    <input type="text" name="subCategoryName" id="subCategoryName">
                </div>
    
                <p class="errorMessage subCategoryErrorMessage"></p>
                <a href="#" class="addorEditBtn button" onclick="addSubCategory(event)">Add New</a>
            </form>
        </div>
    </div>
    <!-- modal -->


    <?php require_once "sideNav.php"; ?>
    <div id="container">
        <h1 class="title">All Sub Categories</h1>
        <button class="addBtn button" onclick="showModal(event)">Add New</button>
        
        <table class="table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Slug</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                
                <?php if($subCategories && is_array($subCategories)): ?>
                    <?php foreach($subCategories as $subCategory): ?>
                        <tr>
                            <td><?= $subCategory['name']; ?></td>
                            <td><?= $subCategory['slug']; ?></td>
                            <td class="actionTd">
                                <button class="editBtn">Edit</button>
                                <button class="deleteBtn">Del</button>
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