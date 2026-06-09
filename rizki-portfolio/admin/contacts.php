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

// Mark as read
if (isset($_GET['read'])) {
    $id = intval($_GET['read']);
    if ($conn->query("UPDATE messages SET is_read = 1 WHERE id = $id")) {
        $message = "Pesan ditandai sudah dibaca!";
    } else {
        $error = "Gagal mengupdate status!";
    }
    header("Location: contacts.php?msg=" . urlencode($message) . "&err=" . urlencode($error));
    exit();
}

// Delete message
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    if ($conn->query("DELETE FROM messages WHERE id = $id")) {
        $message = "Pesan berhasil dihapus!";
    } else {
        $error = "Gagal menghapus pesan!";
    }
    header("Location: contacts.php?msg=" . urlencode($message) . "&err=" . urlencode($error));
    exit();
}

// Get message from URL
if (isset($_GET['msg'])) $message = $_GET['msg'];
if (isset($_GET['err'])) $error = $_GET['err'];

// Get all messages
$messages = $conn->query("SELECT * FROM messages ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Masuk - Admin</title>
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
            padding: 8px 15px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 13px;
        }
        
        .btn-success {
            background: #27ae60;
            color: white;
        }
        
        .btn-danger {
            background: #e74c3c;
            color: white;
        }
        
        .btn-info {
            background: #3498db;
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
        
        .badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 500;
            display: inline-block;
        }
        
        .badge-new {
            background: #e74c3c;
            color: white;
        }
        
        .badge-read {
            background: #27ae60;
            color: white;
        }
        
        .message-content {
            max-width: 300px;
            word-wrap: break-word;
        }
        
        .unread-row {
            background: #fff3cd;
            font-weight: 500;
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
            padding: 25px;
            border-radius: 10px;
            width: 90%;
            max-width: 500px;
        }
        
        .modal-content h3 {
            margin-bottom: 15px;
            color: #2c3e50;
        }
        
        .modal-content p {
            margin-bottom: 10px;
            line-height: 1.6;
        }
        
        .modal-content .message-full {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin: 15px 0;
            max-height: 300px;
            overflow-y: auto;
        }
        
        .stats {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        
        .stat-box {
            background: white;
            padding: 15px 25px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 15px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .stat-box i {
            font-size: 30px;
            color: #3498db;
        }
        
        .stat-box .number {
            font-size: 24px;
            font-weight: bold;
            color: #2c3e50;
        }
        
        .stat-box .label {
            font-size: 12px;
            color: #7f8c8d;
        }
        
        .btn-view {
            background: #3498db;
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 12px;
            margin-right: 5px;
            display: inline-block;
        }
        
        .btn-view:hover {
            background: #2980b9;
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
        <a href="social_media.php">
            <i class="fas fa-share-alt"></i> Social Media
        </a>
        <a href="contacts.php" class="active">
            <i class="fas fa-envelope"></i> Pesan
        </a>
        <a href="logout.php" onclick="return confirm('Yakin logout?')">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </div>
    
    <div class="content">
        <div class="header">
            <h2><i class="fas fa-envelope"></i> Pesan Masuk</h2>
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
        
        <?php
        // Hitung statistik
        $total_unread = $conn->query("SELECT COUNT(*) as total FROM messages WHERE is_read = 0")->fetch_assoc()['total'];
        $total_messages = $conn->query("SELECT COUNT(*) as total FROM messages")->fetch_assoc()['total'];
        ?>
        
        <div class="stats">
            <div class="stat-box">
                <i class="fas fa-envelope"></i>
                <div>
                    <div class="number"><?php echo $total_messages; ?></div>
                    <div class="label">Total Pesan</div>
                </div>
            </div>
            <div class="stat-box">
                <i class="fas fa-envelope-open-text"></i>
                <div>
                    <div class="number"><?php echo $total_unread; ?></div>
                    <div class="label">Pesan Belum Dibaca</div>
                </div>
            </div>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>Status</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Pesan</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($messages && $messages->num_rows > 0): ?>
                    <?php while($msg = $messages->fetch_assoc()): ?>
                        <tr class="<?php echo $msg['is_read'] ? '' : 'unread-row'; ?>">
                            <td>
                                <?php if($msg['is_read']): ?>
                                    <span class="badge badge-read">
                                        <i class="fas fa-check-circle"></i> Dibaca
                                    </span>
                                <?php else: ?>
                                    <span class="badge badge-new">
                                        <i class="fas fa-envelope"></i> Baru
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td><strong><?php echo htmlspecialchars($msg['name']); ?></strong></td>
                            <td><?php echo htmlspecialchars($msg['email']); ?></td>
                            <td class="message-content">
                                <?php echo htmlspecialchars(substr($msg['message'], 0, 60)); ?>...
                            </td>
                            <td><?php echo date('d/m/Y H:i', strtotime($msg['created_at'])); ?></td>
                            <td>
                                <button onclick="viewMessage(<?php echo $msg['id']; ?>, '<?php echo addslashes($msg['name']); ?>', '<?php echo addslashes($msg['email']); ?>', '<?php echo addslashes($msg['message']); ?>', <?php echo $msg['is_read']; ?>)" class="btn btn-info btn-sm">
                                    <i class="fas fa-eye"></i> Lihat
                                </button>
                                <?php if(!$msg['is_read']): ?>
                                    <a href="?read=<?php echo $msg['id']; ?>" class="btn btn-success btn-sm">
                                        <i class="fas fa-check"></i> Tandai Dibaca
                                    </a>
                                <?php endif; ?>
                                <a href="?delete=<?php echo $msg['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus pesan ini?')">
                                    <i class="fas fa-trash"></i> Hapus
                                </a>
                             </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 40px;">
                            <i class="fas fa-inbox" style="font-size: 48px; color: #ddd; margin-bottom: 10px; display: block;"></i>
                            Belum ada pesan masuk
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <!-- Modal Lihat Pesan -->
    <div id="messageModal" class="modal">
        <div class="modal-content">
            <h3><i class="fas fa-envelope-open-text"></i> Detail Pesan</h3>
            <p><strong>Nama:</strong> <span id="viewName"></span></p>
            <p><strong>Email:</strong> <span id="viewEmail"></span></p>
            <p><strong>Tanggal:</strong> <span id="viewDate"></span></p>
            <p><strong>Pesan:</strong></p>
            <div class="message-full" id="viewMessage"></div>
            <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 15px;">
                <button class="btn btn-danger" onclick="closeModal()">Tutup</button>
            </div>
        </div>
    </div>
    
    <script>
        function viewMessage(id, name, email, message, isRead) {
            document.getElementById('viewName').innerText = name;
            document.getElementById('viewEmail').innerText = email;
            document.getElementById('viewDate').innerText = new Date().toLocaleString('id-ID');
            document.getElementById('viewMessage').innerText = message;
            document.getElementById('messageModal').style.display = 'flex';
            
            // Jika belum dibaca, auto mark as read
            if (!isRead) {
                fetch('?read=' + id);
                setTimeout(function() {
                    location.reload();
                }, 1000);
            }
        }
        
        function closeModal() {
            document.getElementById('messageModal').style.display = 'none';
        }
        
        window.onclick = function(event) {
            if (event.target == document.getElementById('messageModal')) {
                closeModal();
            }
        }
    </script>
</body>
</html>