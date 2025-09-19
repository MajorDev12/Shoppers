<?php
function handleImageUploads($mainImage, $thumbnails) {
    $uploadDir = dirname(__DIR__) . "/images/products/";
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $maxSize = 5 * 1024 * 1024; // 5MB limit

    $uploadedImages = [
        'main' => null,
        'thumbnails' => []
    ];

    // --- Handle Main Image ---
    if ($mainImage && $mainImage['error'] === UPLOAD_ERR_OK) {
        if (!in_array($mainImage['type'], $allowedTypes)) {
            throw new Exception("Main image must be JPG, PNG, GIF, or WEBP.");
        }
        if ($mainImage['size'] > $maxSize) {
            throw new Exception("Main image is too large (max 5MB).");
        }

        $ext = pathinfo($mainImage['name'], PATHINFO_EXTENSION);
        $newName = uniqid("main_", true) . "." . $ext;
        $destination = $uploadDir . $newName;

        if (!move_uploaded_file($mainImage['tmp_name'], $destination)) {
            throw new Exception("Failed to upload main image.");
        }

        $uploadedImages['main'] = "" . $newName;
    }

    // --- Handle Thumbnails ---
    if (!empty($thumbnails['name'][0])) {
        foreach ($thumbnails['name'] as $index => $name) {
            if ($thumbnails['error'][$index] === UPLOAD_ERR_OK) {
                if (!in_array($thumbnails['type'][$index], $allowedTypes)) {
                    continue; // skip invalid type
                }
                if ($thumbnails['size'][$index] > $maxSize) {
                    continue; // skip too large
                }

                $ext = pathinfo($name, PATHINFO_EXTENSION);
                $newName = uniqid("thumb_", true) . "." . $ext;
                $destination = $uploadDir . $newName;

                if (move_uploaded_file($thumbnails['tmp_name'][$index], $destination)) {
                    $uploadedImages['thumbnails'][] = "" . $newName;
                }
            }
        }
    }

    return $uploadedImages;
}
?>
