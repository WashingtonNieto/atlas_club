<?php
// Configuración general de Atlas Performance Club
define('APP_NAME', 'Atlas Performance Club');
define('APP_VERSION', '1.0.0');

// Ajusta esta URL si cambias el nombre de la carpeta en XAMPP o el dominio en Hostinger
define('BASE_URL', 'http://localhost/atlas_club/public');

// Rutas del sistema de archivos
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

// Zona horaria
date_default_timezone_set('America/Bogota');

// Manejo de errores (desactivar display_errors en producción)
ini_set('display_errors', '1');
error_reporting(E_ALL);
