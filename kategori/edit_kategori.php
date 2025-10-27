<?php
include("../component/header.php");
include("../koneksi.php");

$kategori = $_GET['idkategori'];
$cari = mysqli_query($koneksi, "SELECT * FROM kategori WHERE idkategori = '$kategori'");
$item = mysqli_fetch_array($cari);
?>

<div class="container">
    <div class="row">
        <div class="mt-5 md-2">
            <div class="text-center allign-center">
                <h1>Form Upload Kategori</h1>
            </div>
            <div class="row">
                <form action="../kategori/prosesEdit_kategori.php" method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <input type="hidden" name="idkategori" value="<?= $item['idkategori'] ?>" required>
                        <label for="nm_kategori">Nama Kategori</label>
                        <input type="text" class="form-control" name="nm_kategori" id="nm_kategori" placeholder="Masukan Judul Berita Disini" value="<?= $item['nm_kategori'] ?>" required>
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