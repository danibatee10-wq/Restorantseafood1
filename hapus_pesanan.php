<?php
include "koneksi.php";

// Pastikan ada parameter id
if(isset($_GET['id']) && !empty($_GET['id'])) {

    $id = intval($_GET['id']); // pastikan id berupa angka

    // Cek apakah pesanan dengan id itu ada
    $cek = mysqli_query($conn, "SELECT * FROM pesanan WHERE id_pesanan='$id'");

    if(mysqli_num_rows($cek) > 0){
        // Hapus pesanan
        $hapus = mysqli_query($conn, "DELETE FROM pesanan WHERE id_pesanan='$id'");

        if($hapus){
            echo "<script>
                alert('Pesanan berhasil dihapus!');
                window.location='daftar_pesanan.php';
            </script>";
        } else {
            // Tampilkan error MySQL kalau gagal
            $error = mysqli_error($conn);
            echo "<script>
                alert('Pesanan gagal dihapus! Error: $error');
                window.location='daftar_pesanan.php';
            </script>";
        }

    } else {
        // Kalau id tidak ditemukan
        echo "<script>
            alert('Pesanan tidak ditemukan!');
            window.location='daftar_pesanan.php';
        </script>";
    }

} else {
    // Kalau id tidak dikirim
    echo "<script>
        alert('ID pesanan tidak valid!');
        window.location='daftar_pesanan.php';
    </script>";
}
?>
