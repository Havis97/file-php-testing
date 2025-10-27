<?php
include "../koneksi.php";

$id_berita = $_POST['id_berita'];
$judul_berita = $_POST['judul_berita'];
$kategori = $_POST['idkategori'];
$isi_berita = $_POST['isi_berita'];
$tanggal = $_POST['tanggal'];

$nama_file = $_FILES['gambar']['name'];
$nama_sementara = $_FILES['gambar']['tmp_name'];

if (!empty($nama_file)) {
    // Jika file gambar diunggah, lakukan upload dan update gambar
    $terupload = move_uploaded_file($nama_sementara, 'assets/img/' . $nama_file);
    $sql = "UPDATE berita SET judul_berita='$judul_berita', idkategori='$kategori', isi_berita='$isi_berita', gambar='$nama_file', tanggal='$tanggal' WHERE id_berita='$id_berita'";
} else {
    // Jika tidak ada gambar baru yang diunggah, hanya update data teks
    $sql = "UPDATE berita SET judul_berita='$judul_berita', idkategori='$kategori', isi_berita='$isi_berita', tanggal='$tanggal' WHERE id_berita='$id_berita'";
}

if (mysqli_query($koneksi, $sql)) {
    echo "<script>
    alert('Data berhasil diperbarui');
    window.location.href='../index.php';
    </script>";
} else {
    echo "<script>
    alert('Gagal memperbarui data: " . mysqli_error($koneksi) . "');
    window.location.href='../berita/edit_berita.php?id_berita=$id_berita';
    </script>";
}
