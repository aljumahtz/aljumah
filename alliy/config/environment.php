<?php
/**
 * Environment Configuration
 * Works on ANY device/network
 */

// Detect current base URL dynamically
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
$host = $_SERVER['HTTP_HOST'];
$request_uri = $_SERVER['REQUEST_URI'];

// Get the base directory (usually /alliy/)
$base_dir = dirname(dirname($request_uri));
if ($base_dir === '/' || $base_dir === '\\') {
    $base_dir = '/alliy';
}

// Define BASE_URL for all internal links
define('BASE_URL', $protocol . $host . $base_dir);

// Alternative: Define SITE_ROOT for includes
define('SITE_ROOT', dirname(dirname(__FILE__)));

// Database configuration (supports different hosts)
$db_config = array(
    'host' => 'localhost',      // Change if database on different machine
    'user' => 'root',           // Database user
    'password' => '',           // Database password (empty for XAMPP)
    'database' => 'aljumahtz_school',
    'charset' => 'utf8mb4'
);

// Override with environment variables if available (for production)
if (getenv('DB_HOST')) {
    $db_config['host'] = getenv('DB_HOST');
}
if (getenv('DB_USER')) {
    $db_config['user'] = getenv('DB_USER');
}
if (getenv('DB_PASSWORD')) {
    $db_config['password'] = getenv('DB_PASSWORD');
}
if (getenv('DB_NAME')) {
    $db_config['database'] = getenv('DB_NAME');
}

/**
 * Helper function to generate URLs dynamically
 * Usage: echo url('user/login.php');
 */
function url($path = '') {
    return BASE_URL . '/' . ltrim($path, '/');
}

/**
 * Helper function to include files
 * Usage: require_once component('header.php');
 */
function component($file) {
    return SITE_ROOT . '/includes/' . $file;
}

/**
 * Helper function for asset paths
 * Usage: <link rel="stylesheet" href="<?php echo asset('css/style.css'); ?>">
 */
function asset($file) {
    return url($file);
}

?>
