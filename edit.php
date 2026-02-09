<?php
include "koneksi.php";

$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM menu_seafood WHERE id='$id'");
$row = mysqli_fetch_assoc($data);

if(isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $kategori = $_POST['kategori'];

    mysqli_query($conn, "UPDATE menu_seafood 
                         SET nama_menu='$nama', harga='$harga', kategori='$kategori'
                         WHERE id='$id'");
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Menu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>✏ Edit Menu</h1>

    <form method="POST">
        <label>Nama Menu</label>
        <input type="text" name="nama" value="<?= $row['nama_menu'] ?>" required>

        <label>Harga</label>
        <input type="number" name="harga" value="<?= $row['harga'] ?>" required>

        <label>Kategori</label>
        <input type="text" name="kategori" value="<?= $row['kategori'] ?>" required>

        <button type="submit" name="update" class="btn edit">Update</button>
    </form>
</div>

</body>
</html>