<?php
include "../koneksi.php";
// $id_kategori = $_GET['id_kategori'];
$kategori = $_POST['idkategori'];
$nama_kategori = $_POST['nm_kategori'];

$update = mysqli_query($koneksi, "UPDATE kategori SET nm_kategori='$nama_kategori' WHERE idkategori='$id_kategori'");

//cek apakah ada perubahan di database
if (mysqli_affected_rows($koneksi)) {
    echo "<script>
        alert('Data berhasil diupdate');
        window.location.href='../kategori/tampil_kategori.php';
    </script>";
} else {
    echo "<script>
        alert('Data gagal diupdate');
        window.location.href='../kategori/edit_kategori.php?id_kategori=$id_kategori';
    </script>";
}
