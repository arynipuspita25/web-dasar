<?php
$nama = $_POST['nama'];
$alamat = $_POST['alamat'];
$bayar = $_POST['bayar'];

$dataKucing = explode("-", $_POST['kucing']);
$namaKucing = $dataKucing[0];
$hargaKucing = $dataKucing[1];

$totalTambahan = 0;

if(isset($_POST['tambahan'])){
    foreach($_POST['tambahan'] as $t){
        $data = explode("-", $t);
        $totalTambahan += $data[1];
    }
}

$total = $hargaKucing + $totalTambahan;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Hasil Adopsi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>🎉 Adopsi Berhasil!</h2>
<p>Terima kasih <?php echo $nama; ?> sudah mengadopsi <?php echo $namaKucing; ?> 🐱</p>

<hr>

Nama: <?php echo $nama; ?><br>
Kucing: <?php echo $namaKucing; ?><br>
Alamat: <?php echo $alamat; ?><br>
Metode Bayar: <?php echo $bayar; ?><br><br>

Harga Kucing: Rp <?php echo $hargaKucing; ?><br>
Tambahan: Rp <?php echo $totalTambahan; ?><br>
<b>Total: Rp <?php echo $total; ?></b><br><br>

<a href="index.html">
    <button>Kembali</button>
</a>

</body>
</html>