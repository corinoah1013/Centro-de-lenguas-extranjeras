<?php
/**
 * Archivo de configuración de ejemplo
 * Copiar este archivo a config.php y ajustar los valores
 */

// Configuración de la base de datos
define('DB_HOST', 'localhost');
define('DB_PORT', '5432');
define('DB_NAME', 'language_learning_platform');
define('DB_USER', 'tu_usuario');
define('DB_PASS', 'tu_contraseña');

// Configuración de la aplicación
define('APP_NAME', 'Centro de Lenguas Extranjeras');
define('APP_URL', 'http://localhost');
define('APP_VERSION', '1.0.0');

// Configuración de seguridad
define('SESSION_LIFETIME', 3600); // 1 hora en segundos
define('PASSWORD_MIN_LENGTH', 8);

// Zona horaria
date_default_timezone_set('America/Mexico_City');

// Configuración de errores (cambiar en producción)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Iniciar sesión
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
