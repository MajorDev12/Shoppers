<?php
require_once '../db/db.php';
require_once '../modals/subCategory_modal.php';

if (isset($_GET['category_id'])) {
    $categoryId = intval($_GET['category_id']);
    $subCategories = getSubcategoriesByCategoryId($categoryId);

    header('Content-Type: application/json');
    echo json_encode($subCategories);
}
?>
