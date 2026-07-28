<?php
// Simple Front Controller Routing
$r = $_GET['r'] ?? 'site/index';
$route = explode('/', $r);
$controllerId = $route[0] ?? 'site';
$actionId = $route[1] ?? 'index';

if ($controllerId === 'site') {
    require_once __DIR__ . '/controllers/SiteController.php';
    $controller = new frontend\controllers\SiteController();
    $actionName = 'action' . ucfirst($actionId);
    if (method_exists($controller, $actionName)) {
        $controller->$actionName();
    } else {
        http_response_code(404);
        echo "404 Page Not Found";
    }
}