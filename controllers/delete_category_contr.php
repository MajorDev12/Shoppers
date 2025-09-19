<?php

if($_SERVER["REQUEST_METHOD"] == "POST"){
    require_once "../db/db.php";
    require_once "../modals/category_modal.php";

    $categoryId = isset($_POST['categoryId']) ? (int) $_POST['categoryId'] : 0;


    $result = deleteCategory($categoryId);


    if($result){
        header("location: ../admin/categories.php?message=category deleted successfully");
    }else{
        header("location: ../admin/categories.php?message=something went wrong");
    }
}