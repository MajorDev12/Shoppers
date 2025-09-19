<?php
session_start();
require_once './utilities/helpers.php';
mustBeLoggedIn();

require_once 'header.php';
require_once 'topper.php';
require_once 'db/db.php';
require_once 'modals/products_modal.php';
require_once 'locationModal.php';
require_once 'modals/user_modal.php';

?>

<div id="payment">
    <div class="wrapper">
        <h2>Payment Processing</h2>
        <p>Please check your phone to complete the order...</p>
        <div class="spinner-border" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
    </div>
</div>