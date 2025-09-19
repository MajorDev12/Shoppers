<?php

if($_SERVER["REQUEST_METHOD"] == "POST"){
    require_once "../db/db.php";
    require_once "../modals/category_modal.php";
    require_once "../utilities/helpers.php";

    $categoryName = $_POST["categoryName"];

    if(!$categoryName){
        exit();
    }

    $added = createCategory($categoryName);

    if($added === true){
        header("location: ../admin/categories.php?message=successfully added");
    }else{
        header("location: ../admin/categories.php?message=Something went wrong");
    }


}