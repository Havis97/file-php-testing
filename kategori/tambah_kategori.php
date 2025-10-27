<?php
include "../koneksi.php";
$nama_kategori = $_POST['nama_kategori'];

$tambah = mysqli_query($koneksi, "INSERT INTO kategori (nm_kategori)
VALUES ('$nama_kategori')");

if ($tambah) {
    echo "<script>
    alert('Data berhasil ditambahkan')
    window.location.href='../kategori/tampil_kategori.php'
    </script>";
} else {
    echo "<script>
    alert('Data gagal ditambahkan')
    window.location.href='../kategori/tambah_kategori.php'
    </script>";
}
