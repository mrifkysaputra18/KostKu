<?php
// Error diagnostic tool for KostKu website
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<style>
    body { font-family: Arial, sans-serif; margin: 20px; }
    .success { color: green; font-weight: bold; }
    .error { color: red; font-weight: bold; }
    .warning { color: orange; font-weight: bold; }
    .code { background: #f4f4f4; padding: 10px; border-radius: 5px; margin: 10px 0; }
    table { border-collapse: collapse; width: 100%; }
    th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
    th { background-color: #f2f2f2; }
</style>";

echo "<h1>🔍 KostKu Error Diagnostic Tool</h1>";
echo "<hr>";

// 1. PHP Version Check
echo "<h2>1. PHP Version</h2>";
$php_version = phpversion();
if (version_compare($php_version, '7.0.0', '>=')) {
    echo "<span class='success'>✅ PHP $php_version (OK)</span>";
} else {
    echo "<span class='error'>❌ PHP $php_version (Need PHP 7.0+)</span>";
}

// 2. Database Connection Check
echo "<h2>2. Database Connection</h2>";
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "dbkostku";

$conn = @new mysqli($host, $user, $pass);
if ($conn->connect_error) {
    echo "<span class='error'>❌ Cannot connect to MySQL server</span><br>";
    echo "Error: " . $conn->connect_error;
    exit;
}
echo "<span class='success'>✅ MySQL server connected</span><br>";

// Check if database exists
$result = $conn->query("SHOW DATABASES LIKE '$dbname'");
if ($result->num_rows == 0) {
    echo "<span class='warning'>⚠️ Database '$dbname' doesn't exist</span><br>";
    echo "→ <a href='fix_all_errors.php'>Click here to create database and fix all errors</a>";
    exit;
}
echo "<span class='success'>✅ Database '$dbname' exists</span><br>";

$conn->select_db($dbname);

// 3. Check Tables
echo "<h2>3. Database Tables</h2>";
$required_tables = ['user', 'kost', 'favorit', 'pemesanan', 'notifikasi'];
$missing_tables = [];

foreach ($required_tables as $table) {
    $result = $conn->query("SHOW TABLES LIKE '$table'");
    if ($result->num_rows > 0) {
        echo "<span class='success'>✅ Table '$table' exists</span><br>";
    } else {
        echo "<span class='error'>❌ Table '$table' missing</span><br>";
        $missing_tables[] = $table;
    }
}

if (count($missing_tables) > 0) {
    echo "<br><span class='warning'>⚠️ Some tables are missing!</span><br>";
    echo "→ <a href='fix_all_errors.php'>Click here to fix database structure</a>";
    exit;
}

// 4. Check Column Names
echo "<h2>4. Table Structure Verification</h2>";

// Check user table columns
$user_columns = [];
$result = $conn->query("SHOW COLUMNS FROM user");
while ($row = $result->fetch_assoc()) {
    $user_columns[] = $row['Field'];
}

$required_user_columns = ['user_id', 'nama_lengkap', 'nomor_telepon', 'email', 'kata_sandi', 'role'];
$missing_columns = array_diff($required_user_columns, $user_columns);

if (count($missing_columns) > 0) {
    echo "<span class='error'>❌ User table missing columns: " . implode(', ', $missing_columns) . "</span><br>";
    echo "→ <a href='fix_all_errors.php'>Click here to fix database structure</a>";
} else {
    echo "<span class='success'>✅ User table structure OK</span><br>";
}

// 5. Check Files
echo "<h2>5. Required Files</h2>";

$files = [
    '../index.php' => 'Main entry point',
    '../pages/login.php' => 'Login page',
    '../pages/register.php' => 'Registration page',
    '../pages/dashboard_pemilik.php' => 'Owner dashboard',
    '../pages/dashboard_pencari.php' => 'Seeker dashboard',
    '../config/database.php' => 'Database config',
    '../config/koneksi.php' => 'Connection config',
    '../assets/css/style.css' => 'Stylesheet'
];

$missing_files = [];
foreach ($files as $file => $desc) {
    if (file_exists($file)) {
        echo "<span class='success'>✅ $desc exists</span><br>";
    } else {
        echo "<span class='error'>❌ $desc missing ($file)</span><br>";
        $missing_files[] = $file;
    }
}

// 6. Check Sample Data
echo "<h2>6. Sample Data</h2>";

$result = $conn->query("SELECT COUNT(*) as total FROM user");
$total_users = $result->fetch_assoc()['total'];
echo "Total users: $total_users<br>";

if ($total_users == 0) {
    echo "<span class='warning'>⚠️ No users found in database</span><br>";
    echo "→ <a href='fix_all_errors.php'>Click here to create sample users</a><br>";
}

$result = $conn->query("SELECT COUNT(*) as total FROM kost");
$total_kost = $result->fetch_assoc()['total'];
echo "Total kost: $total_kost<br>";

// 7. Test Login Simulation
echo "<h2>7. Login System Test</h2>";

if ($total_users > 0) {
    // Get first user
    $result = $conn->query("SELECT * FROM user WHERE role = 'pemilik' LIMIT 1");
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        echo "Test user found: " . $user['nama_lengkap'] . " (" . $user['nomor_telepon'] . ")<br>";
        
        // Check if password field exists
        if (isset($user['kata_sandi'])) {
            echo "<span class='success'>✅ Password field exists</span><br>";
        } else {
            echo "<span class='error'>❌ Password field missing</span><br>";
        }
        
        // Check if user_id field exists
        if (isset($user['user_id'])) {
            echo "<span class='success'>✅ user_id field exists</span><br>";
        } else {
            echo "<span class='error'>❌ user_id field missing</span><br>";
        }
    }
}

// 8. Common Errors and Solutions
echo "<h2>8. Common Errors & Solutions</h2>";

echo "<table>";
echo "<tr><th>Error</th><th>Cause</th><th>Solution</th></tr>";
echo "<tr>
    <td>Undefined index: user_id</td>
    <td>Session variable not set correctly</td>
    <td>Make sure login saves user_id in session</td>
</tr>";
echo "<tr>
    <td>Table doesn't exist</td>
    <td>Database not properly setup</td>
    <td><a href='fix_all_errors.php'>Run fix script</a></td>
</tr>";
echo "<tr>
    <td>Unknown column</td>
    <td>Table structure mismatch</td>
    <td><a href='fix_all_errors.php'>Run fix script</a></td>
</tr>";
echo "<tr>
    <td>Include file not found</td>
    <td>Missing files or wrong paths</td>
    <td>Check file paths and create missing files</td>
</tr>";
echo "</table>";

// 9. Quick Actions
echo "<h2>9. Quick Actions</h2>";
echo "<div style='background: #f0f0f0; padding: 20px; border-radius: 10px;'>";
echo "<h3>Fix Everything:</h3>";
echo "<a href='fix_all_errors.php' style='display: inline-block; padding: 10px 20px; background: #28a745; color: white; text-decoration: none; border-radius: 5px;'>🔧 Run Complete Fix</a>";
echo "<p>This will:</p>";
echo "<ul>";
echo "<li>Create database if not exists</li>";
echo "<li>Create all tables with correct structure</li>";
echo "<li>Insert sample data</li>";
echo "<li>Create missing directories</li>";
echo "</ul>";
echo "</div>";

// 10. Test Links
echo "<h2>10. Test Pages</h2>";
echo "<ul>";
echo "<li><a href='../index.php' target='_blank'>Homepage</a></li>";
echo "<li><a href='../pages/login.php' target='_blank'>Login Page</a></li>";
echo "<li><a href='../pages/register.php' target='_blank'>Register Page</a></li>";
echo "<li><a href='test_system.php' target='_blank'>System Test</a></li>";
echo "</ul>";

$conn->close();
?>
