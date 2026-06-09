<?php
session_start();

// Cek login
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
    die("Koneksi gagal: " . $conn->connect_error);
}

$message = '';
$error = '';

// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    
    // Get image first
    $result = $conn->query("SELECT image FROM certificates WHERE id = $id");
    if ($result && $result->num_rows > 0) {
        $cert = $result->fetch_assoc();
        if ($cert['image'] && file_exists("../uploads/certificates/" . $cert['image'])) {
            unlink("../uploads/certificates/" . $cert['image']);
        }
    }
    
    if ($conn->query("DELETE FROM certificates WHERE id = $id")) {
        $message = "Sertifikat berhasil dihapus!";
    } else {
        $error = "Gagal menghapus sertifikat!";
    }
    header("Location: certificates.php?msg=" . urlencode($message) . "&err=" . urlencode($error));
    exit();
}

// Handle Add/Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $certificate_name = $conn->real_escape_string($_POST['certificate_name']);
    $year = intval($_POST['year']);
    $description = $conn->real_escape_string($_POST['description']);
    
    // Handle image upload
    $image_name = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $target_dir = "../uploads/certificates/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $file_ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        
        if (in_array($file_ext, $allowed)) {
            if ($_FILES['image']['size'] <= 2097152) {
                $image_name = time() . '_' . uniqid() . '.' . $file_ext;
                if (move_uploaded_file($_FILES['image']['tmp_name'], $target_dir . $image_name)) {
                    // Delete old image if editing
                    if ($id > 0) {
                        $result = $conn->query("SELECT image FROM certificates WHERE id = $id");
                        if ($result && $result->num_rows > 0) {
                            $old = $result->fetch_assoc();
                            if ($old['image'] && file_exists("../uploads/certificates/" . $old['image'])) {
                                unlink("../uploads/certificates/" . $old['image']);
                            }
                        }
                    }
                } else {
                    $error = "Gagal mengupload file!";
                }
            } else {
                $error = "Ukuran file maksimal 2MB!";
            }
        } else {
            $error = "Format file tidak didukung! Gunakan JPG, PNG, GIF, WEBP";
        }
    }
    
    if (empty($error)) {
        if ($id > 0) {
            // Update
            if ($image_name) {
                $sql = "UPDATE certificates SET certificate_name='$certificate_name', year=$year, description='$description', image='$image_name' WHERE id=$id";
            } else {
                $sql = "UPDATE certificates SET certificate_name='$certificate_name', year=$year, description='$description' WHERE id=$id";
            }
        } else {
            // Insert
            if (empty($image_name)) {
                $error = "Gambar wajib diupload!";
            } else {
                $sql = "INSERT INTO certificates (certificate_name, year, description, image) VALUES ('$certificate_name', $year, '$description', '$image_name')";
            }
        }
        
        if (empty($error) && isset($sql)) {
            if ($conn->query($sql)) {
                $message = $id > 0 ? "Sertifikat berhasil diupdate!" : "Sertifikat berhasil ditambahkan!";
            } else {
                $error = "Error: " . $conn->error;
            }
        }
    }
    
    if (!empty($message)) {
        header("Location: certificates.php?msg=" . urlencode($message));
    } elseif (!empty($error)) {
        header("Location: certificates.php?err=" . urlencode($error));
    }
    exit();
}

// Get message from URL
if (isset($_GET['msg'])) $message = $_GET['msg'];
if (isset($_GET['err'])) $error = $_GET['err'];

// Get all certificates
$certificates = $conn->query("SELECT * FROM certificates ORDER BY year DESC");

// Get certificate for editing
$edit_cert = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $result = $conn->query("SELECT * FROM certificates WHERE id = $id");
    if ($result && $result->num_rows > 0) {
        $edit_cert = $result->fetch_assoc();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Certificates - Admin</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fb;
        }
        
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 260px;
            height: 100%;
            background: #2c3e50;
            color: white;
            padding: 20px 0;
            overflow-y: auto;
        }
        
        .sidebar h3 {
            text-align: center;
            padding: 20px;
            margin-bottom: 20px;
            border-bottom: 1px solid #34495e;
        }
        
        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 25px;
            color: white;
            text-decoration: none;
            transition: all 0.3s;
            margin: 5px 0;
        }
        
        .sidebar a i {
            width: 25px;
        }
        
        .sidebar a:hover, .sidebar a.active {
            background: #3498db;
            padding-left: 30px;
        }
        
        .content {
            margin-left: 260px;
            padding: 20px;
        }
        
        .header {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .header h2 {
            color: #2c3e50;
        }
        
        .logout-btn {
            background: #e74c3c;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
        }
        
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
        }
        
        .btn-primary {
            background: #3498db;
            color: white;
        }
        
        .btn-success {
            background: #27ae60;
            color: white;
        }
        
        .btn-warning {
            background: #f39c12;
            color: white;
        }
        
        .btn-danger {
            background: #e74c3c;
            color: white;
        }
        
        .btn-sm {
            padding: 5px 10px;
            font-size: 12px;
        }
        
        table {
            width: 100%;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            margin-top: 20px;
        }
        
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        
        th {
            background: #34495e;
            color: white;
        }
        
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }
        
        .modal-content {
            background: white;
            padding: 30px;
            border-radius: 10px;
            width: 90%;
            max-width: 600px;
            max-height: 80vh;
            overflow-y: auto;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        
        .form-group input, .form-group textarea, .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-family: inherit;
        }
        
        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .cert-image {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 5px;
        }
        
        .preview-img {
            max-width: 100%;
            max-height: 200px;
            margin-top: 10px;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h3>Rizki Portfolio</h3>
        <a href="dashboard.php">
            <i class="fas fa-tachometer-alt"></i> Dashboard
        </a>
        <a href="projects.php">
            <i class="fas fa-project-diagram"></i> Projects
        </a>
        <a href="skills.php">
            <i class="fas fa-code"></i> Skills
        </a>
        <a href="certificates.php" class="active">
            <i class="fas fa-certificate"></i> Sertifikat
        </a>
        <a href="profile.php">
            <i class="fas fa-user"></i> Profile
        </a>
        <a href="social_media.php">
            <i class="fas fa-share-alt"></i> Social Media
        </a>
        <a href="contacts.php">
            <i class="fas fa-envelope"></i> Pesan
        </a>
        <a href="logout.php" onclick="return confirm('Yakin logout?')">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </div>
    
    <div class="content">
        <div class="header">
            <h2><i class="fas fa-certificate"></i> Manage Sertifikat</h2>
            <a href="logout.php" class="logout-btn" onclick="return confirm('Yakin logout?')">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
        
        <?php if ($message): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo $message; ?>
            </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-triangle"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <button class="btn btn-primary" onclick="openModal()">
            <i class="fas fa-plus"></i> Tambah Sertifikat
        </button>
        
        <table>
            <thead>
                <tr>
                    <th>Gambar</th>
                    <th>Nama Sertifikat</th>
                    <th>Tahun</th>
                    <th>Deskripsi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($certificates && $certificates->num_rows > 0): ?>
                    <?php while($cert = $certificates->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <?php if($cert['image']): ?>
                                <img src="../uploads/certificates/<?php echo $cert['image']; ?>" class="cert-image">
                            <?php else: ?>
                                <i class="fas fa-file-image fa-2x" style="color: #ddd;"></i>
                            <?php endif; ?>
                        </td>
                        <td><strong><?php echo htmlspecialchars($cert['certificate_name']); ?></strong></td>
                        <td><?php echo $cert['year']; ?></td>
                        <td><?php echo htmlspecialchars(substr($cert['description'], 0, 60)); ?>...</td>
                        <td>
                            <a href="?edit=<?php echo $cert['id']; ?>" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <a href="?delete=<?php echo $cert['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus sertifikat ini?')">
                                <i class="fas fa-trash"></i> Hapus
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="text-align: center;">Belum ada sertifikat. Silakan tambah sertifikat baru.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <!-- Modal Form -->
    <div id="certModal" class="modal">
        <div class="modal-content">
            <h3 id="modalTitle"><?php echo isset($edit_cert) ? 'Edit Sertifikat' : 'Tambah Sertifikat Baru'; ?></h3>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?php echo $edit_cert['id'] ?? ''; ?>">
                
                <div class="form-group">
                    <label>Nama Sertifikat</label>
                    <input type="text" name="certificate_name" required value="<?php echo htmlspecialchars($edit_cert['certificate_name'] ?? ''); ?>" placeholder="Contoh: Sertifikat JavaScript Advanced">
                </div>
                
                <div class="form-group">
                    <label>Tahun</label>
                    <input type="number" name="year" min="2000" max="2030" required value="<?php echo $edit_cert['year'] ?? date('Y'); ?>">
                </div>
                
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="description" rows="4" placeholder="Deskripsi singkat tentang sertifikat ini..."><?php echo htmlspecialchars($edit_cert['description'] ?? ''); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label>Gambar Sertifikat</label>
                    <input type="file" name="image" accept="image/*" id="imageInput" <?php echo !isset($edit_cert) ? 'required' : ''; ?> onchange="previewImage(this)">
                    <div id="imagePreview"></div>
                    <?php if(isset($edit_cert['image']) && $edit_cert['image']): ?>
                        <small style="color: #666; display: block; margin-top: 5px;">
                            <i class="fas fa-image"></i> Gambar saat ini: <?php echo $edit_cert['image']; ?>
                        </small>
                        <img src="../uploads/certificates/<?php echo $edit_cert['image']; ?>" class="preview-img" id="currentImage">
                    <?php endif; ?>
                </div>
                
                <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px;">
                    <button type="button" class="btn btn-danger" onclick="closeModal()">Batal</button>
                    <button type="submit" class="btn btn-success">Simpan</button>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        function openModal() {
            document.getElementById('certModal').style.display = 'flex';
        }
        
        function closeModal() {
            document.getElementById('certModal').style.display = 'none';
        }
        
        function previewImage(input) {
            var preview = document.getElementById('imagePreview');
            var currentImage = document.getElementById('currentImage');
            
            if (currentImage) {
                currentImage.style.display = 'none';
            }
            
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    preview.innerHTML = '<img src="' + e.target.result + '" class="preview-img" style="margin-top: 10px;">';
                }
                reader.readAsDataURL(input.files[0]);
            } else {
                preview.innerHTML = '';
                if (currentImage) {
                    currentImage.style.display = 'block';
                }
            }
        }
        
        <?php if(isset($edit_cert)): ?>
        openModal();
        <?php endif; ?>
        
        window.onclick = function(event) {
            if (event.target == document.getElementById('certModal')) {
                closeModal();
            }
        }
    </script>
</body>
</html>