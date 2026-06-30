<?php 
include 'koneksi.php'; 
$query = mysqli_query($conn, "SELECT * FROM materi");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Materi Pembelajaran - MathLearn</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background-color: #f4f4f9; }
        .container { max-width: 800px; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 0 15px rgba(0,0,0,0.05); }
        .back-link { display: inline-block; margin-bottom: 20px; text-decoration: none; color: #3182ce; font-weight: bold; }
        .materi-item { border-bottom: 1px solid #e2e8f0; padding-bottom: 20px; margin-bottom: 20px; }
        .materi-item h3 { color: #2c5282; font-size: 14pt; margin-bottom: 10px; }
        .materi-item p { text-align: justify; line-height: 1.6; }
    </style>
</head>
<body>
<div class="container">
    <a href="index.php" class="back-link">&larr; Kembali ke Beranda</a>
    <h2>Daftar Materi Pembelajaran</h2>
    <hr>
    
    <?php while($row = mysqli_fetch_assoc($query)) { ?>
        <div class="materi-item">
            <h3><?= htmlspecialchars($row['judul']); ?></h3>
            <p><?= nl2br(htmlspecialchars($row['konten'])); ?></p>
        </div>
    <?php } ?>
</div>
</body>
</html>