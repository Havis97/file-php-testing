<?php
include("../component/header.php");
include "../koneksi.php";

$id_berita = $_GET['id_berita'];
$query = mysqli_query($koneksi, "SELECT * FROM berita WHERE id_berita='$id_berita'");
$data = mysqli_fetch_array($query);
?>

<div class="container">
    <div class="row">
        <div class="mt-5 md-2">
            <div class="text-center allign-center">
                <h1>Form Edit Berita</h1>
            </div>
            <div class="row">
                <form action="../berita/prosesEdit_berita.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id_berita" value="<?= $data['id_berita'] ?>">
                    <div class="form-group flex mt-2">
                        <label for="judul_berita">Judul Berita</label>
                        <input type="text" class="form-control" name="judul_berita" id="judul_berita"
                            value="<?= $data['judul_berita'] ?>" placeholder="Masukkan Judul Berita Disini" required>
                    </div>
                    <div class="form-group mt-2">
                        <label for="kategori_berita">Kategori</label>
                        <div class="">
                            <select name="idkategori" class="form-select" id="idkategori">
                                <option value="">PILIH KATEGORI</option>
                                <?php
                                include "../koneksi.php";
                                $kategori = mysqli_query($koneksi, "SELECT * FROM kategori");
                                while ($i = mysqli_fetch_array($kategori)) {
                                ?>
                                    <option value="<?= $i['idkategori'] ?>" <?= $i['idkategori'] == $data['idkategori'] ? 'selected' : '' ?>>
                                        <?= $i['nm_kategori'] ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group mt-2">
                        <label for="isi_berita">Isi Berita</label>
                        <input type="text" class="form-control" name="isi_berita" id="isi_berita" value="<?= $data['isi_berita'] ?>" placeholder="Masukkan Deskripsi/isi berita" required>
                    </div>
                    <div class="form-group mt-2">
                        <label for="">Upload Gambar</label>
                        <input type="file" class="form-control" name="gambar" id="gambar">
                        <p>Gambar saat ini: <img src="assets/img/<?= $data['gambar'] ?>" alt="Gambar Berita" width="100"></p>
                    </div>
                    <div class="form-group mt-2">
                        <label for="tanggal">Tanggal Upload</label>
                        <input type="date" class="form-control" name="tanggal" id="tanggal" value="<?= $data['tanggal'] ?>">
                    </div>
                    <div class="mt-3 text-center flex">
                        <button class="btn btn-success flex">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
include("../component/footer.php");
?>