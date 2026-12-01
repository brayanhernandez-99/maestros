<?php

if (($_SERVER['REDIRECT_STATUS'] ?? '') === '403') {
    http_response_code(403);
    require LAYOUTS_PATH . '/error.php';
    exit;
}

$uri = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');

switch ($uri) {
    case '':
    case 'index.php':
        require VIEWS_PATH . '/home.php';
        break;

    case 'privacidad':
        require VIEWS_PATH . '/privacy.php';
        break;

    default:
        http_response_code(404);
        require LAYOUTS_PATH . '/error.php';
        break;
}
