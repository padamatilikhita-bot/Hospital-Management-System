<?php
// config.php - Database configuration

// Database configuration for XAMPP
define('DB_HOST', 'localhost');
define('DB_USER', 'root');      // Default XAMPP username
define('DB_PASS', '');          // Default XAMPP password (empty)
define('DB_NAME', 'medicore_hms');

// Create connection
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set charset to UTF-8
mysqli_set_charset($conn, "utf8mb4");

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Site configuration
define('SITE_NAME', 'MediCore Hospital Management System');
define('SITE_URL', 'http://localhost/medicore');

// Function to sanitize input data
function sanitize($data) {
    global $conn;
    return mysqli_real_escape_string($conn, htmlspecialchars(trim($data)));
}

// Function to redirect
function redirect($url) {
    header("Location: $url");
    exit();
}

// Function to check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Function to check user role
function hasRole($role) {
    return (isset($_SESSION['user_type']) && $_SESSION['user_type'] == $role);
}

// Function to generate unique IDs
function generateUniqueId($prefix) {
    return $prefix . '-' . date('Ymd') . '-' . rand(1000, 9999);
}

// Function to display messages
function displayMessage($message, $type = 'success') {
    $alert_class = ($type == 'success') ? 'alert-success' : 'alert-danger';
    return "<div class='alert $alert_class alert-dismissible fade show' role='alert'>
            $message
            <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
        </div>";
}
?>