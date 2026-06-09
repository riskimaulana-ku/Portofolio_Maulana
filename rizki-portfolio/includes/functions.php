<?php
require_once __DIR__ . '/../config/database.php';

// Fungsi upload gambar aman
function uploadImage($file, $targetDir, $maxSize = 2097152) {
    $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'];
    $maxSize = 2097152; // 2MB
    
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'Upload gagal'];
    }
    
    if (!in_array($file['type'], $allowedTypes)) {
        return ['success' => false, 'message' => 'Tipe file tidak diizinkan'];
    }
    
    if ($file['size'] > $maxSize) {
        return ['success' => false, 'message' => 'Ukuran file terlalu besar (max 2MB)'];
    }
    
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = time() . '_' . uniqid() . '.' . $extension;
    $targetPath = $targetDir . '/' . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
        return ['success' => true, 'filename' => $filename];
    }
    
    return ['success' => false, 'message' => 'Gagal menyimpan file'];
}

// Fungsi sanitasi input
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Fungsi get profile
function getProfile($conn) {
    $result = $conn->query("SELECT * FROM profile LIMIT 1");
    return $result->fetch_assoc();
}

// Fungsi get skills
function getSkills($conn) {
    $result = $conn->query("SELECT * FROM skills ORDER BY display_order ASC");
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Fungsi get projects
function getProjects($conn, $limit = null) {
    $sql = "SELECT * FROM projects ORDER BY created_at DESC";
    if ($limit) {
        $sql .= " LIMIT " . intval($limit);
    }
    $result = $conn->query($sql);
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Fungsi get certificates
function getCertificates($conn, $limit = null) {
    $sql = "SELECT * FROM certificates ORDER BY year DESC";
    if ($limit) {
        $sql .= " LIMIT " . intval($limit);
    }
    $result = $conn->query($sql);
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Fungsi get social links
function getSocialLinks($conn) {
    $result = $conn->query("SELECT * FROM social_links");
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Fungsi cek login
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Fungsi redirect
function redirect($url) {
    header("Location: " . $url);
    exit();
}
?>