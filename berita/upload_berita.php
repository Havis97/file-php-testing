<?php
include("../component/header.php");
?>

<div class="container">
    <div class="row">
        <div class="mt-5 md-2">
            <div class="text-center allign-center">
                <h1>Form Upload Berita</h1>
            </div>
            <div class="row">
                <form action="../berita/tambah_berita.php" method="post" enctype="multipart/form-data">
                    <div class="form-group flex  mt-2">
                        <label for="judul_berita">Judul Berita</label>
                        <input type="text" class="form-control" name="judul_berita" id="judul_berita" placeholder="Masukan Judul Berita Disini" required>
                    </div>
                    <div class="form-group mt-2">
                        <label for="id_kategori">Kategori</label>
                        <div class="">
                            <select name="idkategori" class="form-select" id="">
                                <option value="">PILIH KATEGORI</option>
                                <?php
                                include "../koneksi.php";
                                $kategori = mysqli_query($koneksi, "SELECT * FROM kategori");
                                while ($i = mysqli_fetch_array($kategori)) {
                                ?>
                                    <option value="<?= $i['idkategori'] ?>"><?= $i['nm_kategori'] ?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group mt-2">
                        <label for="isi_berita">ISI Berita</label>
                        <input type="text" class="form-control" name="isi_berita" id="isi_berita" placeholder="Masukan Deskripsi/isi berita" required>
                    </div>
                    <div class="form-group mt-2">
                        <label for="">Upload Gambar</label>
                        <input type="file" class="form-control" name="gambar" id="gambar" required>
                    </div>
                    <div class="form-group mt-2">
                        <label for="tanggal">Tanggal Upload</label>
                        <input type="date" class="form-control" name="tanggal" id="tanggal">
                    </div>
                    <div class="mt-3 text-center flex">
                        <button class="btn btn-success flex">Upload</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php
include("../component/footer.php");
?>