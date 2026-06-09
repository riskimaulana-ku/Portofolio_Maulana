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
    
    $result = $conn->query("SELECT image FROM projects WHERE id = $id");
    if ($result && $result->num_rows > 0) {
        $project = $result->fetch_assoc();
        if ($project['image'] && file_exists("../uploads/projects/" . $project['image'])) {
            unlink("../uploads/projects/" . $project['image']);
        }
    }
    
    if ($conn->query("DELETE FROM projects WHERE id = $id")) {
        $message = "Project berhasil dihapus!";
    } else {
        $error = "Gagal menghapus project!";
    }
    header("Location: projects.php?msg=" . urlencode($message) . "&err=" . urlencode($error));
    exit();
}

// Handle Add/Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $project_name = $conn->real_escape_string($_POST['project_name']);
    $description = $conn->real_escape_string($_POST['description']);
    $technologies = $conn->real_escape_string($_POST['technologies']);
    $project_date = $_POST['project_date'];
    $status = $_POST['status'];
    
    $image_name = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $target_dir = "../uploads/projects/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $file_ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        
        if (in_array($file_ext, $allowed)) {
            if ($_FILES['image']['size'] <= 2097152) {
                $image_name = time() . '_' . uniqid() . '.' . $file_ext;
                move_uploaded_file($_FILES['image']['tmp_name'], $target_dir . $image_name);
                
                if ($id > 0) {
                    $result = $conn->query("SELECT image FROM projects WHERE id = $id");
                    if ($result && $result->num_rows > 0) {
                        $old = $result->fetch_assoc();
                        if ($old['image'] && file_exists("../uploads/projects/" . $old['image'])) {
                            unlink("../uploads/projects/" . $old['image']);
                        }
                    }
                }
            } else {
                $error = "Ukuran file maksimal 2MB!";
            }
        } else {
            $error = "Format file tidak didukung!";
        }
    }
    
    if (empty($error)) {
        if ($id > 0) {
            if ($image_name) {
                $sql = "UPDATE projects SET project_name='$project_name', description='$description', technologies='$technologies', project_date='$project_date', status='$status', image='$image_name' WHERE id=$id";
            } else {
                $sql = "UPDATE projects SET project_name='$project_name', description='$description', technologies='$technologies', project_date='$project_date', status='$status' WHERE id=$id";
            }
        } else {
            if (empty($image_name)) {
                $error = "Gambar wajib diupload!";
            } else {
                $sql = "INSERT INTO projects (project_name, description, technologies, project_date, status, image) VALUES ('$project_name', '$description', '$technologies', '$project_date', '$status', '$image_name')";
            }
        }
        
        if (empty($error) && isset($sql)) {
            if ($conn->query($sql)) {
                $message = $id > 0 ? "Project berhasil diupdate!" : "Project berhasil ditambahkan!";
            } else {
                $error = "Error: " . $conn->error;
            }
        }
    }
    
    if (!empty($message)) {
        header("Location: projects.php?msg=" . urlencode($message));
    } elseif (!empty($error)) {
        header("Location: projects.php?err=" . urlencode($error));
    }
    exit();
}

// Get message from URL
if (isset($_GET['msg'])) $message = $_GET['msg'];
if (isset($_GET['err'])) $error = $_GET['err'];

// Get all projects
$projects = $conn->query("SELECT * FROM projects ORDER BY created_at DESC");

// Get project for editing
$edit_project = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $result = $conn->query("SELECT * FROM projects WHERE id = $id");
    if ($result && $result->num_rows > 0) {
        $edit_project = $result->fetch_assoc();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Projects - Admin</title>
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
        
        /* Sidebar - Konsisten dengan halaman lain */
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
            z-index: 100;
        }
        
        .sidebar h3 {
            text-align: center;
            padding: 20px;
            margin-bottom: 20px;
            border-bottom: 1px solid #34495e;
            font-size: 20px;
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
            font-size: 18px;
        }
        
        .sidebar a:hover, .sidebar a.active {
            background: #3498db;
            padding-left: 30px;
        }
        
        /* Content */
        .content {
            margin-left: 260px;
            padding: 20px;
            min-height: 100vh;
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
            overflow-x: auto;
            display: block;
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
        
        .project-image {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 5px;
        }
        
        .status-badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            display: inline-block;
        }
        
        .status-selesai {
            background: #27ae60;
            color: white;
        }
        
        .status-proses {
            background: #f39c12;
            color: white;
        }
        
        .status-ditunda {
            background: #e74c3c;
            color: white;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                width: 70px;
            }
            .sidebar span {
                display: none;
            }
            .sidebar a {
                justify-content: center;
                padding: 12px;
            }
            .sidebar a i {
                margin: 0;
            }
            .content {
                margin-left: 70px;
            }
            table {
                font-size: 12px;
            }
            th, td {
                padding: 8px;
            }
            .btn-sm {
                padding: 3px 6px;
                font-size: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h3>Rizki <span>Portfolio</span></h3>
        <a href="dashboard.php">
            <i class="fas fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
        <a href="projects.php" class="active">
            <i class="fas fa-project-diagram"></i>
            <span>Projects</span>
        </a>
        <a href="skills.php">
            <i class="fas fa-code"></i>
            <span>Skills</span>
        </a>
        <a href="certificates.php">
            <i class="fas fa-certificate"></i>
            <span>Sertifikat</span>
        </a>
        <a href="profile.php">
            <i class="fas fa-user"></i>
            <span>Profile</span>
        </a>
        <a href="social_media.php">
            <i class="fas fa-share-alt"></i>
            <span>Social Media</span>
        </a>
        <a href="contacts.php">
            <i class="fas fa-envelope"></i>
            <span>Pesan</span>
        </a>
        <a href="logout.php" onclick="return confirm('Yakin logout?')">
            <i class="fas fa-sign-out-alt"></i>
            <span>Logout</span>
        </a>
    </div>
    
    <div class="content">
        <div class="header">
            <h2><i class="fas fa-project-diagram"></i> Manage Projects</h2>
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
            <i class="fas fa-plus"></i> Tambah Project
        </button>
        
        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>Gambar</th>
                        <th>Nama Project</th>
                        <th>Teknologi</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($projects && $projects->num_rows > 0): ?>
                        <?php while($project = $projects->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <?php if($project['image']): ?>
                                    <img src="../uploads/projects/<?php echo $project['image']; ?>" class="project-image">
                                <?php else: ?>
                                    <i class="fas fa-image fa-2x" style="color: #ddd;"></i>
                                <?php endif; ?>
                            </td>
                            <td><strong><?php echo htmlspecialchars($project['project_name']); ?></strong></td>
                            <td><?php echo htmlspecialchars($project['technologies']); ?></td>
                            <td>
                                <span class="status-badge status-<?php echo strtolower(str_replace(' ', '-', $project['status'])); ?>">
                                    <?php echo $project['status']; ?>
                                </span>
                            </td>
                            <td><?php echo $project['project_date']; ?></td>
                            <td>
                                <a href="?edit=<?php echo $project['id']; ?>" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <a href="?delete=<?php echo $project['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus project ini?')">
                                    <i class="fas fa-trash"></i> Hapus
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="text-align: center;">Belum ada project. Silakan tambah project baru.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Modal Form -->
    <div id="projectModal" class="modal">
        <div class="modal-content">
            <h3 id="modalTitle"><?php echo isset($edit_project) ? 'Edit Project' : 'Tambah Project Baru'; ?></h3>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?php echo $edit_project['id'] ?? ''; ?>">
                <div class="form-group">
                    <label>Nama Project</label>
                    <input type="text" name="project_name" required value="<?php echo htmlspecialchars($edit_project['project_name'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="description" rows="4" required><?php echo htmlspecialchars($edit_project['description'] ?? ''); ?></textarea>
                </div>
                <div class="form-group">
                    <label>Teknologi (pisahkan dengan koma)</label>
                    <input type="text" name="technologies" value="<?php echo htmlspecialchars($edit_project['technologies'] ?? ''); ?>" placeholder="PHP, MySQL, JavaScript">
                </div>
                <div class="form-group">
                    <label>Tanggal Project</label>
                    <input type="date" name="project_date" value="<?php echo $edit_project['project_date'] ?? date('Y-m-d'); ?>">
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <select name="status">
                        <option value="Selesai" <?php echo (isset($edit_project['status']) && $edit_project['status'] == 'Selesai') ? 'selected' : ''; ?>>Selesai</option>
                        <option value="Dalam Pengerjaan" <?php echo (isset($edit_project['status']) && $edit_project['status'] == 'Dalam Pengerjaan') ? 'selected' : ''; ?>>Dalam Pengerjaan</option>
                        <option value="Ditunda" <?php echo (isset($edit_project['status']) && $edit_project['status'] == 'Ditunda') ? 'selected' : ''; ?>>Ditunda</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Gambar Project</label>
                    <input type="file" name="image" accept="image/*" <?php echo !isset($edit_project) ? 'required' : ''; ?>>
                    <?php if(isset($edit_project['image']) && $edit_project['image']): ?>
                        <small style="color: #666;">Gambar saat ini: <?php echo $edit_project['image']; ?></small>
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
            document.getElementById('projectModal').style.display = 'flex';
        }
        
        function closeModal() {
            document.getElementById('projectModal').style.display = 'none';
        }
        
        <?php if(isset($edit_project)): ?>
        openModal();
        <?php endif; ?>
        
        window.onclick = function(event) {
            if (event.target == document.getElementById('projectModal')) {
                closeModal();
            }
        }
    </script>
</body>
</html>