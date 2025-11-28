<?php
// Quick Fix Script untuk KostKu
// Mengatasi semua error dengan cepat

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>🚀 KostKu Quick Fix Tool</h2>";
echo "<hr>";

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "dbkostku";

// Step 1: Connect to MySQL
echo "<h3>Step 1: Connecting to MySQL...</h3>";
$conn = new mysqli($host, $user, $pass);
if ($conn->connect_error) {
    die("❌ Cannot connect to MySQL: " . $conn->connect_error);
}
echo "✅ Connected to MySQL<br><br>";

// Step 2: Create/Select Database
echo "<h3>Step 2: Setting up Database...</h3>";
$conn->query("CREATE DATABASE IF NOT EXISTS $dbname CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
$conn->select_db($dbname);
echo "✅ Database '$dbname' ready<br><br>";

// Step 3: Clean up old tables (with foreign key handling)
echo "<h3>Step 3: Cleaning up old tables...</h3>";
$conn->query("SET FOREIGN_KEY_CHECKS = 0");

// Drop all tables in reverse order
$tables = ['notifikasi', 'pemesanan', 'favorit', 'kost', 'user'];
foreach ($tables as $table) {
    if ($conn->query("DROP TABLE IF EXISTS $table")) {
        echo "✅ Removed old table '$table'<br>";
    }
}

$conn->query("SET FOREIGN_KEY_CHECKS = 1");
echo "<br>";

// Step 4: Create fresh tables
echo "<h3>Step 4: Creating fresh tables...</h3>";

// User table
$sql = "CREATE TABLE user (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    nama_lengkap VARCHAR(100) NOT NULL,
    nomor_telepon VARCHAR(15) NOT NULL UNIQUE,
    email VARCHAR(100),
    kata_sandi VARCHAR(255) NOT NULL,
    role ENUM('pencari', 'pemilik') NOT NULL,
    alamat TEXT,
    tanggal_daftar TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_phone (nomor_telepon),
    INDEX idx_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if ($conn->query($sql)) {
    echo "✅ Created table 'user'<br>";
} else {
    echo "❌ Error creating user table: " . $conn->error . "<br>";
}

// Kost table
$sql = "CREATE TABLE kost (
    kost_id INT AUTO_INCREMENT PRIMARY KEY,
    pemilik_id INT NOT NULL,
    nama_kost VARCHAR(200) NOT NULL,
    alamat TEXT NOT NULL,
    kota VARCHAR(100) NOT NULL,
    harga_per_bulan DECIMAL(10,2) NOT NULL,
    tipe_kost ENUM('putra', 'putri', 'campur') NOT NULL,
    deskripsi TEXT,
    fasilitas TEXT,
    jumlah_kamar INT DEFAULT 1,
    kamar_tersedia INT DEFAULT 1,
    foto VARCHAR(255),
    status ENUM('aktif', 'nonaktif') DEFAULT 'aktif',
    tanggal_dibuat TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_pemilik (pemilik_id),
    INDEX idx_status (status),
    FOREIGN KEY (pemilik_id) REFERENCES user(user_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if ($conn->query($sql)) {
    echo "✅ Created table 'kost'<br>";
} else {
    echo "❌ Error creating kost table: " . $conn->error . "<br>";
}

// Favorit table
$sql = "CREATE TABLE favorit (
    favorit_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    kost_id INT NOT NULL,
    tanggal_ditambahkan TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_fav (user_id, kost_id),
    INDEX idx_user (user_id),
    INDEX idx_kost (kost_id),
    FOREIGN KEY (user_id) REFERENCES user(user_id) ON DELETE CASCADE,
    FOREIGN KEY (kost_id) REFERENCES kost(kost_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if ($conn->query($sql)) {
    echo "✅ Created table 'favorit'<br>";
} else {
    echo "❌ Error creating favorit table: " . $conn->error . "<br>";
}

// Pemesanan table
$sql = "CREATE TABLE pemesanan (
    pemesanan_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    kost_id INT NOT NULL,
    tanggal_mulai DATE NOT NULL,
    durasi_sewa INT NOT NULL,
    total_harga DECIMAL(10,2) NOT NULL,
    status ENUM('pending', 'disetujui', 'ditolak', 'selesai') DEFAULT 'pending',
    catatan TEXT,
    tanggal_pemesanan TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_user_pemesanan (user_id),
    INDEX idx_kost_pemesanan (kost_id),
    INDEX idx_status (status),
    FOREIGN KEY (user_id) REFERENCES user(user_id) ON DELETE CASCADE,
    FOREIGN KEY (kost_id) REFERENCES kost(kost_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if ($conn->query($sql)) {
    echo "✅ Created table 'pemesanan'<br>";
} else {
    echo "❌ Error creating pemesanan table: " . $conn->error . "<br>";
}

// Notifikasi table
$sql = "CREATE TABLE notifikasi (
    notifikasi_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    judul VARCHAR(200) NOT NULL,
    pesan TEXT NOT NULL,
    tipe VARCHAR(50),
    dibaca BOOLEAN DEFAULT FALSE,
    tanggal_dibuat TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_user_notif (user_id),
    INDEX idx_dibaca (dibaca),
    FOREIGN KEY (user_id) REFERENCES user(user_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if ($conn->query($sql)) {
    echo "✅ Created table 'notifikasi'<br>";
} else {
    echo "❌ Error creating notifikasi table: " . $conn->error . "<br>";
}

echo "<br>";

// Step 5: Insert sample data
echo "<h3>Step 5: Adding sample data...</h3>";

$password = password_hash('123456', PASSWORD_DEFAULT);

// Insert pemilik
$sql = "INSERT INTO user (nama_lengkap, nomor_telepon, email, kata_sandi, role, alamat) 
        VALUES ('Budi Santoso', '081234567890', 'budi@kostku.com', '$password', 'pemilik', 'Jl. Sudirman No. 123, Jakarta')";
        
if ($conn->query($sql)) {
    echo "✅ Created pemilik account (081234567890 / 123456)<br>";
    $pemilik_id = $conn->insert_id;
    
    // Add sample kost for pemilik
    $kost_data = [
        ['Kost Nyaman Sejahtera', 'Jl. Merdeka No. 45', 'Jakarta', 1500000, 'putra', 'Kost nyaman dengan WiFi 24 jam', 'WiFi,AC,Kamar Mandi Dalam,Parkir', 10, 5],
        ['Kost Putri Exclusive', 'Jl. Sudirman No. 78', 'Jakarta', 2000000, 'putri', 'Khusus putri dengan keamanan 24 jam', 'WiFi,AC,Kamar Mandi Dalam,CCTV,Dapur', 8, 3],
        ['Kost Strategis Pusat Kota', 'Jl. Thamrin No. 90', 'Jakarta', 1800000, 'campur', 'Dekat MRT dan pusat perbelanjaan', 'WiFi,AC,Parkir Motor,Parkir Mobil', 15, 7]
    ];
    
    foreach ($kost_data as $kost) {
        $sql = "INSERT INTO kost (pemilik_id, nama_kost, alamat, kota, harga_per_bulan, tipe_kost, deskripsi, fasilitas, jumlah_kamar, kamar_tersedia) 
                VALUES ($pemilik_id, '$kost[0]', '$kost[1]', '$kost[2]', $kost[3], '$kost[4]', '$kost[5]', '$kost[6]', $kost[7], $kost[8])";
        if ($conn->query($sql)) {
            echo "✅ Added kost: $kost[0]<br>";
        }
    }
} else {
    echo "❌ Error creating pemilik: " . $conn->error . "<br>";
}

// Insert pencari
$sql = "INSERT INTO user (nama_lengkap, nomor_telepon, email, kata_sandi, role, alamat) 
        VALUES ('Andi Wijaya', '082345678901', 'andi@kostku.com', '$password', 'pencari', 'Jl. Gatot Subroto No. 456, Jakarta')";
        
if ($conn->query($sql)) {
    echo "✅ Created pencari account (082345678901 / 123456)<br>";
} else {
    echo "❌ Error creating pencari: " . $conn->error . "<br>";
}

echo "<br>";

// Step 6: Create directories if needed
echo "<h3>Step 6: Checking directories...</h3>";

$dirs = [
    '../assets/img/kost',
    '../assets/css',
    '../uploads'
];

foreach ($dirs as $dir) {
    if (!is_dir($dir)) {
        if (@mkdir($dir, 0777, true)) {
            echo "✅ Created directory: $dir<br>";
        } else {
            echo "⚠️ Could not create directory: $dir<br>";
        }
    } else {
        echo "✅ Directory exists: $dir<br>";
    }
}

echo "<br><hr>";
echo "<h2>✅ Quick Fix Complete!</h2>";
echo "<p>Database has been reset with correct structure and sample data.</p>";

echo "<h3>📱 Test Accounts:</h3>";
echo "<table border='1' cellpadding='10' style='border-collapse: collapse;'>";
echo "<tr style='background: #f0f0f0;'><th>Role</th><th>Phone Number</th><th>Password</th></tr>";
echo "<tr><td><strong>Pemilik Kost</strong></td><td>081234567890</td><td>123456</td></tr>";
echo "<tr><td><strong>Pencari Kost</strong></td><td>082345678901</td><td>123456</td></tr>";
echo "</table>";

echo "<br><h3>🔗 Quick Links:</h3>";
echo "<div style='background: #f0f0f0; padding: 15px; border-radius: 10px;'>";
echo "<a href='../index.php' style='margin-right: 15px;'>🏠 Homepage</a>";
echo "<a href='../pages/login.php' style='margin-right: 15px;'>🔐 Login</a>";
echo "<a href='../pages/register.php' style='margin-right: 15px;'>📝 Register</a>";
echo "<a href='diagnose_errors.php' style='margin-right: 15px;'>🔍 Diagnose</a>";
echo "<a href='test_system.php'>🧪 System Test</a>";
echo "</div>";

$conn->close();

echo "<br><p style='color: green; font-weight: bold;'>✨ Your website should now work without errors!</p>";
?>
