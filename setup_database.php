<?php
// Script untuk setup database KostKu
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "dbkostku";

// Koneksi ke MySQL server
$conn = new mysqli($host, $user, $pass);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Buat database jika belum ada
$sql = "CREATE DATABASE IF NOT EXISTS $dbname CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci";
if ($conn->query($sql) === TRUE) {
    echo "Database '$dbname' berhasil dibuat atau sudah ada.<br>";
} else {
    echo "Error: " . $conn->error . "<br>";
}

// Gunakan database
$conn->select_db($dbname);

// Buat tabel user
$sql_user = "CREATE TABLE IF NOT EXISTS user (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    nama_lengkap VARCHAR(100) NOT NULL,
    nomor_telepon VARCHAR(15) NOT NULL UNIQUE,
    email VARCHAR(100),
    kata_sandi VARCHAR(255) NOT NULL,
    role ENUM('pencari', 'pemilik') NOT NULL,
    alamat TEXT,
    tanggal_daftar TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql_user) === TRUE) {
    echo "Tabel 'user' berhasil dibuat atau sudah ada.<br>";
} else {
    echo "Error membuat tabel user: " . $conn->error . "<br>";
}

// Buat tabel kost
$sql_kost = "CREATE TABLE IF NOT EXISTS kost (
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

if ($conn->query($sql_kost) === TRUE) {
    echo "Tabel 'kost' berhasil dibuat atau sudah ada.<br>";
} else {
    echo "Error membuat tabel kost: " . $conn->error . "<br>";
}

// Buat tabel favorit
$sql_favorit = "CREATE TABLE IF NOT EXISTS favorit (
    favorit_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    kost_id INT NOT NULL,
    tanggal_ditambahkan TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES user(user_id) ON DELETE CASCADE,
    FOREIGN KEY (kost_id) REFERENCES kost(kost_id) ON DELETE CASCADE,
    UNIQUE KEY unique_favorit (user_id, kost_id)
)";

if ($conn->query($sql_favorit) === TRUE) {
    echo "Tabel 'favorit' berhasil dibuat atau sudah ada.<br>";
} else {
    echo "Error membuat tabel favorit: " . $conn->error . "<br>";
}

// Buat tabel pemesanan
$sql_pemesanan = "CREATE TABLE IF NOT EXISTS pemesanan (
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

if ($conn->query($sql_pemesanan) === TRUE) {
    echo "Tabel 'pemesanan' berhasil dibuat atau sudah ada.<br>";
} else {
    echo "Error membuat tabel pemesanan: " . $conn->error . "<br>";
}

// Buat tabel notifikasi
$sql_notifikasi = "CREATE TABLE IF NOT EXISTS notifikasi (
    notifikasi_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    judul VARCHAR(200) NOT NULL,
    pesan TEXT NOT NULL,
    tipe VARCHAR(50),
    dibaca BOOLEAN DEFAULT FALSE,
    tanggal_dibuat TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES user(user_id) ON DELETE CASCADE
)";

if ($conn->query($sql_notifikasi) === TRUE) {
    echo "Tabel 'notifikasi' berhasil dibuat atau sudah ada.<br>";
} else {
    echo "Error membuat tabel notifikasi: " . $conn->error . "<br>";
}

// Tambahkan sample user untuk testing (optional)
$check_user = "SELECT * FROM user WHERE nomor_telepon = '081234567890'";
$result = $conn->query($check_user);

if ($result->num_rows == 0) {
    // Hash password
    $password_hash = password_hash('123456', PASSWORD_DEFAULT);
    
    // Insert sample pemilik kost
    $sql_sample_pemilik = "INSERT INTO user (nama_lengkap, nomor_telepon, email, kata_sandi, role, alamat) 
                           VALUES ('Budi Pemilik', '081234567890', 'pemilik@kostku.com', '$password_hash', 'pemilik', 'Jl. Contoh No. 1')";
    
    if ($conn->query($sql_sample_pemilik) === TRUE) {
        echo "<br>Sample user pemilik berhasil ditambahkan (081234567890 / 123456).<br>";
    }
    
    // Insert sample pencari kost
    $sql_sample_pencari = "INSERT INTO user (nama_lengkap, nomor_telepon, email, kata_sandi, role, alamat) 
                           VALUES ('Andi Pencari', '082345678901', 'pencari@kostku.com', '$password_hash', 'pencari', 'Jl. Sample No. 2')";
    
    if ($conn->query($sql_sample_pencari) === TRUE) {
        echo "Sample user pencari berhasil ditambahkan (082345678901 / 123456).<br>";
    }
}

echo "<br><strong>Setup database selesai!</strong><br>";
echo "<a href='index.php'>Kembali ke Halaman Utama</a>";

$conn->close();
?>
