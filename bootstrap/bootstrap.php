<?php
/**
 * Bootstrap file for Gestão de Compras PHP - Nova Versão
 * 
 * This file serves as the central entry point and initializer for the application.
 * It sets up error handling, starts the session, configures the database connection,
 * provides autoloading for classes, and initializes the application environment.
 */

// Define application root path
define('APP_ROOT', dirname(__DIR__) . '/');

// Configure error reporting (development mode)
if (PHP_SAPI === 'cli') {
    error_reporting(E_ALL);
} else {
    error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_NOTICE);
}

// Set default timezone
date_default_timezone_set('Europe/Lisbon');

// Start session
session_name('gestaocompra');
session_start();

// Database configuration
$dbHost = 'localhost';
$dbName = 'gestaocompra';
$dbUser = 'root';
$dbPass = '';

// Create database connection using mysqli
try {
    $pdo = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
    
    if ($pdo->connect_error) {
        die("Connection failed: " . $pdo->connect_error);
    }
    
    // Set character set to UTF-8
    $pdo->set_charset("utf8mb4");
    
    // Store connection in global state for access across the application
    // (Existing project uses $conexao variable, maintaining compatibility)
    global $conexao;
    $conexao = $pdo;
    
} catch (Exception $e) {
    error_log("Database connection error: " . $e->getMessage());
    die("Database connection failed.");
}

// Autoload classes from model and controller directories
spl_autoload_register(function ($class_name) {
    $prefixes = [
        'model\\' => APP_ROOT . 'model/',
        'controller\\' => APP_ROOT . 'controller/',
    ];
    
    foreach ($prefixes as $prefix => $base_dir) {
        $len = strlen($prefix);
        if (strncmp($prefix, $class_name, $len) === 0) {
            $relative_class = substr($class_name, $len);
            $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
            
            if (file_exists($file)) {
                require $file;
                return;
            }
        }
    }
});

// Register common functions and classes
include_once APP_ROOT . 'controller/controllerLogin.php';

// Application initialization
// The Sessao object is already instantiated in controllerLogin.php
// Additional initialization can be added here

// ---------------------------------------------------------------------------
// ROUTING SETUP
// ---------------------------------------------------------------------------

// Determine the current controller and action from the URL
// Simple routing: index.php?controller=action or just ?controller=action

// Remove query string from PATH_INFO for cleaner URLs
$request_uri = $_SERVER['REQUEST_URI'] ?? '/';
$url = parse_url($request_uri, PHP_URL_PATH);
$url = rtrim($url, '/');

// Default route
$controller = 'login';
$action = 'index';

// Parse URL if there are segments
$url_parts = explode('/', trim($url, '/'));
if (!empty($url_parts[0])) {
    $controller = strtolower($url_parts[0]);
    array_shift($url_parts);
}

if (!empty($url_parts[0])) {
    $action = strtolower($url_parts[0]);
}

// Security: whitelist allowed controllers and actions
$allowed_controllers = [
    'login', 'dashboard', 'produto', 'fornecedor', 'cliente', 
    'compra', 'provincia', 'continente', 'distrito', 'localidade',
    'pais', 'bairro', 'posto', 'caixa', 'utilizador'
];

$allowed_actions = ['index', 'listar', 'cadastrar', 'alterar', 'excluir', 'details'];

// Validate controller
if (!in_array($controller, $allowed_controllers)) {
    $controller = 'login';
}

// Validate action
if (!in_array($action, $allowed_actions)) {
    $action = 'index';
}

// Load the controller and call the action
$controller_file = APP_ROOT . 'controller/' . $controller . 'Controller.php';

if (file_exists($controller_file)) {
    require $controller_file;
    
    $controller_obj = new $controller . 'Controller';
    
    // Check if the method exists on the controller
    if (method_exists($controller_obj, $action)) {
        // Verify permissions if user is logged in
        global $sessao;
        if (isset($sessao) && $sessao->esta_logado() && $controller !== 'login') {
            // Permission check - can be customized per controller/action
            // exigirPermissao would be called within the controller method if needed
        }
        
        // Execute the action
        $controller_obj->$action();
    } else {
        // Action not found, show 404-like response
        header("HTTP/1.0 404 Not Found");
        echo "Action '$action' not found in controller '$controller'.";
    }
} else {
    // Controller file not found
    header("HTTP/1.0 404 Not Found");
    echo "Controller '$controller' not found.";
}

// ---------------------------------------------------------------------------
// LOG APPLICATION EVENT (optional)
// ---------------------------------------------------------------------------
// Uncomment to enable logging
// $logModel = new LogModel();
// $logModel->registrar('bootstrap', 'Application initialized', 'info');

echo "\n";
echo "========================================================\n";
echo "  Gestão de Compras - PHP Nova Versão\n";
echo "========================================================\n";
echo "  Bootstrapped at: " . date('Y-m-d H:i:s') . "\n";
echo "  Database: $dbName on $dbHost\n";
echo "  Session: " . session_id() . "\n";
echo "  User: " . (isset($sessao) && $sessao->esta_logado() ? $sessao->email : 'not logged in') . "\n";
echo "========================================================\n";