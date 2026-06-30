<?php 
include 'koneksi.php'; 
$query = mysqli_query($conn, "SELECT * FROM kuis");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kuis Evaluasi - MathLearn</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background-color: #f4f4f9; }
        .container { max-width: 800px; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 0 15px rgba(0,0,0,0.05); }
        .back-link { display: inline-block; margin-bottom: 20px; text-decoration: none; color: #3182ce; font-weight: bold; }
        .soal-box { margin-bottom: 22px; background: #fafafa; padding: 20px; border: 1px solid #e2e8f0; border-radius: 6px; }
        .opsi { margin: 8px 0; display: block; cursor: pointer; }
        .btn-submit { padding: 12px 25px; background: #38a169; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 11pt; font-weight: bold; }
        .btn-submit:hover { background: #2f855a; }
    </style>
</head>
<body>
<div class="container">
    <a href="index.php" class="back-link">&larr; Kembali ke Beranda</a>
    <h2>Kuis Interaktif Evaluasi Mandiri</h2>
    <hr style="margin-bottom: 25px;">
    
    <form action="proses_kuis.php" method="POST">
        <?php while($row = mysqli_fetch_assoc($query)) { ?>
            <div class="soal-box">
                <p><strong>Pertanyaan:</strong> <?= htmlspecialchars($row['pertanyaan']); ?></p>
                <label class="opsi"><input type="radio" name="jawaban[<?= $row['id']; ?>]" value="A" required> A. <?= htmlspecialchars($row['opsi_a']); ?></label>
                <label class="opsi"><input type="radio" name="jawaban[<?= $row['id']; ?>]" value="B"> B. <?= htmlspecialchars($row['opsi_b']); ?></label>
                <label class="opsi"><input type="radio" name="jawaban[<?= $row['id']; ?>]" value="C"> C. <?= htmlspecialchars($row['opsi_c']); ?></label>
                <label class="opsi"><input type="radio" name="jawaban[<?= $row['id']; ?>]" value="D"> D. <?= htmlspecialchars($row['opsi_d']); ?></label>
            </div>
        <?php } ?>
        <button type="submit" class="btn-submit">Kirim dan Hitung Hasil</button>
    </form>
</div>
</body>
</html>