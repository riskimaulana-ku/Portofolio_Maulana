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
    
    if ($conn->query("DELETE FROM skills WHERE id = $id")) {
        $message = "Skill berhasil dihapus!";
    } else {
        $error = "Gagal menghapus skill!";
    }
    header("Location: skills.php?msg=" . urlencode($message) . "&err=" . urlencode($error));
    exit();
}

// Handle Add/Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $skill_name = $conn->real_escape_string($_POST['skill_name']);
    $percentage = intval($_POST['percentage']);
    $category = $conn->real_escape_string($_POST['category']);
    $display_order = intval($_POST['display_order']);
    
    if ($id > 0) {
        // Update
        $sql = "UPDATE skills SET skill_name='$skill_name', percentage=$percentage, category='$category', display_order=$display_order WHERE id=$id";
        if ($conn->query($sql)) {
            $message = "Skill berhasil diupdate!";
        } else {
            $error = "Gagal mengupdate skill!";
        }
    } else {
        // Insert
        $sql = "INSERT INTO skills (skill_name, percentage, category, display_order) VALUES ('$skill_name', $percentage, '$category', $display_order)";
        if ($conn->query($sql)) {
            $message = "Skill berhasil ditambahkan!";
        } else {
            $error = "Gagal menambahkan skill!";
        }
    }
    
    header("Location: skills.php?msg=" . urlencode($message) . "&err=" . urlencode($error));
    exit();
}

// Get message from URL
if (isset($_GET['msg'])) $message = $_GET['msg'];
if (isset($_GET['err'])) $error = $_GET['err'];

// Get all skills
$skills = $conn->query("SELECT * FROM skills ORDER BY display_order ASC");

// Get skill for editing
$edit_skill = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $result = $conn->query("SELECT * FROM skills WHERE id = $id");
    if ($result && $result->num_rows > 0) {
        $edit_skill = $result->fetch_assoc();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Skills - Admin</title>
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
        
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .progress-preview {
            width: 100%;
            height: 8px;
            background: #ddd;
            border-radius: 4px;
            margin-top: 5px;
            overflow: hidden;
        }
        
        .progress-preview-fill {
            height: 100%;
            background: #3498db;
            width: 0%;
            border-radius: 4px;
        }
        
        .category-badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            display: inline-block;
        }
        
        .category-programming {
            background: #3498db;
            color: white;
        }
        
        .category-office {
            background: #27ae60;
            color: white;
        }
        
        .category-technical {
            background: #f39c12;
            color: white;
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
        <a href="skills.php" class="active">
            <i class="fas fa-code"></i> Skills
        </a>
        <a href="certificates.php">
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
            <h2><i class="fas fa-code"></i> Manage Skills</h2>
            <a href="logout.php" class="logout-btn" onclick="return confirm('Yakin logout?')">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
        
        <?php if ($message): ?>
            <div class="alert alert-success"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <button class="btn btn-primary" onclick="openModal()">
            <i class="fas fa-plus"></i> Tambah Skill
        </button>
        
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Skill</th>
                    <th>Persentase</th>
                    <th>Progress</th>
                    <th>Kategori</th>
                    <th>Urutan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($skills && $skills->num_rows > 0): ?>
                    <?php $no = 1; while($skill = $skills->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><strong><?php echo htmlspecialchars($skill['skill_name']); ?></strong></td>
                        <td><?php echo $skill['percentage']; ?>%</td>
                        <td style="width: 200px;">
                            <div class="progress-preview">
                                <div class="progress-preview-fill" style="width: <?php echo $skill['percentage']; ?>%"></div>
                            </div>
                        </td>
                        <td>
                            <span class="category-badge category-<?php echo strtolower($skill['category']); ?>">
                                <?php echo htmlspecialchars($skill['category']); ?>
                            </span>
                        </td>
                        <td><?php echo $skill['display_order']; ?></td>
                        <td>
                            <a href="?edit=<?php echo $skill['id']; ?>" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <a href="?delete=<?php echo $skill['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus skill ini?')">
                                <i class="fas fa-trash"></i> Hapus
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="text-align: center;">Belum ada skill. Silakan tambah skill baru.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <!-- Modal Form -->
    <div id="skillModal" class="modal">
        <div class="modal-content">
            <h3 id="modalTitle"><?php echo isset($edit_skill) ? 'Edit Skill' : 'Tambah Skill Baru'; ?></h3>
            <form method="POST">
                <input type="hidden" name="id" value="<?php echo $edit_skill['id'] ?? ''; ?>">
                
                <div class="form-group">
                    <label>Nama Skill</label>
                    <input type="text" name="skill_name" required value="<?php echo htmlspecialchars($edit_skill['skill_name'] ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label>Persentase (0-100)</label>
                    <input type="number" name="percentage" min="0" max="100" required value="<?php echo $edit_skill['percentage'] ?? 0; ?>" id="percentageInput" oninput="updatePreview(this.value)">
                    <div class="progress-preview">
                        <div class="progress-preview-fill" id="previewBar" style="width: <?php echo $edit_skill['percentage'] ?? 0; ?>%"></div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Kategori</label>
                    <select name="category" required>
                        <option value="Programming" <?php echo (isset($edit_skill['category']) && $edit_skill['category'] == 'Programming') ? 'selected' : ''; ?>>Programming</option>
                        <option value="Office" <?php echo (isset($edit_skill['category']) && $edit_skill['category'] == 'Office') ? 'selected' : ''; ?>>Office</option>
                        <option value="Technical" <?php echo (isset($edit_skill['category']) && $edit_skill['category'] == 'Technical') ? 'selected' : ''; ?>>Technical</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Urutan Tampil (angka kecil = tampil lebih dulu)</label>
                    <input type="number" name="display_order" value="<?php echo $edit_skill['display_order'] ?? 0; ?>">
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
            document.getElementById('skillModal').style.display = 'flex';
        }
        
        function closeModal() {
            document.getElementById('skillModal').style.display = 'none';
        }
        
        function updatePreview(value) {
            document.getElementById('previewBar').style.width = value + '%';
        }
        
        <?php if(isset($edit_skill)): ?>
        openModal();
        <?php endif; ?>
        
        window.onclick = function(event) {
            if (event.target == document.getElementById('skillModal')) {
                closeModal();
            }
        }
    </script>
</body>
</html>