<?php
session_start();  // Memulai session

// Hapus semua session variables
session_unset();

// Hancurkan sesi
session_destroy();

// Arahkan kembali ke halaman login
header('Location: login.php');
exit;
?>
