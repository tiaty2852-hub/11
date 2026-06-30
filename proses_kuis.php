<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['jawaban'])) {
    $jawaban_user = $_POST['jawaban'];
    $skor = 0;
    $total_soal = count($jawaban_user);

    foreach ($jawaban_user as $id => $jawaban) {
        $id = intval($id);
        $query = mysqli_query($conn, "SELECT jawaban_benar FROM kuis WHERE id = $id");
        $data = mysqli_fetch_assoc($query);
        
        if ($data && $data['jawaban_benar'] === $jawaban) {
            $skor++;
        }
    }
    
    $nilai_akhir = ($total_soal > 0) ? (($skor / $total_soal) * 100) : 0;
    
    echo "<script>
        alert('Kuis Selesai! Nilai Akhir Anda: " . $nilai_akhir . "'); 
        window.location='index.php';
    </script>";
} else {
    echo "<script>
        alert('Silakan kerjakan kuis terlebih dahulu.'); 
        window.location='kuis.php';
    </script>";
}
?>