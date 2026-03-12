<?php
/**
 * Database Connection Test Script
 * Run this file to verify your Supabase/PostgreSQL connection is working
 * Access: http://localhost:8000/test_connection.php
 */

require 'config.php';

echo "<!doctype html><html><head><title>Connection Test</title>";
echo "<style>body{font-family:Arial;padding:40px;max-width:800px;margin:0 auto;}";
echo ".success{color:green;background:#e8f5e9;padding:15px;border-radius:5px;margin:10px 0;}";
echo ".error{color:red;background:#ffebee;padding:15px;border-radius:5px;margin:10px 0;}";
echo "h1{color:#1e5a9f;}table{width:100%;border-collapse:collapse;margin:20px 0;}";
echo "th,td{padding:10px;border:1px solid #ddd;text-align:left;}th{background:#1e5a9f;color:white;}</style>";
echo "</head><body>";

echo "<h1>🚀 Thika Technical Training Institute</h1>";
echo "<h2>Attendance System - Connection Test</h2>";

// Test 1: Database Connection
echo "<h3>Test 1: Database Connection</h3>";
try {
    if ($conn) {
        echo "<div class='success'>✅ Database connection successful!</div>";
    } else {
        echo "<div class='error'>❌ Database connection failed!</div>";
        exit;
    }
} catch (Exception $e) {
    echo "<div class='error'>❌ Error: " . $e->getMessage() . "</div>";
    exit;
}

// Test 2: Check Tables Exist
echo "<h3>Test 2: Database Tables</h3>";
$tables = ['departments', 'classes', 'students', 'units', 'trainers', 'class_units', 'attendance', 'admins'];
$tableStatus = [];

try {
    $stmt = $conn->query("SELECT table_name FROM information_schema.tables WHERE table_schema = 'public'");
    $existingTables = [];
    while($row = $stmt->fetch()) {
        $existingTables[] = $row['table_name'];
    }
    
    echo "<table><tr><th>Table</th><th>Status</th></tr>";
    foreach($tables as $table) {
        $exists = in_array($table, $existingTables);
        $status = $exists ? '✅ Exists' : '❌ Missing';
        $class = $exists ? 'success' : 'error';
        echo "<tr><td>$table</td><td class='$class'>$status</td></tr>";
        $tableStatus[$table] = $exists;
    }
    echo "</table>";
} catch (Exception $e) {
    echo "<div class='error'>❌ Error checking tables: " . $e->getMessage() . "</div>";
}

// Test 3: Check Seed Data
echo "<h3>Test 3: Seed Data Check</h3>";
echo "<table><tr><th>Table</th><th>Record Count</th><th>Status</th></tr>";

if($tableStatus['departments']) {
    $stmt = $conn->query("SELECT COUNT(*) as count FROM departments");
    $count = $stmt->fetch()['count'];
    $status = $count > 0 ? '✅ Has data' : '⚠️ Empty';
    echo "<tr><td>departments</td><td>$count</td><td class='$status'>$status</td></tr>";
}

if($tableStatus['classes']) {
    $stmt = $conn->query("SELECT COUNT(*) as count FROM classes");
    $count = $stmt->fetch()['count'];
    $status = $count > 0 ? '✅ Has data' : '⚠️ Empty';
    echo "<tr><td>classes</td><td>$count</td><td class='$status'>$status</td></tr>";
}

if($tableStatus['trainers']) {
    $stmt = $conn->query("SELECT COUNT(*) as count FROM trainers");
    $count = $stmt->fetch()['count'];
    $status = $count > 0 ? '✅ Has data' : '⚠️ Empty';
    echo "<tr><td>trainers</td><td>$count</td><td class='$status'>$status</td></tr>";
    
    // Test trainer login
    if($count > 0) {
        $stmt = $conn->query("SELECT username FROM trainers LIMIT 1");
        $trainer = $stmt->fetch();
        echo "<tr><td colspan='3'>📝 Sample trainer: {$trainer['username']}</td></tr>";
    }
}

if($tableStatus['admins']) {
    $stmt = $conn->query("SELECT COUNT(*) as count FROM admins");
    $count = $stmt->fetch()['count'];
    $status = $count > 0 ? '✅ Has data' : '⚠️ Empty';
    echo "<tr><td>admins</td><td>$count</td><td class='$status'>$status</td></tr>";
}

if($tableStatus['students']) {
    $stmt = $conn->query("SELECT COUNT(*) as count FROM students");
    $count = $stmt->fetch()['count'];
    $status = $count > 0 ? '✅ Has data' : '⚠️ Empty';
    echo "<tr><td>students</td><td>$count</td><td class='$status'>$status</td></tr>";
}

if($tableStatus['units']) {
    $stmt = $conn->query("SELECT COUNT(*) as count FROM units");
    $count = $stmt->fetch()['count'];
    $status = $count > 0 ? '✅ Has data' : '⚠️ Empty';
    echo "<tr><td>units</td><td>$count</td><td class='$status'>$status</td></tr>";
}

echo "</table>";

// Test 4: Environment Variables
echo "<h3>Test 4: Environment Configuration</h3>";
echo "<table><tr><th>Variable</th><th>Value</th><th>Status</th></tr>";

$envVars = ['DB_HOST', 'DB_PORT', 'DB_USER', 'DB_NAME', 'DATABASE_URL', 'APP_ENV', 'SUPABASE_DB_SSL'];
foreach($envVars as $var) {
    $value = getenv($var);
    $displayValue = $value ? (strpos($var, 'PASS') !== false ? '***hidden***' : $value) : 'Not set';
    $status = $value ? '✅ Set' : '⚠️ Not set';
    $class = $value ? 'success' : ($var === 'DATABASE_URL' ? 'error' : 'success');
    echo "<tr><td>$var</td><td>$displayValue</td><td class='$class'>$status</td></tr>";
}
echo "</table>";

// Summary
echo "<h3>📊 Summary</h3>";
$allTablesExist = !in_array(false, $tableStatus);
if($allTablesExist) {
    echo "<div class='success'>";
    echo "<strong>✅ All systems operational!</strong><br>";
    echo "Your database is properly configured and all tables exist.<br>";
    echo "You can now access:<br>";
    echo "• <a href='index.php'>Home Page</a><br>";
    echo "• <a href='admin/login.php'>Admin Login</a> (admin/admin123)<br>";
    echo "• <a href='lecturer/login.php'>Lecturer Login</a> (john/john123)<br>";
    echo "• <a href='student_login.php'>Student Login</a>";
    echo "</div>";
} else {
    echo "<div class='error'>";
    echo "<strong>⚠️ Setup Incomplete!</strong><br>";
    echo "Some tables are missing. Please run the supabase_schema.sql file in your Supabase SQL Editor.";
    echo "</div>";
}

echo "<hr style='margin:40px 0;'>";
echo "<p style='color:#666;font-size:14px;'>";
echo "<strong>Note:</strong> Delete this file after testing for security reasons.<br>";
echo "Database: " . (getenv('DB_HOST') ?: 'Supabase') . " | ";
echo "PHP Version: " . phpversion();
echo "</p>";

echo "</body></html>";
?>
