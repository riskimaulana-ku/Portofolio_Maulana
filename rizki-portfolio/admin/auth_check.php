<?php
// File untuk cek autentikasi admin
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['login_success']) || $_SESSION['login_success'] !== true) {
    header('Location: login.php');
    exit();
}

// Koneksi database
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'rizki_portfolio';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
}
?>