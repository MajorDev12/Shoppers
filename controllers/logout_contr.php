<?php

    session_start();

// unset user_id
    unset($_SESSION['user_id']);
    unset($_SESSION['user_name']);

    // Redirect to the homepage or login page
    header("Location: ../index.php");
    exit;
