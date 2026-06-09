<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

$conn = getConnection();
$profile = getProfile($conn);
$skills = getSkills($conn);
$projects = getProjects($conn, 6);
$certificates = getCertificates($conn, 6);
$socialLinks = getSocialLinks($conn);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rizki Portfolio - Web Developer & Teknisi AC Profesional</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- Loading Screen -->
<div class="loading-screen">
    <div class="loader"></div>
</div>

<!-- Navbar -->
<nav class="navbar">
    <div class="nav-container">
        <a href="#" class="logo">Rizki.</a>
        <div class="menu-toggle">
            <i class="fas fa-bars"></i>
        </div>
        <ul class="nav-links">
            <li><a href="#home">Beranda</a></li>
            <li><a href="#about">Tentang</a></li>
            <li><a href="#skills">Skills</a></li>
            <li><a href="#projects">Projects</a></li>
            <li><a href="#certificates">Sertifikat</a></li>
            <li><a href="#contact">Kontak</a></li>
        </ul>
        <button class="dark-toggle" aria-label="Dark mode toggle">
            <i class="fas fa-moon"></i>
        </button>
    </div>
</nav>

<!-- Hero Section -->
<section id="home" class="hero">
    <div class="container">
        <div class="hero-content">
            <div class="hero-text" data-aos="fade-right">
                <h1>Halo, Saya <span style="color: var(--primary-color);"><?php echo htmlspecialchars($profile['full_name'] ?? 'Rizki Maulana'); ?></span></h1>
                <p class="role"><?php echo htmlspecialchars($profile['role'] ?? 'Full Stack Developer & Teknisi AC'); ?></p>
                <p class="bio"><?php echo htmlspecialchars($profile['bio'] ?? 'Saya adalah pengembang web dan teknisi AC profesional dengan pengalaman lebih dari 5 tahun.'); ?></p>
                <div class="btn-group">
                    <a href="#projects" class="btn btn-primary"><i class="fas fa-eye"></i> Lihat Portofolio</a>
                    <a href="#contact" class="btn btn-outline"><i class="fas fa-envelope"></i> Hubungi Saya</a>
                    <a href="#" class="btn btn-outline download-cv"><i class="fas fa-download"></i> Download CV</a>
                </div>
            </div>
            <div class="hero-image" data-aos="fade-left">
                <?php if (!empty($profile['photo'])): ?>
                    <img src="uploads/<?php echo $profile['photo']; ?>" alt="Profile" class="profile-img">
                <?php else: ?>
                    <img src="https://via.placeholder.com/300" alt="Profile" class="profile-img">
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section id="about" class="section">
    <div class="container">
        <h2 class="section-title" data-aos="fade-up">Tentang Saya</h2>
        <div class="about-content" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
            <div class="about-text" data-aos="fade-right">
                <h3>Profil Singkat</h3>
                <p><?php echo nl2br(htmlspecialchars($profile['about_text'] ?? 'Belum ada deskripsi.')); ?></p>
            </div>
            <div class="about-education" data-aos="fade-up">
                <h3>Riwayat Pendidikan</h3>
                <p><?php echo nl2br(htmlspecialchars($profile['education'] ?? 'Belum ada data pendidikan.')); ?></p>
            </div>
            <div class="about-experience" data-aos="fade-left">
                <h3>Pengalaman</h3>
                <p><?php echo nl2br(htmlspecialchars($profile['experience'] ?? 'Belum ada data pengalaman.')); ?></p>
            </div>
        </div>
    </div>
</section>

<!-- Skills Section -->
<section id="skills" class="section" style="background: var(--light-bg);">
    <div class="container">
        <h2 class="section-title" data-aos="fade-up">Keahlian</h2>
        <div class="skills-grid">
            <?php foreach ($skills as $skill): ?>
            <div class="skill-card" data-aos="fade-up">
                <div class="skill-item">
                    <div class="skill-info">
                        <span><?php echo htmlspecialchars($skill['skill_name']); ?></span>
                        <span><?php echo $skill['percentage']; ?>%</span>
                    </div>
                    <div class="progress-bar">
                        <div class="progress-fill" data-width="<?php echo $skill['percentage']; ?>" style="width: 0;"></div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Projects Section -->
<section id="projects" class="section">
    <div class="container">
        <h2 class="section-title" data-aos="fade-up">Proyek Terbaru</h2>
        <div class="projects-grid">
            <?php foreach ($projects as $project): ?>
            <div class="project-card card" data-aos="fade-up">
                <?php if (!empty($project['image'])): ?>
                    <img src="uploads/projects/<?php echo $project['image']; ?>" alt="<?php echo $project['project_name']; ?>">
                <?php endif; ?>
                <div class="project-info">
                    <h3><?php echo htmlspecialchars($project['project_name']); ?></h3>
                    <p><?php echo htmlspecialchars(substr($project['description'], 0, 100)); ?>...</p>
                    <div class="project-tech">
                        <?php 
                        $techs = explode(',', $project['technologies']);
                        foreach ($techs as $tech): ?>
                            <span class="tech-tag"><?php echo trim(htmlspecialchars($tech)); ?></span>
                        <?php endforeach; ?>
                    </div>
                    <span class="status-badge status-<?php echo strtolower($project['status'] === 'Selesai' ? 'selesai' : 'proses'); ?>">
                        <?php echo $project['status']; ?>
                    </span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Certificates Section -->
<section id="certificates" class="section" style="background: var(--light-bg);">
    <div class="container">
        <h2 class="section-title" data-aos="fade-up">Sertifikat</h2>
        <div class="certificates-grid">
            <?php foreach ($certificates as $cert): ?>
            <div class="certificate-card card" data-aos="fade-up">
                <?php if (!empty($cert['image'])): ?>
                    <img src="uploads/certificates/<?php echo $cert['image']; ?>" alt="<?php echo $cert['certificate_name']; ?>">
                <?php endif; ?>
                <div class="certificate-info">
                    <h3><?php echo htmlspecialchars($cert['certificate_name']); ?></h3>
                    <p>Tahun: <?php echo $cert['year']; ?></p>
                    <p><?php echo htmlspecialchars($cert['description']); ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section id="contact" class="section">
    <div class="container">
        <h2 class="section-title" data-aos="fade-up">Hubungi Saya</h2>
        
        <div id="contactAlert" style="display: none; padding: 15px; border-radius: 8px; margin-bottom: 20px; text-align: center;"></div>
        
        <form id="contactForm" class="contact-form" data-aos="fade-up">
            <div class="form-group">
                <input type="text" id="name" name="name" placeholder="Nama Lengkap" required>
            </div>
            <div class="form-group">
                <input type="email" id="email" name="email" placeholder="Email" required>
            </div>
            <div class="form-group">
                <textarea id="message" name="message" rows="5" placeholder="Pesan" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary" id="sendBtn">
                <i class="fas fa-paper-plane"></i> Kirim Pesan
            </button>
        </form>
    </div>
</section>

<script>
document.getElementById('contactForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    var name = document.getElementById('name').value;
    var email = document.getElementById('email').value;
    var message = document.getElementById('message').value;
    var alertDiv = document.getElementById('contactAlert');
    var sendBtn = document.getElementById('sendBtn');
    
    // Validasi sederhana
    if (name === '' || email === '' || message === '') {
        alertDiv.style.display = 'block';
        alertDiv.style.backgroundColor = '#f8d7da';
        alertDiv.style.color = '#721c24';
        alertDiv.innerHTML = '<i class="fas fa-exclamation-triangle"></i> Semua field harus diisi!';
        setTimeout(function() {
            alertDiv.style.display = 'none';
        }, 3000);
        return;
    }
    
    // Disable button
    sendBtn.disabled = true;
    sendBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengirim...';
    
    // Kirim data
    var formData = new FormData();
    formData.append('name', name);
    formData.append('email', email);
    formData.append('message', message);
    
    fetch('submit_contact.php', {
        method: 'POST',
        body: formData
    })
    .then(function(response) {
        return response.json();
    })
    .then(function(data) {
        alertDiv.style.display = 'block';
        if (data.success) {
            alertDiv.style.backgroundColor = '#d4edda';
            alertDiv.style.color = '#155724';
            alertDiv.innerHTML = '<i class="fas fa-check-circle"></i> ' + data.message;
            document.getElementById('contactForm').reset();
        } else {
            alertDiv.style.backgroundColor = '#f8d7da';
            alertDiv.style.color = '#721c24';
            alertDiv.innerHTML = '<i class="fas fa-exclamation-triangle"></i> ' + data.message;
        }
        setTimeout(function() {
            alertDiv.style.display = 'none';
        }, 3000);
    })
    .catch(function(error) {
        alertDiv.style.display = 'block';
        alertDiv.style.backgroundColor = '#f8d7da';
        alertDiv.style.color = '#721c24';
        alertDiv.innerHTML = '<i class="fas fa-exclamation-triangle"></i> Terjadi kesalahan: ' + error.message;
    })
    .finally(function() {
        sendBtn.disabled = false;
        sendBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Kirim Pesan';
    });
});
</script>

<!-- Footer -->
<footer class="footer">
    <div class="social-links">
        <?php
        // Ambil data social media dari database
        $host = 'localhost';
        $user = 'root';
        $pass = '';
        $db = 'rizki_portfolio';
        $conn = new mysqli($host, $user, $pass, $db);
        
        if (!$conn->connect_error) {
            $result = $conn->query("SELECT * FROM social_links ORDER BY id ASC");
            while($social = $result->fetch_assoc()):
        ?>
            <a href="<?php echo $social['url']; ?>" target="_blank" rel="noopener noreferrer">
                <i class="<?php echo $social['icon_class']; ?>"></i>
            </a>
        <?php 
            endwhile;
            $conn->close();
        } else {
            // Default social media jika database error
        ?>
            <a href="https://github.com/rizki" target="_blank"><i class="fab fa-github"></i></a>
            <a href="https://linkedin.com/in/rizki" target="_blank"><i class="fab fa-linkedin"></i></a>
            <a href="https://instagram.com/rizki" target="_blank"><i class="fab fa-instagram"></i></a>
        <?php } ?>
    </div>
    <p>&copy; 2024 Rizki Portfolio. All rights reserved.</p>
</footer>

<!-- Floating WhatsApp -->
<a href="https://wa.me/6281234567890" class="whatsapp-float" target="_blank">
    <i class="fab fa-whatsapp"></i>
</a>

<!-- Back to Top -->
<div class="back-to-top">
    <i class="fas fa-arrow-up"></i>
</div>

<script src="assets/js/main.js"></script>
</body>
</html>