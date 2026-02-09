<?php
include "koneksi.php";

$menu = mysqli_query($conn, "SELECT * FROM menu_seafood");

if(isset($_POST['pesan'])) {
    $nama = $_POST['nama'];
    $meja = $_POST['meja'];
    $menu_id = $_POST['menu_id'];
    $jumlah = $_POST['jumlah'];

    $ambilMenu = mysqli_query($conn, "SELECT * FROM menu_seafood WHERE id='$menu_id'");
    $dataMenu = mysqli_fetch_assoc($ambilMenu);

    $total = $dataMenu['harga'] * $jumlah;

    mysqli_query($conn, "INSERT INTO pesanan 
        VALUES('', '$nama', '$meja', '$menu_id', '$jumlah', '$total', NOW())");

    header("Location: daftar_pesanan.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pemesanan Seafood</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>🦐 Form Pemesanan Pelanggan</h1>

    <form method="POST">

        <label>Nama Pelanggan</label>
        <input type="text" name="nama" required>

        <label>Nomor Meja</label>
        <input type="number" name="meja" required>

        <label>Pilih Menu</label>
        <select name="menu_id" required>
            <option value="">-- Pilih Menu Seafood --</option>
            <?php while($row = mysqli_fetch_assoc($menu)) { ?>
                <option value="<?= $row['id'] ?>">
                    <?= $row['nama_menu'] ?> - Rp <?= number_format($row['harga']) ?>
                </option>
            <?php } ?>
        </select>

        <label>Jumlah Pesanan</label>
        <input type="number" name="jumlah" required>

        <button type="submit" name="pesan" class="btn tambah">
            Pesan Sekarang
        </button>
    </form>
</div>

</body>
</html>
