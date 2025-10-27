<?php include "../component/header.php"; ?>
<div class="container">
    <div class="row">
        <div class="mt-5 text-center">
            <h1 style="color: red;">
                INI ADALAH HALAMAN UTAMA BERITA
            </h1>
        </div>
        <div class="row">
            <table class="table table-striped">
                <thead>
                    <th>id</th>
                    <th>Judul Berita</th>
                    <th>Kategori Berita</th>
                    <th>Isi Berita</th>
                    <th>Gambar</th>
                    <th>Tanggal</th>
                    <th>AKSI</th>
                </thead>
                <?php
                include('../koneksi.php');
                $no = 1;
                $berita = mysqli_query($koneksi, "SELECT * FROM berita JOIN kategori ON berita.idkategori=kategori.idkategori ORDER BY id_berita asc");
                while ($item = mysqli_fetch_array($berita)) {
                ?>
                    <tbody>
                        <tr>
                            <td><?php echo $no++ ?></td>
                            <td><?php echo $item['judul_berita'] ?></td>
                            <td><?php echo $item['idkategori'] ?></td>
                            <td><?php echo $item['isi_berita'] ?></td>
                            <td><img src="../assets/img/<?php echo $item['gambar'] ?>" width="100px" alt="GAMBAR KOSONG"></td>
                            <td><?php echo $item['tanggal'] ?></td>
                            <td><a href="../berita/edit_berita.php echo $item['id_berita'] ?>"><button class="btn btn-warning btn-sm">EDIT</button></a></td>
                            <td><a href="../berita/hapus_berita.php echo $item['id_berita'] ?>"><button class="btn btn-danger btn-sm">HAPUS</button></a></td>
                        </tr>
                    <?php } ?>
                    </tbody>
            </table>
        </div>
    </div>
</div>
<?php include "../component/footer.php"; ?>