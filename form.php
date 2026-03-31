<!DOCTYPE html>
<html>
<head>
    <title>Form Adopsi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Form Adopsi Kucing</h2>

<form action="hasil.php" method="POST">

Nama Lengkap:<br>
<input type="text" name="nama" placeholder="Masukkan nama lengkap"><br><br>

Kucing Pilihan:<br>
<select name="kucing">
    <option value="Joko-3000000">Joko (3000k)</option>
    <option value="Juminten-5000000">Juminten (5000k)</option>
    <option value="Iput-4000000">Iput (4000k)</option>
</select><br><br>

Alamat:<br>
<input type="text" name="alamat"><br><br>

Tambahan:<br>
<input type="checkbox" name="tambahan[]" value="Vaksin-600000"> Vaksin<br>
<input type="checkbox" name="tambahan[]" value="Snack-100000"> Snack<br><br>

Metode Pembayaran:<br>
<select name="bayar">
    <option>Qris</option>
    <option>Dana</option>
    <option>Gopay</option>
</select><br><br>

<button type="submit">Adopsi Sekarang</button>

</form>

</body>
</html>