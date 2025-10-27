<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Halaman Target Form</h1>
    <p>Email anda : <?php echo $_POST["Email"]; ?></p>
    <p>Password anda : <?php echo $_POST["Password"]; ?></p>
    <p>Nama anda : <?php echo $nama; ?></p>
    <a href="index.php">Kembali</a>
    <?php
        include "externalvariable.php";
    ?>
</body>
</html>