<?php
define('BASE_URL', '/');
define('SITE_URL', 'http://localhost');
require_once __DIR__ . '/vendor/autoload.php';
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();
