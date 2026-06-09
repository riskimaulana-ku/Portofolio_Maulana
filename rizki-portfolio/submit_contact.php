<?php
// submit_contact.php - Versi sederhana tanpa JSON
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'rizki_portfolio';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$message = $_POST['message'] ?? '';

if (empty($name) || empty($email) || empty($message)) {
    echo "<script>
        alert('Semua field harus diisi!');
        window.location.href = 'index.php#contact';
    </script>";
    exit();
}

$sql = "INSERT INTO messages (name, email, message) VALUES ('$name', '$email', '$message')";

if ($conn->query($sql)) {
    echo "<script>
        alert('Pesan berhasil dikirim! Terima kasih.');
        window.location.href = 'index.php#contact';
    </script>";
} else {
    echo "<script>
        alert('Gagal mengirim pesan: " . addslashes($conn->error) . "');
        window.location.href = 'index.php#contact';
    </script>";
}

$conn->close();
?>