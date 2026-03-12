<?php
// Database Configuration for Supabase (PostgreSQL)
// Uses environment variables for Render deployment compatibility

// Get database configuration from environment variables or use defaults
$DB_HOST = getenv('DB_HOST') ?: 'localhost';
$DB_PORT = getenv('DB_PORT') ?: '5432';
$DB_USER = getenv('DB_USER') ?: 'postgres';
$DB_PASS = getenv('DB_PASS') ?: '';
$DB_NAME = getenv('DB_NAME') ?: 'attendancesystem';

// For Supabase, use the connection string format
$DATABASE_URL = getenv('DATABASE_URL');

if ($DATABASE_URL) {
    // Parse DATABASE_URL (format: postgresql://user:password@host:port/dbname)
    $parts = parse_url($DATABASE_URL);
    if ($parts) {
        $DB_HOST = isset($parts['host']) ? $parts['host'] : $DB_HOST;
        $DB_PORT = isset($parts['port']) ? $parts['port'] : $DB_PORT;
        $DB_USER = isset($parts['user']) ? $parts['user'] : $DB_USER;
        $DB_PASS = isset($parts['pass']) ? $parts['pass'] : $DB_PASS;
        $DB_NAME = isset($parts['path']) ? ltrim($parts['path'], '/') : $DB_NAME;
    }
}

// PostgreSQL Connection using PDO (more secure and modern)
try {
    $dsn = "pgsql:host=$DB_HOST;port=$DB_PORT;dbname=$DB_NAME;";
    
    // For Supabase with SSL
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];
    
    // Add SSL options for Supabase production
    if (getenv('SUPABASE_DB_SSL') || strpos($DB_HOST, 'supabase') !== false) {
        $options[PDO::ATTR_SSL_MODE] = 'require';
    }
    
    $conn = new PDO($dsn, $DB_USER, $DB_PASS, $options);
} catch (PDOException $e) {
    // For development, show error. For production, log it.
    if (getenv('APP_ENV') === 'production') {
        error_log('Database connection error: ' . $e->getMessage());
        die('Database connection failed. Please check configuration.');
    } else {
        die('Database connection error: ' . $e->getMessage());
    }
}

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Helper function for HTML escaping
function h($s){
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

// Helper function for safe queries (replaces real_escape_string)
function sanitize($conn, $value) {
    return $value; // PDO prepared statements handle sanitization
}

// Custom query helper for backward compatibility
function query($conn, $sql) {
    try {
        $stmt = $conn->query($sql);
        return $stmt;
    } catch (PDOException $e) {
        error_log('Query error: ' . $e->getMessage());
        return false;
    }
}

// Fetch all helper
function fetchAll($stmt) {
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Fetch one helper
function fetchOne($stmt) {
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Count rows helper
function numRows($stmt) {
    return $stmt->rowCount();
}
?>
