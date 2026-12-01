<?php

define('APP_NAME', 'Portal del Amor');
define('BASE_URL', 'https://' . $_SERVER['HTTP_HOST']);

define('ROOT_PATH', dirname(__DIR__, 2));           // raíz
define('APP_PATH', ROOT_PATH . '/app');             // carpeta app
define('PUBLIC_PATH', ROOT_PATH . '/public');       // carpeta public
define('STORAGE_PATH', ROOT_PATH . '/storage');     // carpeta storage
define('VIEWS_PATH', APP_PATH . '/views');          // carpeta de views
define('LAYOUTS_PATH', VIEWS_PATH . '/layouts');    // carpeta de layouts

define('WHATSAPP_PHONE', '+50497308133');
function getWhatsappUrl($serviceName = null) {
    $message = $serviceName
        ? "Hola maestro, estoy interesado en el servicio de \"" . $serviceName . "\". ¿Podría darme más información?"
        : "Hola maestro, quisiera hacer una consulta. ¿Podría darme más información?";
    return 'https://api.whatsapp.com/send?phone=' . ltrim(WHATSAPP_PHONE, '+') . '&text=' . rawurlencode($message);
}
