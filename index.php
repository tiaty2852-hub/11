<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>MathLearn - Beranda Aplikasi</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background-color: #f4f4f9; color: #333; }
        .container { max-width: 800px; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 0 15px rgba(0,0,0,0.05); }
        h1 { color: #1a365d; margin-bottom: 5px; }
        .subtitle { color: #718096; margin-bottom: 20px; font-style: italic; }
        .nav { background: #e2e8f0; padding: 12px; border-radius: 6px; margin-bottom: 25px; }
        .nav a { margin-right: 20px; text-decoration: none; color: #2b6cb0; font-weight: bold; }
        .nav a:hover { color: #1a365d; }
        .identity-box { background: #ebf8ff; border-left: 5px solid #3182ce; padding: 15px; margin: 20px 0; border-radius: 0 6px 6px 0; }
        ul { line-height: 1.6; }
    </style>
</head>
<body>
<div class="container">
    <h1>MathLearn: Aplikasi Pembelajaran Aljabar</h1>
    <div class="subtitle">Media Pembelajaran Interaktif Pemrograman Aplikasi B</div>
    
    <div class="nav">
        <a href="index.php">Beranda</a>
        <a href="materi.php">Materi Belajar</a>
        <a href="kuis.php">Mulai Kuis</a>
    </div>
    
    <div class="identity-box">
        <h3>Identitas Mahasiswa Pengembang:</h3>
        <p><strong>Nama:</strong> [Aulia Afriana Rahmi, Muthia Isna Arofah, Anggun Sefia Ariani]</p>
        <p><strong>NIM:</strong> [20624025, 20624058, 20624059]</p>
        <p><strong>Kelas / Prodi:</strong> AB / 4-Pemorograman-Aplikasi</p>
        <p><strong>Dosen Pengampu:</strong> Abdul Majid, M.Kom.</p>
    </div>

    <h2>Manfaat Aplikasi:</h2>
    <ul>
        <li>Sebagai transformasi media cetak konvensional menjadi media interaktif berbasis digital web.</li>
        <li>Membantu mahasiswa melakukan evaluasi pemahaman materi aljabar secara instan.</li>
        <li>Menyediakan platform belajar mandiri matematika yang fleksibel.</li>
    </ul>
</div>
</body>
</html>