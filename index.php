<?php
include "koneksi.php";
$data = mysqli_query($conn, "SELECT * FROM menu_seafood");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Restoran Seafood</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>🍤 Daftar Menu Seafood</h1>

    <a href="tambah.php" class="btn tambah">+ Tambah Menu</a>

    <a href="pesan.php" class="btn edit">🦐 Pemesanan</a>

    <a href="daftar_pesanan.php" class="btn tambah">📋 Daftar Pesanan</a>
>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Menu</th>
            <th>Harga</th>
            <th>Kategori</th>
            <th>Aksi</th>
        </tr>

        <?php $no=1; while($row = mysqli_fetch_assoc($data)) { ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $row['nama_menu'] ?></td>
            <td>Rp <?= number_format($row['harga']) ?></td>
            <td><?= $row['kategori'] ?></td>
            <td>
                <a href="edit.php?id=<?= $row['id'] ?>" class="btn edit">Edit</a>
                <a href="hapus.php?id=<?= $row['id'] ?>" class="btn hapus"
                   onclick="return confirm('Yakin hapus menu ini?')">
                   Hapus
                </a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>
