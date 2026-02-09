<?php
include "koneksi.php";

$data = mysqli_query($conn, "
    SELECT pesanan.*, menu_seafood.nama_menu 
    FROM pesanan 
    JOIN menu_seafood ON pesanan.menu_id = menu_seafood.id
    ORDER BY tanggal DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daftar Pesanan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>📋 Daftar Pesanan Pelanggan</h1>

    <a href="pesan.php" class="btn tambah">+ Tambah Pesanan</a>
    <a href="index.php" class="btn edit">⬅ Kembali Menu</a>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Pelanggan</th>
            <th>No Meja</th>
            <th>Menu</th>
            <th>Jumlah</th>
            <th>Total</th>
            <th>Tanggal</th>
            <th>Aksi</th>
        </tr>

        <?php $no=1; while($row=mysqli_fetch_assoc($data)) { ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $row['nama_pelanggan'] ?></td>
            <td><?= $row['no_meja'] ?></td>
            <td><?= $row['nama_menu'] ?></td>
            <td><?= $row['jumlah'] ?></td>
            <td>Rp <?= number_format($row['total_harga']) ?></td>
            <td><?= $row['tanggal'] ?></td>

        <td>
            <a href="hapus_pesanan.php?id=<?= $row['id_pesanan'] ?>"
               class="btn hapus"
               onclick="return confirm('Yakin hapus pesanan ini?')">
               Hapus
            </a>
        </td>
    </tr>
        <?php } ?>
    </table>
</div>

</body>
</html>
