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
    $conn->query("DELETE FROM social_links WHERE id = $id");
    $message = "Social media berhasil dihapus!";
    header("Location: social_media.php?msg=" . urlencode($message));
    exit();
}

// Handle Add/Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $platform = $conn->real_escape_string($_POST['platform']);
    $url = $conn->real_escape_string($_POST['url']);
    $icon_class = $conn->real_escape_string($_POST['icon_class']);
    
    if ($id > 0) {
        $conn->query("UPDATE social_links SET platform='$platform', url='$url', icon_class='$icon_class' WHERE id=$id");
        $message = "Social media berhasil diupdate!";
    } else {
        $conn->query("INSERT INTO social_links (platform, url, icon_class) VALUES ('$platform', '$url', '$icon_class')");
        $message = "Social media berhasil ditambahkan!";
    }
    header("Location: social_media.php?msg=" . urlencode($message));
    exit();
}

// Get all social media
$social_links = $conn->query("SELECT * FROM social_links ORDER BY id ASC");

// Get data for edit
$edit_data = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $result = $conn->query("SELECT * FROM social_links WHERE id = $id");
    $edit_data = $result->fetch_assoc();
}

// Get message
if (isset($_GET['msg'])) $message = $_GET['msg'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Social Media - Admin</title>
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
            max-width: 500px;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        
        .form-group input, .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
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
        
        .social-icon {
            font-size: 24px;
        }
        
        .icon-preview {
            font-size: 30px;
            margin-top: 10px;
            text-align: center;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 8px;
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
        <a href="certificates.php">
            <i class="fas fa-certificate"></i> Sertifikat
        </a>
        <a href="profile.php">
            <i class="fas fa-user"></i> Profile
        </a>
        <a href="social_media.php" class="active">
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
            <h2><i class="fas fa-share-alt"></i> Manage Social Media</h2>
            <a href="logout.php" class="logout-btn" onclick="return confirm('Yakin logout?')">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
        
        <?php if ($message): ?>
            <div class="alert alert-success"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <button class="btn btn-primary" onclick="openModal()">
            <i class="fas fa-plus"></i> Tambah Social Media
        </button>
        
        <table>
            <thead>
                <tr>
                    <th>Icon</th>
                    <th>Platform</th>
                    <th>URL</th>
                    <th>Preview</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $social_links->fetch_assoc()): ?>
                <tr>
                    <td><i class="<?php echo $row['icon_class']; ?>" style="font-size: 24px;"></i></td>
                    <td><?php echo htmlspecialchars($row['platform']); ?></td>
                    <td><?php echo htmlspecialchars($row['url']); ?></td>
                    <td>
                        <a href="<?php echo $row['url']; ?>" target="_blank" class="btn btn-primary btn-sm">
                            <i class="fas fa-external-link-alt"></i> Test Link
                        </a>
                    </td>
                    <td>
                        <a href="?edit=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="?delete=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">
                            <i class="fas fa-trash"></i> Hapus
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        
        <div style="margin-top: 20px; padding: 15px; background: #e3f2fd; border-radius: 8px;">
            <h4><i class="fas fa-info-circle"></i> Panduan Icon Class:</h4>
            <ul style="margin-top: 10px; margin-left: 20px;">
                <li><i class="fab fa-facebook"></i> <code>fab fa-facebook</code> - Facebook</li>
                <li><i class="fab fa-instagram"></i> <code>fab fa-instagram</code> - Instagram</li>
                <li><i class="fab fa-twitter"></i> <code>fab fa-twitter</code> - Twitter</li>
                <li><i class="fab fa-linkedin"></i> <code>fab fa-linkedin</code> - LinkedIn</li>
                <li><i class="fab fa-github"></i> <code>fab fa-github</code> - GitHub</li>
                <li><i class="fab fa-youtube"></i> <code>fab fa-youtube</code> - YouTube</li>
                <li><i class="fab fa-tiktok"></i> <code>fab fa-tiktok</code> - TikTok</li>
                <li><i class="fab fa-whatsapp"></i> <code>fab fa-whatsapp</code> - WhatsApp</li>
                <li><i class="fab fa-telegram"></i> <code>fab fa-telegram</code> - Telegram</li>
                <li><i class="fab fa-discord"></i> <code>fab fa-discord</code> - Discord</li>
            </ul>
        </div>
    </div>
    
    <!-- Modal Form -->
    <div id="socialModal" class="modal">
        <div class="modal-content">
            <h3 id="modalTitle"><?php echo isset($edit_data) ? 'Edit Social Media' : 'Tambah Social Media'; ?></h3>
            <form method="POST">
                <input type="hidden" name="id" value="<?php echo $edit_data['id'] ?? ''; ?>">
                <div class="form-group">
                    <label>Nama Platform</label>
                    <input type="text" name="platform" required value="<?php echo htmlspecialchars($edit_data['platform'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label>URL / Link</label>
                    <input type="url" name="url" required value="<?php echo htmlspecialchars($edit_data['url'] ?? ''); ?>" placeholder="https://...">
                </div>
                <div class="form-group">
                    <label>Icon Class (Font Awesome)</label>
                    <input type="text" name="icon_class" required value="<?php echo htmlspecialchars($edit_data['icon_class'] ?? ''); ?>" placeholder="fab fa-instagram">
                    <div class="icon-preview" id="iconPreview">
                        <i class="<?php echo htmlspecialchars($edit_data['icon_class'] ?? 'fab fa-instagram'); ?>"></i> Preview Icon
                    </div>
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
            document.getElementById('socialModal').style.display = 'flex';
        }
        
        function closeModal() {
            document.getElementById('socialModal').style.display = 'none';
        }
        
        // Live preview icon
        document.querySelector('input[name="icon_class"]')?.addEventListener('input', function() {
            let iconClass = this.value;
            let preview = document.getElementById('iconPreview');
            preview.innerHTML = '<i class="' + iconClass + '"></i> Preview Icon';
        });
        
        <?php if(isset($edit_data)): ?>
        openModal();
        <?php endif; ?>
        
        window.onclick = function(event) {
            if (event.target == document.getElementById('socialModal')) {
                closeModal();
            }
        }
    </script>
</body>
</html>