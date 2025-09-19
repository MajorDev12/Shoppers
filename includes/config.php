<?php
// db configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'shoppers');
define('DB_USER', 'root');
define('DB_PASS', '');

define('BASE_URL', 'https://localHost/Shoppers/');

// payment gateway credentials
define('MPESA_CONSUMER_KEY', 'HTwAJAzwTJP3LSdUygWb5eTFeSgGqfsxbbqtQVIwYQZ0QHvI');
define('MPESA_CONSUMER_SECRET', 'uH28B8QYJQlthjxvg0DOuwbOar0PAX7xPAKtyqerPrCHAaiAopUbaH5fOYRdl7r5');
define('MPESA_SHORT_CODE', '174379');
define('MPESA_PASSKEY', 'bfb279f9aa9bdbcf158e97dd71a467cd2e0c893059b10f78e6b72ada1ed2c919');
define('MPESA_CALLBACK_URL', 'https://yourdomain.com/callback.php');
define('CURRENCY', 'Ksh');

// Other configurations
error_reporting(E_ALL);
ini_set('display_errors', 1);
date_default_timezone_set('Africa/Nairobi');