<?php include "../component/header.php"; ?>
<div class="container">
    <div class="row">
        <div class="mt-5 text-center">
            <h1 style="color: red;">
                KATEGORI YANG TERSEDIA
            </h1>
        </div>
        <div class="row">
            <table class="table table-striped">
                <!-- <button class="btn btn-primary">
                    <a href="upload_kategori.php"></a>Tambah Kategori
                </button> -->
                <thead>
                    <th>NO</th>
                    <th>NAMA KATEGORI</th>
                    <th>AKSI</th>
                </thead>
                <tbody>
                    <?php
                    include "../koneksi.php";
                    $no = 1;
                    $kategori = mysqli_query($koneksi, "SELECT * FROM kategori ORDER BY idkategori ASC");
                    while ($item = mysqli_fetch_array($kategori)) {
                    ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= $item['nm_kategori'] ?></td>
                            <td><a href="../kategori/edit_kategori.php $item['idkategori'] ?>"><button class="btn btn-warning btn-sm">EDIT</button></a></td>
                            <td><a href="../kategori/hapus_kategori.php $item['idkategori'] ?>"><button class="btn btn-danger btn-sm">HAPUS</button></a></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include "../component/footer.php"; ?>

<!-- php echo itu sama artinya dengan simbol "=" -->