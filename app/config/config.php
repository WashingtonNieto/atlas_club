<?php


// Configuración general de Atlas Performance Club
define('APP_NAME', 'Atlas Performance Club');
define('APP_VERSION', '1.0.0');


// // entorno local
// // Ajusta esta URL si cambias el nombre de la carpeta en XAMPP o el dominio en Hostinger
// define('BASE_URL', 'http://localhost/atlas_club/public');

// Rutas del sistema de archivos

define('BASE_URL', 'https://atlas.washingtonnietoweb.com');

define('ROOT_PATH', dirname(__DIR__, 2));
define('APP_PATH', ROOT_PATH . '/app');
define('PUBLIC_PATH', ROOT_PATH . '/public');
define('UPLOAD_PATH', PUBLIC_PATH . '/uploads');


// Configuración de Base de Datos (Local XAMPP por defecto)
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'atlas_performance_club');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');



// // entorno remoto
// // Reemplaza por tu dominio o subdominio real (con HTTPS y SIN barra al final)
// // O si lo subes en una subcarpeta, por ejemplo:
// // define('BASE_URL', 'https://tudominio.com/atlas_club');

// // Credenciales de MySQL de Hostinger
// define('DB_HOST', 'localhost');
// define('DB_NAME', 'u599531740_atlas');
// define('DB_USER', 'u599531740_admin_atlas');
// define('DB_PASS', 'EileenRodriguez2018*');
// define('DB_CHARSET', 'utf8mb4');

// Producción: ocultar errores en pantalla y registrarlos en log
ini_set('display_errors', '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);

// Zona horaria
date_default_timezone_set('America/Bogota');

// Manejo de errores (desactivar display_errors en producción)
ini_set('display_errors', '1');
error_reporting(E_ALL);
