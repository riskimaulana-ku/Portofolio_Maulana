<?php
require_once 'auth_check.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Rizki Portfolio</title>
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
        
        /* Sidebar */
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
            transition: background 0.3s;
        }
        
        .logout-btn:hover {
            background: #c0392b;
        }
        
        /* Stats Cards */
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-info h3 {
            font-size: 32px;
            color: #2c3e50;
            margin-bottom: 5px;
        }
        
        .stat-info p {
            color: #7f8c8d;
            font-size: 14px;
        }
        
        .stat-icon {
            font-size: 48px;
            color: #3498db;
        }
        
        /* Quick Actions */
        .quick-actions {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .quick-actions h3 {
            margin-bottom: 20px;
            color: #2c3e50;
        }
        
        .action-buttons {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }
        
        .action-btn {
            padding: 12px 25px;
            background: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            transition: background 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .action-btn:hover {
            background: #2980b9;
        }
        
        /* Table */
        .recent-section {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .recent-section h3 {
            margin-bottom: 20px;
            color: #2c3e50;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ecf0f1;
        }
        
        th {
            background: #f8f9fa;
            color: #2c3e50;
            font-weight: 600;
        }
        
        .badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }
        
        .badge-new {
            background: #e74c3c;
            color: white;
        }
        
        .badge-read {
            background: #27ae60;
            color: white;
        }
        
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
            .action-buttons {
                flex-direction: column;
            }
            .action-btn {
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <h3>Rizki <span>Portfolio</span></h3>
        <a href="dashboard.php" class="active">
            <i class="fas fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
        <a href="projects.php">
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
        <a href="logout.php" onclick="return confirm('Yakin ingin logout?')">
            <i class="fas fa-sign-out-alt"></i>
            <span>Logout</span>
        </a>
    </div>
    
    <div class="content">
        <div class="header">
            <h2><i class="fas fa-tachometer-alt"></i> Dashboard Admin</h2>
            <a href="logout.php" class="logout-btn" onclick="return confirm('Yakin ingin logout?')">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
        
        <?php
        // Get statistics
        $total_projects = $conn->query("SELECT COUNT(*) as total FROM projects")->fetch_assoc()['total'];
        $total_skills = $conn->query("SELECT COUNT(*) as total FROM skills")->fetch_assoc()['total'];
        $total_certificates = $conn->query("SELECT COUNT(*) as total FROM certificates")->fetch_assoc()['total'];
        $total_messages = $conn->query("SELECT COUNT(*) as total FROM messages WHERE is_read = 0")->fetch_assoc()['total'];
        ?>
        
        <div class="stats">
            <div class="stat-card">
                <div class="stat-info">
                    <h3><?php echo $total_projects; ?></h3>
                    <p>Total Projects</p>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-project-diagram"></i>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <h3><?php echo $total_skills; ?></h3>
                    <p>Total Skills</p>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-code"></i>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <h3><?php echo $total_certificates; ?></h3>
                    <p>Total Sertifikat</p>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-certificate"></i>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <h3><?php echo $total_messages; ?></h3>
                    <p>Pesan Baru</p>
                </div>
                <div class="stat-icon">
                    <i class="fas fa-envelope"></i>
                </div>
            </div>
        </div>
        
        <div class="quick-actions">
            <h3><i class="fas fa-bolt"></i> Quick Actions</h3>
            <div class="action-buttons">
                <a href="projects.php" class="action-btn"><i class="fas fa-plus"></i> Tambah Project</a>
                <a href="skills.php" class="action-btn"><i class="fas fa-plus"></i> Tambah Skill</a>
                <a href="certificates.php" class="action-btn"><i class="fas fa-plus"></i> Tambah Sertifikat</a>
                <a href="profile.php" class="action-btn"><i class="fas fa-edit"></i> Edit Profile</a>
                <a href="social_media.php" class="action-btn"><i class="fas fa-share-alt"></i> Social Media</a>
            </div>
        </div>
        
        <div class="recent-section">
            <h3><i class="fas fa-clock"></i> Pesan Terbaru</h3>
            <table>
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Pesan</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $messages = $conn->query("SELECT * FROM messages ORDER BY created_at DESC LIMIT 5");
                    if ($messages->num_rows > 0):
                        while($msg = $messages->fetch_assoc()):
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars($msg['name']); ?></td>
                        <td><?php echo htmlspecialchars($msg['email']); ?></td>
                        <td><?php echo htmlspecialchars(substr($msg['message'], 0, 50)); ?>...</td>
                        <td><?php echo $msg['created_at']; ?></td>
                        <td>
                            <span class="badge <?php echo $msg['is_read'] ? 'badge-read' : 'badge-new'; ?>">
                                <?php echo $msg['is_read'] ? 'Dibaca' : 'Baru'; ?>
                            </span>
                        </td>
                    </tr>
                    <?php 
                        endwhile;
                    else:
                    ?>
                    <tr>
                        <td colspan="5" style="text-align: center;">Belum ada pesan</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>