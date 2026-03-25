<?php
require_once __DIR__ . '/../vendor/autoload.php';

session_start();

// Load application bootstrap
require_once dirname(__DIR__) . '/App/Core/bootstrap.php';

use App\Core\Router;

new Router();

