<?php

if($_SERVER["REQUEST_METHOD"] == "POST"){
    require_once "../db/db.php";
    require_once "../modals/subCategory_modal.php";
    require_once "../utilities/helpers.php";

    $category_id = $_POST["categoryId"];
    $subCategoryName = $_POST["subCategoryName"];

    if(!$subCategoryName || !$category_id){
        exit();
    }

    $added = createSubcategory($subCategoryName, $category_id);

    if($added === true){
        header("location: ../admin/subCategories.php?message=successfully added");
    }else{
        header("location: ../admin/subCategories.php?message=Something went wrong");
    }


}