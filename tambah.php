<?php
include "koneksi.php";

if(isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $kategori = $_POST['kategori'];

    mysqli_query($conn, "INSERT INTO menu_seafood VALUES('', '$nama', '$harga', '$kategori')");
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Menu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>➕ Tambah Menu Seafood</h1>

    <form method="POST">
        <label>Nama Menu</label>
        <input type="text" name="nama" required>

        <label>Harga</label>
        <input type="number" name="harga" required>

        <label>Kategori</label>
        <input type="text" name="kategori" required>

        <button type="submit" name="simpan" class="btn tambah">Simpan</button>
    </form>
</div>

</body>
</html>
