<?php
// Configuración de la base de datos
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'rifa_db');

// Configuración de la aplicación
define('APP_NAME', 'Rifa Solidaria');
define('PRECIO_BOLETO', 5.00); // Cada Bs. 5 = 1 boleto
define('UPLOAD_DIR', __DIR__ . '/../public/assets/uploads/');
define('MAX_UPLOAD_SIZE', 2 * 1024 * 1024); // 2MB

// Iniciar sesión con configuración segura (SOLO UNA VEZ)
if (session_status() === PHP_SESSION_NONE) {
    session_start([
        'cookie_lifetime' => 86400,
        'cookie_secure'   => false, // Cambiar a true si usas HTTPS
        'cookie_httponly' => true,
        'use_strict_mode' => true
    ]);
}

// Conexión a la base de datos
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de conexión a la base de datos: " . $e->getMessage());
}

// Funciones útiles
function sanitizeInput($data)
{
    return htmlspecialchars(strip_tags(trim($data)));
}

function redirect($url)
{
    header("Location: $url");
    exit;
}

// Verificar autenticación admin (para páginas de admin)
function requireAdminAuth()
{
    if (!isset($_SESSION['admin_logged_in'])) {
        redirect('../admin/login.php');
    }
}
