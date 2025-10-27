<?php
include('../koneksi.php');

$judul_berita = $_POST['judul_berita'];
$kategori = $_POST['idkategori'];
$isi_berita = $_POST['isi_berita'];
$tanggal = $_POST['tanggal'];
$nama_file   = $_FILES['gambar']['name'];
$nama_sementara = $_FILES['gambar']['tmp_name'];

$terupload = move_uploaded_file($nama_sementara, '../assets/img/' . $nama_file);

$sql = "INSERT INTO berita (judul_berita,idkategori,isi_berita,gambar,tanggal) 
VALUES ('$judul_berita','$kategori','$isi_berita','$nama_file','$tanggal')";

if (mysqli_query($koneksi, $sql)) {
    echo "<script>
    alert('Data berhasil ditambahkan');
    window.location.href='../index.php';
    </script>";
} else {
    echo "<script>
    alert('Gagal menambahkan data');
    window.location.href='../berita/tambah_berita.php';
    </script>";
}
