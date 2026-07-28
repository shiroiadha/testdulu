<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') { http_response_code(200); exit(); }

require_once __DIR__ . '/controllers/IkmController.php';
$controller = new backend\controllers\IkmController();

$r = $_GET['r'] ?? 'ikm/index';
$route = explode('/', $r);
$actionId = $route[1] ?? 'index';
$actionName = 'action' . ucfirst($actionId);

if (method_exists($controller, $actionName)) {
    $controller->$actionName();
} else {
    $controller->actionIndex();
}