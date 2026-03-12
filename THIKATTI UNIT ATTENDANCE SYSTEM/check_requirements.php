<?php
/**
 * PHP Requirements Checker
 * Run this to check if your PHP has the required extensions
 */

echo "<!doctype html><html><head><title>PHP Requirements Check</title>";
echo "<style>body{font-family:Arial;padding:40px;max-width:800px;margin:0 auto;}";
echo ".pass{color:green;background:#e8f5e9;padding:15px;border-radius:5px;margin:10px 0;}";
echo ".fail{color:red;background:#ffebee;padding:15px;border-radius:5px;margin:10px 0;}";
echo ".warn{color:orange;background:#fff3e0;padding:15px;border-radius:5px;margin:10px 0;}";
echo "h1{color:#1e5a9f;}table{width:100%;border-collapse:collapse;margin:20px 0;}";
echo "th,td{padding:10px;border:1px solid #ddd;text-align:left;}th{background:#1e5a9f;color:white;}</style>";
echo "</head><body>";

echo "<h1>🔍 PHP Requirements Checker</h1>";

// Check PHP Version
echo "<h3>PHP Version</h3>";
$phpVersion = phpversion();
$versionOk = version_compare($phpVersion, '8.0.0', '>=');
if($versionOk) {
    echo "<div class='pass'>✅ PHP Version: $phpVersion (Required: 8.0+)</div>";
} else {
    echo "<div class='fail'>❌ PHP Version: $phpVersion (Required: 8.0+)</div>";
}

// Check PDO Extension
echo "<h3>PDO Extension</h3>";
if(extension_loaded('pdo')) {
    echo "<div class='pass'>✅ PDO Extension is loaded</div>";
} else {
    echo "<div class='fail'>❌ PDO Extension is NOT loaded</div>";
    echo "<div class='warn'><strong>Fix:</strong> Enable PDO in your php.ini file<br>";
    echo "1. Find your php.ini file (see below)<br>";
    echo "2. Look for: ;extension=pdo<br>";
    echo "3. Remove the semicolon: extension=pdo<br>";
    echo "4. Restart your web server</div>";
}

// Check PDO Drivers
echo "<h3>Available PDO Drivers</h3>";
if(extension_loaded('pdo')) {
    $drivers = PDO::getAvailableDrivers();
    echo "<div class='pass'>Available drivers: " . implode(', ', $drivers) . "</div>";
    
    if(in_array('pgsql', $drivers)) {
        echo "<div class='pass'>✅ PostgreSQL (pgsql) driver is available</div>";
    } else {
        echo "<div class='fail'>❌ PostgreSQL (pgsql) driver is NOT available</div>";
        echo "<div class='warn'><strong>Fix:</strong> Install/enable PDO PostgreSQL driver<br>";
        echo "<strong>Windows (XAMPP):</strong><br>";
        echo "1. Open php.ini (usually in C:\\xampp\\php\\php.ini)<br>";
        echo "2. Find: ;extension=pdo_pgsql<br>";
        echo "3. Remove semicolon: extension=pdo_pgsql<br>";
        echo "4. Find: ;extension=pgsql<br>";
        echo "5. Remove semicolon: extension=pgsql<br>";
        echo "6. Restart Apache in XAMPP<br><br>";
        echo "<strong>Windows (Standalone PHP):</strong><br>";
        echo "1. Open your php.ini file<br>";
        echo "2. Enable: extension=pdo_pgsql and extension=pgsql<br>";
        echo "3. Restart your web server<br><br>";
        echo "<strong>Linux/Ubuntu:</strong><br>";
        echo "sudo apt-get install php-pgsql<br>";
        echo "sudo systemctl restart apache2<br><br>";
        echo "<strong>Mac (Homebrew):</strong><br>";
        echo "brew install php-pgsql<br>";
        echo "Restart your web server</div>";
    }
} else {
    echo "<div class='fail'>Cannot check drivers - PDO not loaded</div>";
}

// Check Other Required Extensions
echo "<h3>Other Required Extensions</h3>";
$extensions = ['json', 'openssl', 'mbstring'];
foreach($extensions as $ext) {
    if(extension_loaded($ext)) {
        echo "<div class='pass'>✅ $ext extension is loaded</div>";
    } else {
        echo "<div class='fail'>❌ $ext extension is NOT loaded</div>";
    }
}

// PHP.ini Location
echo "<h3>Configuration File (php.ini) Location</h3>";
$iniFile = php_ini_loaded_file();
if($iniFile) {
    echo "<div class='pass'>✅ Loaded php.ini: $iniFile</div>";
} else {
    echo "<div class='warn'>⚠️ No php.ini file loaded (using defaults)</div>";
}

// php.ini Search Path
echo "<h3>PHP INI Search Path</h3>";
echo "<div class='warn'>" . get_ini_path() . "</div>";

// Summary
echo "<hr style='margin:40px 0;'>";
echo "<h3>📊 Summary</h3>";

$allOk = $versionOk && extension_loaded('pdo') && in_array('pgsql', PDO::getAvailableDrivers());

if($allOk) {
    echo "<div class='pass'>";
    echo "<strong>✅ All requirements met!</strong><br>";
    echo "Your PHP installation is ready for PostgreSQL.<br>";
    echo "You can now run: <strong>php -S localhost:8000</strong>";
    echo "</div>";
} else {
    echo "<div class='fail'>";
    echo "<strong>❌ Requirements not met</strong><br>";
    echo "You need to install/enable the PostgreSQL PDO driver.<br><br>";
    echo "<strong>Quick Fix for XAMPP (Windows):</strong><br>";
    echo "1. Open: C:\\xampp\\php\\php.ini<br>";
    echo "2. Find these lines and remove the semicolons:<br>";
    echo "   extension=pdo_pgsql<br>";
    echo "   extension=pgsql<br>";
    echo "3. Save the file<br>";
    echo "4. Restart Apache in XAMPP Control Panel<br>";
    echo "5. Run: php -S localhost:8000<br>";
    echo "</div>";
}

echo "<hr style='margin:40px 0;'>";
echo "<p style='color:#666;font-size:14px;'>";
echo "After making changes to php.ini, restart your web server and refresh this page.";
echo "</p>";

echo "</body></html>";

function get_ini_path() {
    $paths = [];
    if(defined('PHP_CONFIG_FILE_PATH')) {
        $paths[] = PHP_CONFIG_FILE_PATH;
    }
    if(defined('PHP_CONFIG_FILE_SCAN_DIR')) {
        $paths[] = PHP_CONFIG_FILE_SCAN_DIR;
    }
    return implode(', ', $paths) ?: 'Default locations';
}
?>
