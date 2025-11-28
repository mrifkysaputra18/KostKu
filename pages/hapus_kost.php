<?php
session_start();
include '../config/database.php';

// Cek apakah user login dan role-nya pemilik
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'pemilik') {
    header('Location: /kostku/pages/login.php');
    exit;
}

// Ambil id_kost dari parameter URL
if (isset($_GET['id'])) {
    $id_kost = $_GET['id'];

    // Hapus data gambar dari tabel gambar_kost
    $delete_gambar_query = "DELETE FROM gambar_kost WHERE id_kost = '$id_kost'";
    mysqli_query($conn, $delete_gambar_query);

    // Hapus fasilitas terkait
    $delete_fasilitas_query = "DELETE FROM kost_fasilitas WHERE id_kost = '$id_kost'";
    mysqli_query($conn, $delete_fasilitas_query);

    // Hapus data kost dari tabel kost
    $delete_kost_query = "DELETE FROM kost WHERE id_kost = '$id_kost'";
    if (mysqli_query($conn, $delete_kost_query)) {
        // Redirect ke halaman dashboard pemilik setelah berhasil
        header('Location: dashboard_pemilik.php');
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    echo "ID Kost tidak ditemukan.";
}
?>
