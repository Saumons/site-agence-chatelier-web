<?php
define('BASE_URL', '/');
define('SITE_URL', 'https://agence-chatelier-web.lpmiaw.univ-lr.fr');
require_once __DIR__ . '/vendor/autoload.php';
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();
