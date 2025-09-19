<?php 
    session_start();
    require_once '../utilities/helpers.php';
    isAdminLoggedIn();


    require_once "header.php";
    include '../db/db.php';
    require_once "../modals/category_modal.php";

    $categories = getAllCategories();

?>




<div class="wrapper">

    <!-- modal -->
    <div id="addorEditModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <h3>Add New Category</h3>
            <form action="../controllers/add_category_contr.php" method="post" id="categoryForm">
                <div class="select">
                    <label for="county">Category Name:</label>
                    <input type="text" name="categoryName" id="categoryName">
                </div>
    
                <p class="errorMessage categoryErrorMessage"></p>
                <a href="#" class="addorEditBtn button" onclick="addCategory(event)">Add New</a>
            </form>
        </div>
    </div>
    <!-- modal -->


    <?php require_once "sideNav.php"; ?>
    <div id="container">
        <h1 class="title">All Categories</h1>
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
                
                <?php if($categories && is_array($categories)): ?>
                    <?php foreach($categories as $category): ?>
                        <tr>
                            <td><?= $category['name']; ?></td>
                            <td><?= $category['slug']; ?></td>
                            <td class="actionTd">
                                <form action="../controllers/delete_category_contr.php" method="post" class="deleteCategoryForm">
                                    <input type="hidden" name="categoryId" value="<?= $category['id']; ?>">
                                    <button class="editBtn" type="button">Edit</button>
                                    <button type="submit" onclick="deleteCategory(event, this)" class="deleteBtn">Del</button>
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