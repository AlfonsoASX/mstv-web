<?php
// Registro de rutas principales para la parte web.
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

switch ($uri) {
    case '/':
        require __DIR__ . '/../modules/auth/login.php';
        break;
    case '/dashboard-admin':
        require __DIR__ . '/../modules/admin/dashboard.php';
        break;
    case '/dashboard-supervisor':
        require __DIR__ . '/../modules/supervisor/dashboard.php';
        break;
    case '/portal-cliente':
        require __DIR__ . '/../modules/client/portal.php';
        break;
    default:
        http_response_code(404);
        echo 'Ruta no encontrada.';
}
