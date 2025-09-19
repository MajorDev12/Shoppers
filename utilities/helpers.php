<?php 


function generateSlug($string) {
    $slug = strtolower(trim($string));
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
    return rtrim($slug, '-');
}



function renderBreadcrumb($segments = []) {
    echo '<nav class="breadcrumb">';
    echo '<a href="index.php">Home</a>';

    foreach ($segments as $i => $segment) {
        echo '<span class="separator">/</span>';

        // Last item (active/current)
        if ($i === array_key_last($segments)) {
            echo '<span class="current">' . htmlspecialchars($segment['name']) . '</span>';
        } else {
            echo '<a href="' . htmlspecialchars($segment['url']) . '">' . htmlspecialchars($segment['name']) . '</a>';
        }
    }

    echo '</nav>';
}


function mustBeLoggedIn() {
    if (!isset($_SESSION['user_id'])) {
        $currentUrl = urlencode($_SERVER['REQUEST_URI']);
        header("Location: login.php?redirect={$currentUrl}");
        exit;
    }
}

function isAdminLoggedIn() {
    if (!isset($_SESSION['user_id'])) {
        $currentUrl = urlencode($_SERVER['REQUEST_URI']);
        header("Location: ../login.php?redirect={$currentUrl}");
        exit;
    }
}

function isUserLoggedIn() {
    return isset($_SESSION['user_id']);
}


function cleanString($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}