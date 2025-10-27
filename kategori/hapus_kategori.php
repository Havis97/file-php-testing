<?php
include "../koneksi.php";

if (isset($_GET['idkategori']))
    $id_kategori = $_GET['idkategori'];

$hapus = mysqli_query($koneksi, "DELETE FROM kategori WHERE kategori='$id_kategori'");
if ($hapus) {
    echo "<script>
            alert('Data berhasil dihapus');
            window.location.href='../kategori/tampil_kategori.php';
        </script>";
} else {
    echo "<script>  
            alert('Data gagal dihapus');
            window.location.href='../kategori/tampil_kategori.php';
        </script>";
}
