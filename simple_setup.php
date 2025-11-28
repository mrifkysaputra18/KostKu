<?php
// Simple Setup - Tidak menghapus data yang ada, hanya membuat yang belum ada

echo "<h2>Simple Setup untuk KostKu</h2>";
echo "<hr>";

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "dbkostku";

// Koneksi ke MySQL server tanpa database
$conn = new mysqli($host, $user, $pass);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Buat database jika belum ada
$sql = "CREATE DATABASE IF NOT EXISTS $dbname CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci";
if ($conn->query($sql) === TRUE) {
    echo "✅ Database '$dbname' siap digunakan<br>";
}

// Gunakan database
$conn->select_db($dbname);

// Buat tabel-tabel jika belum ada (TIDAK MENGHAPUS YANG SUDAH ADA)
echo "<h3>Membuat Tabel...</h3>";

// 1. Tabel user
$sql = "CREATE TABLE IF NOT EXISTS user (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    nama_lengkap VARCHAR(100) NOT NULL,
    nomor_telepon VARCHAR(15) NOT NULL UNIQUE,
    email VARCHAR(100),
    kata_sandi VARCHAR(255) NOT NULL,
    role ENUM('pencari', 'pemilik') NOT NULL,
    alamat TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
if ($conn->query($sql)) {
    echo "✅ Tabel 'user' ready<br>";
}

// 2. Tabel kost  
$sql = "CREATE TABLE IF NOT EXISTS kost (
    id_kost INT AUTO_INCREMENT PRIMARY KEY,
    id_pemilik INT NOT NULL,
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
    status_ketersediaan ENUM('tersedia', 'penuh') DEFAULT 'tersedia',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_pemilik) REFERENCES user(id_user) ON DELETE CASCADE
)";
if ($conn->query($sql)) {
    echo "✅ Tabel 'kost' ready<br>";
}

// 3. Tabel pemesanan
$sql = "CREATE TABLE IF NOT EXISTS pemesanan (
    id_pemesanan INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT NOT NULL,
    id_kost INT NOT NULL,
    tanggal_mulai DATE NOT NULL,
    durasi_bulan INT NOT NULL,
    total_pembayaran DECIMAL(10,2) NOT NULL,
    status_pembayaran ENUM('pending', 'lunas', 'ditolak') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_user) REFERENCES user(id_user) ON DELETE CASCADE,
    FOREIGN KEY (id_kost) REFERENCES kost(id_kost) ON DELETE CASCADE
)";
if ($conn->query($sql)) {
    echo "✅ Tabel 'pemesanan' ready<br>";
}

// 4. Tabel favorit
$sql = "CREATE TABLE IF NOT EXISTS favorit (
    id_favorit INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT NOT NULL,
    id_kost INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_user) REFERENCES user(id_user) ON DELETE CASCADE,
    FOREIGN KEY (id_kost) REFERENCES kost(id_kost) ON DELETE CASCADE,
    UNIQUE KEY unique_favorit (id_user, id_kost)
)";
if ($conn->query($sql)) {
    echo "✅ Tabel 'favorit' ready<br>";
}

// 5. Tabel gambar_kost
$sql = "CREATE TABLE IF NOT EXISTS gambar_kost (
    id_gambar INT AUTO_INCREMENT PRIMARY KEY,
    id_kost INT NOT NULL,
    url_gambar VARCHAR(255) NOT NULL,
    FOREIGN KEY (id_kost) REFERENCES kost(id_kost) ON DELETE CASCADE
)";
if ($conn->query($sql)) {
    echo "✅ Tabel 'gambar_kost' ready<br>";
}

echo "<br><h3>Menambahkan Sample User (jika belum ada)...</h3>";

// Cek apakah sudah ada user
$result = $conn->query("SELECT COUNT(*) as total FROM user");
$row = $result->fetch_assoc();

if ($row['total'] == 0) {
    // Password default
    $password = password_hash('123456', PASSWORD_DEFAULT);
    
    // Insert pemilik
    $sql = "INSERT INTO user (nama_lengkap, nomor_telepon, email, kata_sandi, role, alamat) 
            VALUES ('Budi Pemilik', '081234567890', 'pemilik@kostku.com', '$password', 'pemilik', 'Jakarta')";
    if ($conn->query($sql)) {
        echo "✅ User pemilik dibuat (081234567890 / 123456)<br>";
        $id_pemilik = $conn->insert_id;
        
        // Tambah sample kost
        $sql = "INSERT INTO kost (id_pemilik, nama_kost, alamat, kota, harga_per_bulan, tipe_kost, deskripsi, fasilitas, jumlah_kamar, kamar_tersedia) 
                VALUES ('$id_pemilik', 'Kost Sejahtera', 'Jl. Merdeka No. 10', 'Jakarta', 1500000, 'putra', 
                'Kost nyaman dengan fasilitas lengkap', 'WiFi,AC,Kamar Mandi Dalam', 10, 5)";
        $conn->query($sql);
        echo "✅ Sample kost ditambahkan<br>";
    }
    
    // Insert pencari
    $sql = "INSERT INTO user (nama_lengkap, nomor_telepon, email, kata_sandi, role, alamat) 
            VALUES ('Andi Pencari', '082345678901', 'pencari@kostku.com', '$password', 'pencari', 'Bandung')";
    if ($conn->query($sql)) {
        echo "✅ User pencari dibuat (082345678901 / 123456)<br>";
    }
} else {
    echo "✅ User sudah ada, tidak perlu dibuat ulang<br>";
}

echo "<br><hr>";
echo "<h3>✅ Setup Selesai!</h3>";

echo "<h4>Struktur Database:</h4>";
echo "<ul>";
echo "<li>Database: dbkostku</li>";
echo "<li>Tabel: user, kost, pemesanan, favorit, gambar_kost</li>";
echo "</ul>";

echo "<h4>Login Test:</h4>";
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>Role</th><th>No. HP</th><th>Password</th></tr>";
echo "<tr><td>Pemilik</td><td>081234567890</td><td>123456</td></tr>";
echo "<tr><td>Pencari</td><td>082345678901</td><td>123456</td></tr>";
echo "</table>";

echo "<br><h4>Links:</h4>";
echo "<a href='index.php'>Homepage</a> | ";
echo "<a href='pages/login.php'>Login</a> | ";
echo "<a href='pages/register.php'>Register</a>";

$conn->close();
?>
