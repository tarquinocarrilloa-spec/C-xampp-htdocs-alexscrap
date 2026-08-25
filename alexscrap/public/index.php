<?php
error_reporting(E_ALL);
ini_set('display_errors', 0);     // Ocultar en producción

session_start();

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../core/Router.php';

$router = new Router();
$router->run();
