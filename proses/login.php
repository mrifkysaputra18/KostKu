<?php
session_start();
include '../config/database.php';

$telepon = $_POST['telepon'];
$password = $_POST['password'];

$query = "SELECT * FROM user WHERE nomor_telepon = '$telepon'";
$result = mysqli_query($conn, $query);

if ($row = mysqli_fetch_assoc($result)) {
    if (password_verify($password, $row['kata_sandi'])) {
        $_SESSION['user'] = $row;

        // Arahkan berdasarkan role
        if ($row['role'] == 'pencari') {
            header("Location: ../pages/home_pencari.php");
        } elseif ($row['role'] == 'pemilik') {
            header("Location: ../pages/dashboard_pemilik.php");
        } else {
            echo "Peran tidak dikenali.";
        }
        exit;
    } else {
        echo "Kata sandi salah.";
    }
} else {
    echo "Nomor telepon tidak ditemukan.";
}
?>
