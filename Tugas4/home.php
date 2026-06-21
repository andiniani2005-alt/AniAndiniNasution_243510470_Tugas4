<?php
// Mengambil koneksi database portofoliomu
require_once __DIR__ . '/config/database.php';
$conn = getConnection();

// Mengambil data proyek dari database untuk bagian "My Projects"
$result = $conn->query("SELECT * FROM projects ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personal Portfolio | Ani Andini Nasution</title>
    
    <!-- CSS: Desain Gradasi Gelap Modern, Estetik, dan Responsif -->
    <style>
        :root {
            --bg-color: #0f172a;
            --card-bg: #1e293b;
            --accent-color: #38bdf8;
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            scroll-behavior: smooth;
        }

        body {
            background-color: var(--bg-color);
            color: var(--text-main);
            line-height: 1.6;
        }

        /* Navbar */
        nav {
            background: rgba(15, 23, 42, 0.9);
            padding: 20px 0;
            position: sticky;
            top: 0;
            z-index: 100;
            backdrop-filter: blur(10px);
            border-bottom: 1px solid #334155;
        }

        .nav-container {
            max-width: 1100px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
        }

        .logo {
            font-size: 24px;
            font-weight: 800;
            color: var(--accent-color);
            text-decoration: none;
            letter-spacing: 1px;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--text-main);
            margin-left: 25px;
            font-weight: 500;
            transition: color 0.3s;
        }

        .nav-links a:hover {
            color: var(--accent-color);
        }

        .btn-crud {
            background: linear-gradient(135deg, #0284c7, #38bdf8);
            padding: 8px 18px;
            border-radius: 20px;
            color: white !important;
            box-shadow: 0 4px 14px rgba(56, 189, 248, 0.3);
        }

        /* Hero Section (Profil Utama Data Diri) */
        .hero {
            max-width: 1100px;
            margin: 60px auto;
            padding: 0 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 40px;
        }

        .hero-content {
            max-width: 600px;
        }

        .hero-content h2 {
            font-size: 18px;
            color: var(--accent-color);
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 10px;
        }

        .hero-content h1 {
            font-size: 48px;
            font-weight: 800;
            margin-bottom: 15px;
            line-height: 1.2;
        }

        .hero-content h1 span {
            background: linear-gradient(to right, #38bdf8, #818cf8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-content p {
            color: var(--text-muted);
            font-size: 16px;
            margin-bottom: 30px;
        }

        /* Biodata Box */
        .biodata-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 30px;
            background: var(--card-bg);
            padding: 20px;
            border-radius: 12px;
            border: 1px solid #334155;
        }

        .bio-item strong {
            color: var(--accent-color);
            display: block;
            font-size: 14px;
        }

        .bio-item span {
            color: var(--text-main);
            font-size: 15px;
        }

        /* Section Projects (Data CRUD dari Database) */
        .projects {
            background-color: #0b0f19;
            padding: 80px 0;
            border-top: 1px solid #1e293b;
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .section-title {
            font-size: 32px;
            text-align: center;
            margin-bottom: 50px;
            font-weight: 700;
        }

        .section-title span {
            color: var(--accent-color);
        }

        .project-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 30px;
        }

        .project-card {
            background: var(--card-bg);
            padding: 25px;
            border-radius: 12px;
            border: 1px solid #334155;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .project-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; width: 4px; height: 100%;
            background: var(--accent-color);
        }

        .project-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3);
            border-color: var(--accent-color);
        }

        .project-card h3 {
            margin-bottom: 12px;
            font-size: 20px;
            color: #fff;
        }

        .project-card p {
            color: var(--text-muted);
            font-size: 15px;
            margin-bottom: 20px;
        }

        .project-date {
            font-size: 12px;
            color: var(--accent-color);
            font-weight: bold;
        }

        .empty-state {
            text-align: center;
            color: var(--text-muted);
            grid-column: 1 / -1;
            padding: 40px;
            border: 2px dashed #334155;
            border-radius: 12px;
        }

        footer {
            text-align: center;
            padding: 30px;
            border-top: 1px solid #334155;
            color: var(--text-muted);
            font-size: 14px;
        }

        @media (max-width: 768px) {
            .hero { flex-direction: column; text-align: center; margin: 30px auto; }
            .biodata-grid { grid-template-columns: 1fr; text-align: left; }
            .nav-container { flex-direction: column; gap: 15px; }
        }
    </style>
</head>
<body>

    <!-- Navigasi -->
    <nav>
        <div class="nav-container">
            <a href="#" class="logo">ANI.ANDINI</a>
            <div class="nav-links">
                <a href="#about">Tentang Saya</a>
                <a href="#projects">Proyek Karya</a>
                <a href="pages/dashboard.php" class="btn-crud">🛠️ Kelola CRUD</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section (Profil Utama Data Diri) -->
    <section class="hero" id="about">
        <div class="hero-content">
            <h2 id="greeting-text">Selamat Datang</h2>
            <h1>Hai, Saya <span>Ani Andini Nasution</span></h1>
            <p>
                Saya adalah mahasiswi Teknik Informatika yang memiliki ketertarikan mendalam pada dunia pengembangan aplikasi web. Website portfolio ini dirancang khusus untuk memenuhi tugas kuliah, menerapkan integrasi Frontend yang dinamis serta sistem Backend native interaktif menggunakan PHP dan database MySQL.
            </p>

            <!-- Biodata Resmi Ani -->
            <div class="biodata-grid">
                <div class="bio-item">
                    <strong>Nama Lengkap:</strong>
                    <span>Ani Andini Nasution</span>
                </div>
                <div class="bio-item">
                    <strong>NPM:</strong>
                    <span>243510470</span>
                </div>
                <div class="bio-item">
                    <strong>Program Studi:</strong>
                    <span>Teknik Informatika</span>
                </div>
                <div class="bio-item">
                    <strong>Angkatan:</strong>
                    <span>2024</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Proyek Dinamis dari Database (Kriteria Syarat CRUD) -->
    <section class="projects" id="projects">
        <div class="container">
            <h2 class="section-title">🚀 Karya & <span>Proyek</span></h2>
            <div class="project-grid">
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="project-card">
                        <h3><?= htmlspecialchars($row['title']) ?></h3>
                        <p><?= htmlspecialchars($row['description']) ?></p>
                        <div class="project-date">📅 <?= date('d M Y', strtotime($row['created_at'])) ?></div>
                    </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="empty-state">
                        <p>Belum ada riwayat proyek. Silakan klik menu <strong>Kelola CRUD</strong> di atas untuk menambahkan portofolio karyamu!</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <p>&copy; <?= date('Y') ?> Ani Andini Nasution. Dibuat dengan PHP Backend & CRUD untuk Tugas 4 Pemrograman Web.</p>
    </footer>

    <!-- JavaScript: Salam Pembuka Dinamis Otomatis -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const greetingElement = document.getElementById('greeting-text');
            const hours = new Date().getHours();
            let greeting = "Selamat Datang";

            if (hours >= 5 && hours < 11) greeting = "☕ Selamat Pagi";
            else if (hours >= 11 && hours < 15) greeting = "☀️ Selamat Siang";
            else if (hours >= 15 && hours < 18) greeting = "🌆 Selamat Sore";
            else greeting = "🌙 Selamat Malam";
            
            greetingElement.innerHTML = greeting;
        });
    </script>
</body>
</html>
<?php $conn->close(); ?>