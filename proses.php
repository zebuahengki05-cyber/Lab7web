<?php
// Pastikan data dikirim melalui metode POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. Ambil Data dari Form
    $nama = htmlspecialchars($_POST['nama']);
    $tgl_lahir_str = $_POST['tgl_lahir'];
    $pekerjaan_key = $_POST['pekerjaan'];

    // 2. Hitung Umur
    
    // Konversi string tanggal lahir ke objek DateTime
    $tanggal_lahir = new DateTime($tgl_lahir_str);
    $hari_ini = new DateTime();
    
    // Hitung selisih (interval) antara tanggal lahir dan hari ini
    $interval = $hari_ini->diff($tanggal_lahir);
    $umur = $interval->y; 
    
    // 3. Tentukan Gaji Berdasarkan Pekerjaan
    $gaji = 0;
    $nama_pekerjaan = "";

    switch ($pekerjaan_key) {
        case 'programmer':
            $gaji = 8000000;
            $nama_pekerjaan = "Programmer";
            break;
        case 'designer':
            $gaji = 6500000;
            $nama_pekerjaan = "Designer Grafis";
            break;
        case 'guru':
            $gaji = 4000000;
            $nama_pekerjaan = "Guru Sekolah";
            break;
        case 'driver':
            $gaji = 3500000;
            $nama_pekerjaan = "Driver Online";
            break;
        case 'petani':
            $gaji = 5000000;
            $nama_pekerjaan = "Petani Karet";
            break;
    }

    // Format gaji ke mata uang Rupiah
    $gaji_rupiah = "Rp " . number_format($gaji, 0, ',', '.');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Perhitungan</title>
</head>
<body>

    <h2>✅ Hasil Data Diri dan Perhitungan</h2>
    
    <hr>
    
    <p>Halo, **<?php echo $nama; ?>**!</p>

    <ul>
        <li>Nama Lengkap: <?php echo $nama; ?></li>
        <li>Tanggal Lahir: <?php echo date('d F Y', strtotime($tgl_lahir_str)); ?></li>
        <li>Umur Anda:<?php echo $umur; ?> tahun**</li>
        <li>Pekerjaan:<?php echo $nama_pekerjaan; ?></li>
        <li>Estimasi Gaji Bulanan:<?php echo $gaji_rupiah; ?>**</li>
    </ul>

    <br>
    <a href="index.html">Kembali ke Form</a>

</body>
</html>

<?php
} else {
    // Jika diakses tanpa submit form
    header('Location: index.html');
    exit;
}
?>