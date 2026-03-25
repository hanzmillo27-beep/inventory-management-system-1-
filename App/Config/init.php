<?php


$host = $_SERVER['HTTP_HOST'];
$script = dirname($_SERVER['SCRIPT_NAME']);
define('BASE_URL', 'http://' . $host . str_replace('public', '', $script));

define('ROOT_PATH', dirname(__DIR__) . DIRECTORY_SEPARATOR);
define('APP_PATH', ROOT_PATH);

// image upload path
define('UPLOAD_PATH', $_SERVER['DOCUMENT_ROOT'] . '/inventory_management_system/public/uploads/products/');
define('APP_NAME', 'Inventory Management System');
