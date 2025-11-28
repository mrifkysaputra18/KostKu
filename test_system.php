<?php
// System Test Page for KostKu
echo "<h2>KostKu System Check</h2>";
echo "<hr>";

// 1. Check PHP Version
echo "<h3>1. PHP Version</h3>";
echo "Current PHP Version: " . phpversion();
echo (version_compare(phpversion(), '7.0.0', '>=')) ? " ✅ (OK)" : " ❌ (Needs PHP 7.0+)";
echo "<br><br>";

// 2. Check Database Connection
echo "<h3>2. Database Connection</h3>";
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "dbkostku";

$conn = @new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    echo "❌ Database connection failed: " . $conn->connect_error;
    echo "<br><br><strong>To fix this:</strong>";
    echo "<ol>";
    echo "<li>Make sure XAMPP MySQL is running</li>";
    echo "<li>Run setup database: <a href='setup_database.php'>Click here to setup database</a></li>";
    echo "</ol>";
} else {
    echo "✅ Database connected successfully!<br>";
    
    // Check tables
    $tables = ['user', 'kost', 'favorit', 'pemesanan', 'notifikasi'];
    echo "<br><strong>Tables Check:</strong><br>";
    foreach ($tables as $table) {
        $result = $conn->query("SHOW TABLES LIKE '$table'");
        if ($result->num_rows > 0) {
            echo "✅ Table '$table' exists<br>";
        } else {
            echo "❌ Table '$table' missing - <a href='setup_database.php'>Run setup</a><br>";
        }
    }
    
    // Count users
    $result = @$conn->query("SELECT COUNT(*) as total FROM user");
    if ($result) {
        $row = $result->fetch_assoc();
        echo "<br><strong>Total users registered:</strong> " . $row['total'] . "<br>";
    }
    $conn->close();
}

// 3. Check Required Extensions
echo "<br><h3>3. Required PHP Extensions</h3>";
$extensions = ['mysqli', 'session', 'json'];
foreach ($extensions as $ext) {
    echo $ext . ": ";
    echo (extension_loaded($ext)) ? "✅ Installed" : "❌ Missing";
    echo "<br>";
}

// 4. Check File Permissions
echo "<br><h3>4. Important Files</h3>";
$files = [
    'index.php' => 'Main entry point',
    'config/koneksi.php' => 'Database connection',
    'pages/login.php' => 'Login page',
    'pages/register.php' => 'Registration page'
];

foreach ($files as $file => $desc) {
    echo $desc . " ($file): ";
    echo (file_exists($file)) ? "✅ Exists" : "❌ Missing";
    echo "<br>";
}

// 5. Quick Links
echo "<br><h3>5. Quick Links</h3>";
echo "<ul>";
echo "<li><a href='index.php'>Go to Homepage</a></li>";
echo "<li><a href='pages/login.php'>Login Page</a></li>";
echo "<li><a href='pages/register.php'>Register Page</a></li>";
echo "<li><a href='setup_database.php'>Setup/Reset Database</a></li>";
echo "</ul>";

echo "<br><h3>6. Test Accounts (after database setup)</h3>";
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>Role</th><th>Phone</th><th>Password</th></tr>";
echo "<tr><td>Pemilik Kost</td><td>081234567890</td><td>123456</td></tr>";
echo "<tr><td>Pencari Kost</td><td>082345678901</td><td>123456</td></tr>";
echo "</table>";

echo "<br><br><hr>";
echo "<small>KostKu System Check v1.0</small>";
?>
