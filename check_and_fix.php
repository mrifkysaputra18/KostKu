<?php
// Script untuk mengecek struktur database yang ada dan memperbaiki tanpa menghapus data

echo "<h2>Check & Fix Database Structure</h2>";
echo "<hr>";

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "dbkostku";

// Koneksi
$conn = @new mysqli($host, $user, $pass);

// Cek koneksi
if ($conn->connect_error) {
    die("❌ Cannot connect to MySQL. Please make sure XAMPP MySQL is running.");
}

// Cek apakah database ada
$result = $conn->query("SHOW DATABASES LIKE '$dbname'");
if ($result->num_rows == 0) {
    echo "Database tidak ada. Membuat database baru...<br>";
    $conn->query("CREATE DATABASE $dbname CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
}

$conn->select_db($dbname);
echo "✅ Connected to database: $dbname<br><br>";

// Cek struktur tabel yang ada
echo "<h3>Checking Existing Tables...</h3>";

$tables = $conn->query("SHOW TABLES");
if ($tables->num_rows > 0) {
    echo "Found tables:<br>";
    while ($row = $tables->fetch_row()) {
        echo "- $row[0]<br>";
        
        // Show columns for each table
        $columns = $conn->query("SHOW COLUMNS FROM $row[0]");
        echo "  Columns: ";
        $col_names = [];
        while ($col = $columns->fetch_assoc()) {
            $col_names[] = $col['Field'];
        }
        echo implode(', ', $col_names) . "<br>";
    }
} else {
    echo "No tables found. Running setup...<br>";
}

echo "<br><hr>";
echo "<h3>Recommended Action:</h3>";

// Cek apakah perlu menjalankan setup
$tables_needed = ['user', 'kost', 'pemesanan', 'favorit'];
$missing = [];

foreach ($tables_needed as $table) {
    $result = $conn->query("SHOW TABLES LIKE '$table'");
    if ($result->num_rows == 0) {
        $missing[] = $table;
    }
}

if (count($missing) > 0) {
    echo "❌ Missing tables: " . implode(', ', $missing) . "<br>";
    echo "<br><a href='simple_setup.php' style='padding: 10px 20px; background: #28a745; color: white; text-decoration: none; border-radius: 5px;'>Run Simple Setup</a>";
    echo "<p>This will create missing tables WITHOUT deleting any existing data.</p>";
} else {
    echo "✅ All required tables exist!<br><br>";
    
    // Check for users
    $result = $conn->query("SELECT COUNT(*) as total FROM user");
    $users = $result->fetch_assoc()['total'];
    
    if ($users == 0) {
        echo "⚠️ No users found.<br>";
        echo "<a href='simple_setup.php'>Add sample users</a>";
    } else {
        echo "✅ Found $users users in database<br><br>";
        
        // Show existing users for testing
        echo "<h4>Existing Users (for testing):</h4>";
        echo "<table border='1' cellpadding='5'>";
        echo "<tr><th>Name</th><th>Phone</th><th>Role</th></tr>";
        
        $result = $conn->query("SELECT nama_lengkap, nomor_telepon, role FROM user LIMIT 5");
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>{$row['nama_lengkap']}</td>";
            echo "<td>{$row['nomor_telepon']}</td>";
            echo "<td>{$row['role']}</td>";
            echo "</tr>";
        }
        echo "</table>";
        echo "<p><small>Note: Default password is usually '123456' for test accounts</small></p>";
    }
}

echo "<br><hr>";
echo "<h3>Quick Links:</h3>";
echo "<a href='index.php' style='margin-right: 10px;'>Homepage</a>";
echo "<a href='pages/login.php' style='margin-right: 10px;'>Login</a>";
echo "<a href='pages/register.php' style='margin-right: 10px;'>Register</a>";
echo "<a href='simple_setup.php' style='margin-right: 10px;'>Simple Setup</a>";

$conn->close();
?>
