<?php
/**
 * Database Configuration File
 * Smart Waste Management System
 * 
 * This file contains all database connection settings and helper functions
 */

// ============================================
// DATABASE CONFIGURATION
// ============================================

// Database credentials
define('DB_HOST', 'localhost');      // Database host (usually localhost)
define('DB_USER', 'root');           // Database username
define('DB_PASS', '');               // Database password (empty for XAMPP/WAMP default)
define('DB_NAME', 'smart_waste_db'); // Database name

// ============================================
// CREATE DATABASE CONNECTION
// ============================================

// Create connection using MySQLi
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if (!$conn) {
    // If connection fails, try to create database
    $conn_temp = mysqli_connect(DB_HOST, DB_USER, DB_PASS);
    
    if (!$conn_temp) {
        die("Connection failed: " . mysqli_connect_error());
    }
    
    // Create database if it doesn't exist
    $sql = "CREATE DATABASE IF NOT EXISTS " . DB_NAME;
    if (mysqli_query($conn_temp, $sql)) {
        // Database created successfully, reconnect
        $conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if (!$conn) {
            die("Connection failed: " . mysqli_connect_error());
        }
    } else {
        die("Error creating database: " . mysqli_error($conn_temp));
    }
    mysqli_close($conn_temp);
}

// Set charset to UTF-8 for proper character encoding
mysqli_set_charset($conn, "utf8mb4");

// ============================================
// SESSION MANAGEMENT
// ============================================

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ============================================
// HELPER FUNCTIONS
// ============================================

/**
 * Check if user is logged in
 * @return bool True if user is logged in, false otherwise
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

/**
 * Require user to be logged in, redirect to login page if not
 */
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit();
    }
}

/**
 * Require admin user, redirect if not admin
 */
function requireAdmin() {
    requireLogin();
    if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
        header('Location: index.php');
        exit();
    }
}

/**
 * Get user data by user ID
 * @param int $user_id User ID
 * @return array|null User data array or null if not found
 */
function getUserData($user_id) {
    global $conn;
    $user_id = mysqli_real_escape_string($conn, $user_id);
    $query = "SELECT * FROM users WHERE id = '$user_id'";
    $result = mysqli_query($conn, $query);
    return mysqli_fetch_assoc($result);
}

/**
 * Get all waste categories
 * @return array Array of waste categories
 */
function getWasteCategories() {
    global $conn;
    $query = "SELECT * FROM waste_categories ORDER BY category_name";
    $result = mysqli_query($conn, $query);
    $categories = [];
    while($row = mysqli_fetch_assoc($result)) {
        $categories[] = $row;
    }
    return $categories;
}

/**
 * Get waste category by ID
 * @param int $category_id Category ID
 * @return array|null Category data or null if not found
 */
function getWasteCategory($category_id) {
    global $conn;
    $category_id = mysqli_real_escape_string($conn, $category_id);
    $query = "SELECT * FROM waste_categories WHERE id = '$category_id'";
    $result = mysqli_query($conn, $query);
    return mysqli_fetch_assoc($result);
}

/**
 * Get waste items by category
 * @param int $category_id Category ID
 * @return array Array of waste items
 */
function getWasteItemsByCategory($category_id) {
    global $conn;
    $category_id = mysqli_real_escape_string($conn, $category_id);
    $query = "SELECT * FROM waste_items WHERE category_id = '$category_id' ORDER BY item_name";
    $result = mysqli_query($conn, $query);
    $items = [];
    while($row = mysqli_fetch_assoc($result)) {
        $items[] = $row;
    }
    return $items;
}

/**
 * Search waste items by keyword
 * @param string $keyword Search keyword
 * @return array Array of matching waste items
 */
function searchWasteItems($keyword) {
    global $conn;
    $keyword = mysqli_real_escape_string($conn, $keyword);
    $query = "SELECT wi.*, wc.category_name 
              FROM waste_items wi 
              JOIN waste_categories wc ON wi.category_id = wc.id 
              WHERE wi.item_name LIKE '%$keyword%' 
              ORDER BY wi.item_name";
    $result = mysqli_query($conn, $query);
    $items = [];
    while($row = mysqli_fetch_assoc($result)) {
        $items[] = $row;
    }
    return $items;
}

/**
 * Get user recycling statistics
 * @param int $user_id User ID
 * @return array User statistics
 */
function getUserStats($user_id) {
    global $conn;
    $user_id = mysqli_real_escape_string($conn, $user_id);
    $query = "SELECT 
                COALESCE(SUM(weight_kg), 0) as total_recycled,
                COALESCE(SUM(co2_saved), 0) as total_co2_saved,
                COALESCE(SUM(points_earned), 0) as total_points,
                COUNT(*) as total_pickups
              FROM recycling_stats 
              WHERE user_id = '$user_id'";
    $result = mysqli_query($conn, $query);
    return mysqli_fetch_assoc($result);
}

/**
 * Get user pickup requests
 * @param int $user_id User ID
 * @param int $limit Number of records to return (default 10)
 * @return array Array of pickup requests
 */
function getUserPickups($user_id, $limit = 10) {
    global $conn;
    $user_id = mysqli_real_escape_string($conn, $user_id);
    $limit = intval($limit);
    $query = "SELECT pr.*, wc.category_name, wc.color_code 
              FROM pickup_requests pr 
              JOIN waste_categories wc ON pr.waste_category_id = wc.id 
              WHERE pr.user_id = '$user_id' 
              ORDER BY pr.created_at DESC 
              LIMIT $limit";
    $result = mysqli_query($conn, $query);
    $pickups = [];
    while($row = mysqli_fetch_assoc($result)) {
        $pickups[] = $row;
    }
    return $pickups;
}

/**
 * Get upcoming pickups for a user
 * @param int $user_id User ID
 * @return array Array of upcoming pickups
 */
function getUpcomingPickups($user_id) {
    global $conn;
    $user_id = mysqli_real_escape_string($conn, $user_id);
    $query = "SELECT pr.*, wc.category_name, wc.color_code 
              FROM pickup_requests pr 
              JOIN waste_categories wc ON pr.waste_category_id = wc.id 
              WHERE pr.user_id = '$user_id' 
                AND pr.pickup_date >= CURDATE() 
                AND pr.status != 'cancelled'
              ORDER BY pr.pickup_date ASC 
              LIMIT 5";
    $result = mysqli_query($conn, $query);
    $pickups = [];
    while($row = mysqli_fetch_assoc($result)) {
        $pickups[] = $row;
    }
    return $pickups;
}

/**
 * Add a pickup request
 * @param int $user_id User ID
 * @param int $category_id Waste category ID
 * @param string $pickup_date Pickup date (YYYY-MM-DD)
 * @param string $pickup_time Pickup time (HH:MM:SS)
 * @param string $address Pickup address
 * @param float $weight_estimate Estimated weight in kg
 * @param string $special_instructions Special instructions (optional)
 * @return bool True on success, false on failure
 */
function addPickupRequest($user_id, $category_id, $pickup_date, $pickup_time, $address, $weight_estimate, $special_instructions = '') {
    global $conn;
    
    $user_id = mysqli_real_escape_string($conn, $user_id);
    $category_id = mysqli_real_escape_string($conn, $category_id);
    $pickup_date = mysqli_real_escape_string($conn, $pickup_date);
    $pickup_time = mysqli_real_escape_string($conn, $pickup_time);
    $address = mysqli_real_escape_string($conn, $address);
    $weight_estimate = floatval($weight_estimate);
    $special_instructions = mysqli_real_escape_string($conn, $special_instructions);
    
    $query = "INSERT INTO pickup_requests (user_id, waste_category_id, pickup_date, pickup_time, address, weight_estimate, special_instructions, status) 
              VALUES ('$user_id', '$category_id', '$pickup_date', '$pickup_time', '$address', '$weight_estimate', '$special_instructions', 'pending')";
    
    if (mysqli_query($conn, $query)) {
        // Log the activity
        logUserActivity($user_id, 'pickup_request');
        return true;
    }
    return false;
}

/**
 * Add recycling statistics
 * @param int $user_id User ID
 * @param int $category_id Waste category ID
 * @param float $weight_kg Weight in kg
 * @param float $co2_saved CO2 saved in kg
 * @param int $points_earned Points earned
 * @return bool True on success, false on failure
 */
function addRecyclingStat($user_id, $category_id, $weight_kg, $co2_saved, $points_earned) {
    global $conn;
    
    $user_id = mysqli_real_escape_string($conn, $user_id);
    $category_id = mysqli_real_escape_string($conn, $category_id);
    $weight_kg = floatval($weight_kg);
    $co2_saved = floatval($co2_saved);
    $points_earned = intval($points_earned);
    
    $query = "INSERT INTO recycling_stats (user_id, waste_category_id, weight_kg, date_collected, co2_saved, points_earned) 
              VALUES ('$user_id', '$category_id', '$weight_kg', CURDATE(), '$co2_saved', '$points_earned')";
    
    if (mysqli_query($conn, $query)) {
        // Update user's reward points
        $update_query = "UPDATE users SET reward_points = reward_points + $points_earned WHERE id = '$user_id'";
        mysqli_query($conn, $update_query);
        
        // Log the activity
        logUserActivity($user_id, 'recycling');
        return true;
    }
    return false;
}

/**
 * Log user activity
 * @param int $user_id User ID
 * @param string $action Action performed
 */
function logUserActivity($user_id, $action) {
    global $conn;
    
    $user_id = mysqli_real_escape_string($conn, $user_id);
    $action = mysqli_real_escape_string($conn, $action);
    $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
    
    $query = "INSERT INTO user_logs (user_id, action, ip_address, user_agent) 
              VALUES ('$user_id', '$action', '$ip', '$user_agent')";
    mysqli_query($conn, $query);
}

/**
 * Get all contact messages (for admin)
 * @param string $status Filter by status (optional)
 * @return array Array of contact messages
 */
function getContactMessages($status = null) {
    global $conn;
    
    $query = "SELECT * FROM contact_messages";
    if ($status) {
        $status = mysqli_real_escape_string($conn, $status);
        $query .= " WHERE status = '$status'";
    }
    $query .= " ORDER BY created_at DESC";
    
    $result = mysqli_query($conn, $query);
    $messages = [];
    while($row = mysqli_fetch_assoc($result)) {
        $messages[] = $row;
    }
    return $messages;
}

/**
 * Update contact message status
 * @param int $message_id Message ID
 * @param string $status New status
 * @return bool True on success, false on failure
 */
function updateContactMessageStatus($message_id, $status) {
    global $conn;
    
    $message_id = mysqli_real_escape_string($conn, $message_id);
    $status = mysqli_real_escape_string($conn, $status);
    
    $query = "UPDATE contact_messages SET status = '$status' WHERE id = '$message_id'";
    return mysqli_query($conn, $query);
}

/**
 * Get total number of unread contact messages
 * @return int Number of unread messages
 */
function getUnreadMessageCount() {
    global $conn;
    $query = "SELECT COUNT(*) as count FROM contact_messages WHERE status = 'unread'";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    return $row['count'];
}

/**
 * Get dashboard statistics
 * @return array Dashboard statistics
 */
function getDashboardStats() {
    global $conn;
    
    $stats = [];
    
    // Total users
    $query = "SELECT COUNT(*) as count FROM users WHERE user_type = 'resident'";
    $result = mysqli_query($conn, $query);
    $stats['total_users'] = mysqli_fetch_assoc($result)['count'];
    
    // Total recycled
    $query = "SELECT COALESCE(SUM(weight_kg), 0) as total FROM recycling_stats";
    $result = mysqli_query($conn, $query);
    $stats['total_recycled'] = mysqli_fetch_assoc($result)['total'];
    
    // Total pickups
    $query = "SELECT COUNT(*) as count FROM pickup_requests WHERE status = 'completed'";
    $result = mysqli_query($conn, $query);
    $stats['total_pickups'] = mysqli_fetch_assoc($result)['count'];
    
    // Pending pickups
    $query = "SELECT COUNT(*) as count FROM pickup_requests WHERE status = 'pending'";
    $result = mysqli_query($conn, $query);
    $stats['pending_pickups'] = mysqli_fetch_assoc($result)['count'];
    
    // Total CO2 saved
    $query = "SELECT COALESCE(SUM(co2_saved), 0) as total FROM recycling_stats";
    $result = mysqli_query($conn, $query);
    $stats['total_co2_saved'] = mysqli_fetch_assoc($result)['total'];
    
    return $stats;
}

/**
 * Sanitize input data
 * @param string $data Input data
 * @return string Sanitized data
 */
function sanitizeInput($data) {
    global $conn;
    return mysqli_real_escape_string($conn, htmlspecialchars(strip_tags(trim($data))));
}

/**
 * Generate a random token
 * @param int $length Token length
 * @return string Random token
 */
function generateToken($length = 32) {
    return bin2hex(random_bytes($length));
}

// ============================================
// ERROR HANDLING
// ============================================

// Set error reporting for development (disable in production)
if (defined('ENVIRONMENT') && ENVIRONMENT === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Custom error handler
function customErrorHandler($errno, $errstr, $errfile, $errline) {
    $error_log = date('Y-m-d H:i:s') . " - Error: $errstr in $errfile on line $errline\n";
    error_log($error_log, 3, __DIR__ . '/../logs/error.log');
    
    if (defined('ENVIRONMENT') && ENVIRONMENT === 'development') {
        echo "<div class='alert error'>Error: $errstr in $errfile on line $errline</div>";
    }
    return true;
}

// Set custom error handler
set_error_handler('customErrorHandler');

// ============================================
// DATABASE CONNECTION CLOSE FUNCTION
// ============================================

/**
 * Close database connection
 */
function closeConnection() {
    global $conn;
    if ($conn) {
        mysqli_close($conn);
    }
}

// Register shutdown function to close connection
register_shutdown_function('closeConnection');

?>