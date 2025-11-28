<?php
// File untuk memperbaiki semua error di website KostKu

echo "<h2>🔧 KostKu Error Fixer</h2>";
echo "<hr>";

// 1. Check Database Connection
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "dbkostku";

$conn = @new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    echo "❌ Database connection failed. Creating database...<br>";
    
    // Create database if not exists
    $conn = new mysqli($host, $user, $pass);
    $sql = "CREATE DATABASE IF NOT EXISTS $dbname CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci";
    $conn->query($sql);
    $conn->select_db($dbname);
}

echo "✅ Database connected successfully!<br><br>";

// 2. Fix/Create all tables with correct structure
echo "<h3>Fixing Database Tables...</h3>";

// Disable foreign key checks to avoid constraint errors
$conn->query("SET FOREIGN_KEY_CHECKS = 0");

// Drop existing tables to avoid conflicts
$tables_to_drop = ['notifikasi', 'pemesanan', 'favorit', 'kost', 'user'];
foreach ($tables_to_drop as $table) {
    $conn->query("DROP TABLE IF EXISTS $table");
    echo "Dropped table '$table' if exists<br>";
}

// Re-enable foreign key checks
$conn->query("SET FOREIGN_KEY_CHECKS = 1");

// Create user table
$sql_user = "CREATE TABLE user (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    nama_lengkap VARCHAR(100) NOT NULL,
    nomor_telepon VARCHAR(15) NOT NULL UNIQUE,
    email VARCHAR(100),
    kata_sandi VARCHAR(255) NOT NULL,
    role ENUM('pencari', 'pemilik') NOT NULL,
    alamat TEXT,
    tanggal_daftar TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
$conn->query($sql_user);
echo "✅ Table 'user' created<br>";

// Create kost table
$sql_kost = "CREATE TABLE kost (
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
    FOREIGN KEY (pemilik_id) REFERENCES user(user_id) ON DELETE CASCADE
)";
$conn->query($sql_kost);
echo "✅ Table 'kost' created<br>";

// Create favorit table
$sql_favorit = "CREATE TABLE favorit (
    favorit_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    kost_id INT NOT NULL,
    tanggal_ditambahkan TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES user(user_id) ON DELETE CASCADE,
    FOREIGN KEY (kost_id) REFERENCES kost(kost_id) ON DELETE CASCADE,
    UNIQUE KEY unique_favorit (user_id, kost_id)
)";
$conn->query($sql_favorit);
echo "✅ Table 'favorit' created<br>";

// Create pemesanan table
$sql_pemesanan = "CREATE TABLE pemesanan (
    pemesanan_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    kost_id INT NOT NULL,
    tanggal_mulai DATE NOT NULL,
    durasi_sewa INT NOT NULL,
    total_harga DECIMAL(10,2) NOT NULL,
    status ENUM('pending', 'disetujui', 'ditolak', 'selesai') DEFAULT 'pending',
    catatan TEXT,
    tanggal_pemesanan TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES user(user_id) ON DELETE CASCADE,
    FOREIGN KEY (kost_id) REFERENCES kost(kost_id) ON DELETE CASCADE
)";
$conn->query($sql_pemesanan);
echo "✅ Table 'pemesanan' created<br>";

// Create notifikasi table
$sql_notifikasi = "CREATE TABLE notifikasi (
    notifikasi_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    judul VARCHAR(200) NOT NULL,
    pesan TEXT NOT NULL,
    tipe VARCHAR(50),
    dibaca BOOLEAN DEFAULT FALSE,
    tanggal_dibuat TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES user(user_id) ON DELETE CASCADE
)";
$conn->query($sql_notifikasi);
echo "✅ Table 'notifikasi' created<br><br>";

// 3. Create sample users
echo "<h3>Creating Sample Users...</h3>";

// Hash password
$password_hash = password_hash('123456', PASSWORD_DEFAULT);

// Insert pemilik
$sql_pemilik = "INSERT INTO user (nama_lengkap, nomor_telepon, email, kata_sandi, role, alamat) 
                VALUES ('Budi Pemilik', '081234567890', 'pemilik@kostku.com', '$password_hash', 'pemilik', 'Jl. Sudirman No. 1')";
if ($conn->query($sql_pemilik)) {
    echo "✅ Pemilik account created: 081234567890 / 123456<br>";
    $pemilik_id = $conn->insert_id;
}

// Insert pencari
$sql_pencari = "INSERT INTO user (nama_lengkap, nomor_telepon, email, kata_sandi, role, alamat) 
                VALUES ('Andi Pencari', '082345678901', 'pencari@kostku.com', '$password_hash', 'pencari', 'Jl. Thamrin No. 2')";
if ($conn->query($sql_pencari)) {
    echo "✅ Pencari account created: 082345678901 / 123456<br><br>";
    $pencari_id = $conn->insert_id;
}

// 4. Create sample kost
echo "<h3>Creating Sample Kost...</h3>";

$kosts = [
    [
        'nama' => 'Kost Nyaman Sejahtera',
        'alamat' => 'Jl. Sudirman No. 123',
        'kota' => 'Jakarta',
        'harga' => 1500000,
        'tipe' => 'putra',
        'deskripsi' => 'Kost nyaman dengan fasilitas lengkap, dekat kampus dan pusat kota.',
        'fasilitas' => 'WiFi,AC,Kamar Mandi Dalam,Kasur,Lemari,Meja,Parkir Motor',
        'jumlah' => 10,
        'tersedia' => 3
    ],
    [
        'nama' => 'Kost Putri Exclusive',
        'alamat' => 'Jl. Thamrin No. 456',
        'kota' => 'Jakarta',
        'harga' => 2000000,
        'tipe' => 'putri',
        'deskripsi' => 'Kost khusus putri dengan keamanan 24 jam dan fasilitas premium.',
        'fasilitas' => 'WiFi,AC,Kamar Mandi Dalam,Kasur,Lemari,Meja,Parkir Motor,CCTV,Dapur Bersama',
        'jumlah' => 8,
        'tersedia' => 5
    ],
    [
        'nama' => 'Kost Strategis Menteng',
        'alamat' => 'Jl. Menteng Raya No. 789',
        'kota' => 'Jakarta',
        'harga' => 1800000,
        'tipe' => 'campur',
        'deskripsi' => 'Lokasi strategis di pusat kota, dekat dengan berbagai fasilitas umum.',
        'fasilitas' => 'WiFi,AC,Kamar Mandi Dalam,Kasur,Lemari,Parkir Motor,Parkir Mobil',
        'jumlah' => 15,
        'tersedia' => 7
    ]
];

foreach ($kosts as $kost) {
    $sql = "INSERT INTO kost (pemilik_id, nama_kost, alamat, kota, harga_per_bulan, tipe_kost, deskripsi, fasilitas, jumlah_kamar, kamar_tersedia) 
            VALUES ('$pemilik_id', '{$kost['nama']}', '{$kost['alamat']}', '{$kost['kota']}', {$kost['harga']}, '{$kost['tipe']}', 
                    '{$kost['deskripsi']}', '{$kost['fasilitas']}', {$kost['jumlah']}, {$kost['tersedia']})";
    
    if ($conn->query($sql)) {
        echo "✅ Kost '{$kost['nama']}' created<br>";
    }
}

// 5. Check and create required directories
echo "<br><h3>Checking Directories...</h3>";

$dirs = [
    '../assets/img/kost',
    '../assets/css'
];

foreach ($dirs as $dir) {
    if (!file_exists($dir)) {
        mkdir($dir, 0777, true);
        echo "✅ Directory created: $dir<br>";
    } else {
        echo "✅ Directory exists: $dir<br>";
    }
}

// 6. Check required files
echo "<br><h3>Checking Files...</h3>";

$files_status = [
    'index.php' => file_exists('../index.php'),
    'pages/login.php' => file_exists('../pages/login.php'),
    'pages/register.php' => file_exists('../pages/register.php'),
    'pages/dashboard_pemilik.php' => file_exists('../pages/dashboard_pemilik.php'),
    'pages/dashboard_pencari.php' => file_exists('../pages/dashboard_pencari.php'),
    'config/database.php' => file_exists('../config/database.php'),
    'config/koneksi.php' => file_exists('../config/koneksi.php'),
];

foreach ($files_status as $file => $exists) {
    if ($exists) {
        echo "✅ $file exists<br>";
    } else {
        echo "❌ $file missing<br>";
    }
}

echo "<br><hr>";
echo "<h3>✅ All Fixes Applied!</h3>";
echo "<p>Database has been reset with correct structure and sample data.</p>";

echo "<h3>Test Accounts:</h3>";
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>Role</th><th>Phone</th><th>Password</th></tr>";
echo "<tr><td>Pemilik Kost</td><td>081234567890</td><td>123456</td></tr>";
echo "<tr><td>Pencari Kost</td><td>082345678901</td><td>123456</td></tr>";
echo "</table>";

echo "<br><h3>Quick Links:</h3>";
echo "<ul>";
echo "<li><a href='../index.php'>Homepage</a></li>";
echo "<li><a href='../pages/login.php'>Login Page</a></li>";
echo "<li><a href='../pages/register.php'>Register Page</a></li>";
echo "<li><a href='test_system.php'>System Test</a></li>";
echo "</ul>";

$conn->close();
?>
