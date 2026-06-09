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

// Ambil data profile yang ada
$result = $conn->query("SELECT * FROM profile LIMIT 1");
$profile = $result->fetch_assoc();

// Proses update profile
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = $conn->real_escape_string($_POST['full_name']);
    $role = $conn->real_escape_string($_POST['role']);
    $bio = $conn->real_escape_string($_POST['bio']);
    $email = $conn->real_escape_string($_POST['email']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $address = $conn->real_escape_string($_POST['address']);
    $about_text = $conn->real_escape_string($_POST['about_text']);
    $education = $conn->real_escape_string($_POST['education']);
    $experience = $conn->real_escape_string($_POST['experience']);
    
    // Handle upload foto profil
    $photo_name = $profile['photo'] ?? '';
    
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $target_dir = "../uploads/";
        
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $file_ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        
        if (in_array($file_ext, $allowed)) {
            if ($_FILES['photo']['size'] <= 2097152) {
                $new_filename = 'profile_' . time() . '_' . uniqid() . '.' . $file_ext;
                if (move_uploaded_file($_FILES['photo']['tmp_name'], $target_dir . $new_filename)) {
                    if ($profile && !empty($profile['photo']) && file_exists($target_dir . $profile['photo'])) {
                        unlink($target_dir . $profile['photo']);
                    }
                    $photo_name = $new_filename;
                    $message = "Foto profil berhasil diupload!";
                } else {
                    $error = "Gagal mengupload file!";
                }
            } else {
                $error = "Ukuran file maksimal 2MB!";
            }
        } else {
            $error = "Format file tidak didukung!";
        }
    }
    
    if ($profile) {
        $sql = "UPDATE profile SET 
                full_name='$full_name',
                role='$role',
                bio='$bio',
                email='$email',
                phone='$phone',
                address='$address',
                about_text='$about_text',
                education='$education',
                experience='$experience',
                photo='$photo_name'
                WHERE id=" . $profile['id'];
        
        if ($conn->query($sql)) {
            if (empty($message)) $message = "Profile berhasil diupdate!";
            $result = $conn->query("SELECT * FROM profile LIMIT 1");
            $profile = $result->fetch_assoc();
        } else {
            $error = "Gagal mengupdate profile!";
        }
    } else {
        $sql = "INSERT INTO profile (full_name, role, bio, email, phone, address, about_text, education, experience, photo) 
                VALUES ('$full_name', '$role', '$bio', '$email', '$phone', '$address', '$about_text', '$education', '$experience', '$photo_name')";
        
        if ($conn->query($sql)) {
            $message = "Profile berhasil dibuat!";
            $result = $conn->query("SELECT * FROM profile LIMIT 1");
            $profile = $result->fetch_assoc();
        } else {
            $error = "Gagal membuat profile!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile - Admin</title>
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
        
        .btn-danger {
            background: #e74c3c;
            color: white;
        }
        
        .form-container {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            max-width: 800px;
            margin: 0 auto;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2c3e50;
        }
        
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            font-family: inherit;
        }
        
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #3498db;
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 80px;
        }
        
        .photo-section {
            text-align: center;
            margin-bottom: 30px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 12px;
        }
        
        .current-photo {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #3498db;
            margin-bottom: 15px;
        }
        
        .photo-placeholder {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            border: 4px solid #3498db;
        }
        
        .photo-placeholder i {
            font-size: 60px;
            color: white;
        }
        
        .photo-label {
            display: inline-block;
            padding: 10px 20px;
            background: #3498db;
            color: white;
            border-radius: 8px;
            cursor: pointer;
        }
        
        #photoInput {
            display: none;
        }
        
        .photo-info {
            font-size: 12px;
            color: #7f8c8d;
            margin-top: 10px;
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
        
        hr {
            margin: 20px 0;
            border: none;
            border-top: 1px solid #e0e0e0;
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
        <a href="profile.php" class="active">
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
            <h2><i class="fas fa-user-edit"></i> Edit Profile</h2>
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
        
        <div class="form-container">
            <form method="POST" enctype="multipart/form-data">
                <div class="photo-section">
                    <h3 style="margin-bottom: 15px;">
                        <i class="fas fa-camera"></i> Foto Profil
                    </h3>
                    
                    <?php if ($profile && !empty($profile['photo']) && file_exists("../uploads/" . $profile['photo'])): ?>
                        <img src="../uploads/<?php echo $profile['photo']; ?>?t=<?php echo time(); ?>" class="current-photo" id="photoPreview">
                    <?php else: ?>
                        <div class="photo-placeholder" id="photoPreview">
                            <i class="fas fa-user-circle"></i>
                        </div>
                    <?php endif; ?>
                    
                    <label class="photo-label" for="photoInput">
                        <i class="fas fa-upload"></i> Pilih Foto Baru
                    </label>
                    <input type="file" name="photo" id="photoInput" accept="image/jpeg,image/png,image/jpg" onchange="previewPhoto(this)">
                    <div class="photo-info">
                        <i class="fas fa-info-circle"></i> Format: JPG, PNG | Maksimal: 2MB
                    </div>
                </div>
                
                <hr>
                
                <div class="form-group">
                    <label><i class="fas fa-user"></i> Nama Lengkap</label>
                    <input type="text" name="full_name" required value="<?php echo htmlspecialchars($profile['full_name'] ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-briefcase"></i> Jabatan / Role</label>
                    <input type="text" name="role" required value="<?php echo htmlspecialchars($profile['role'] ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-quote-left"></i> Bio Singkat</label>
                    <textarea name="bio" rows="3"><?php echo htmlspecialchars($profile['bio'] ?? ''); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-envelope"></i> Email</label>
                    <input type="email" name="email" value="<?php echo htmlspecialchars($profile['email'] ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-phone"></i> No. Telepon</label>
                    <input type="text" name="phone" value="<?php echo htmlspecialchars($profile['phone'] ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-map-marker-alt"></i> Alamat</label>
                    <textarea name="address" rows="2"><?php echo htmlspecialchars($profile['address'] ?? ''); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-user-tie"></i> Tentang Saya</label>
                    <textarea name="about_text" rows="4"><?php echo htmlspecialchars($profile['about_text'] ?? ''); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-graduation-cap"></i> Riwayat Pendidikan</label>
                    <textarea name="education" rows="3"><?php echo htmlspecialchars($profile['education'] ?? ''); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-briefcase"></i> Pengalaman Kerja</label>
                    <textarea name="experience" rows="3"><?php echo htmlspecialchars($profile['experience'] ?? ''); ?></textarea>
                </div>
                
                <button type="submit" class="btn btn-success" style="width: 100%;">
                    <i class="fas fa-save"></i> Simpan Perubahan
                </button>
            </form>
        </div>
    </div>
    
    <script>
        function previewPhoto(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    var preview = document.getElementById('photoPreview');
                    if (preview.tagName === 'IMG') {
                        preview.src = e.target.result;
                    } else {
                        var newImg = document.createElement('img');
                        newImg.src = e.target.result;
                        newImg.className = 'current-photo';
                        newImg.id = 'photoPreview';
                        preview.parentNode.replaceChild(newImg, preview);
                    }
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</body>
</html>