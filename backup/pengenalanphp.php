<!-- variabel -->
<!-- pengkondisian -->
<!-- perulangan -->

<?php

    // variable
    // string
    // $varString = "Yogie Ade Kurniawan";
    // integer
    $varInteger = 24;
    // float
    $varFloat = 3.14;
    // boolean
    $varBooleanTrue = true;
    $varBooleanFalse = false;
    // array numeric
    // key -> angka / numeric
    $arrayNumeric = ['Ghazy', 'Padang', 24];
    // array asosiatif
    // key -> string / nama
    $arrayAssoc = [
        // key => value
        'nama' => 'Ghazy Muhari Novrial',
        'asal' => 'Padang',
        'usia' => 24,
        'bekerja' => true,
    ];

    // conditional statement / pengkondisian

    // Contoh : ketika nilai > 8, maka lulus, jika tidak maka tidak lulus
    // operator perbandingan untuk tipe data bilangan
    // >= : besar dari atau sama dengan
    // <= : kecil dari atau sama dengan
    // < : kecil dari
    // > : besar dari
    // <> : tidak sama dengan
    // != : tidak sama dengan
    // !== : tidak sama dengan
    // == : sama dengan
    // === : sama dengan
    
    // if ...
    // if(kondisi){
    //     statement yang akan dilakukan jika kondisi benar
    // }
    // $nilai = 8;
    // if($nilai == 9){
    //     echo "Lulus";
    // }
    // Contoh : Jika nama adalah Ghazy, maka sapa Ghazy
    // $nama = 'Ghazy';
    // if($nama == 'Ghazy'){
    //     echo "Halo Ghazy";
    // }
    // $angka = 11;
    // if($angka != 10){
    //     echo "Benar";
    // }

    // if ... else ...
    // $nama = "Ghazi";
    // if($nama == "Ghazy"){
    //     echo "Anda adalah Ghazy";
    // }else{
    //     echo "Anda bukan Ghazy";
    // }

    // if ... elseif ... elseif ... else
    // $nilai = 65;
    // jika nilai >= 80, rank A
    // jika nilai >= 75, rank B
    // selain itu C
    // if($nilai >= 80){
    //     echo "A";
    // }elseif($nilai >= 75){
    //     echo "B";
    // }else{
    //     echo "C";
    // }

    // switch ... case
    // switch(variabel){
    //     case 1:
    //     case 2:
    //     default:
    // }
    // kode 1 : Senin
    // kode 2 : Selasa
    // kode 3 : Rabu
    // break
    // $kodeHari = 2;
    // switch($kodeHari){
    //     case 1:
    //         echo "Hari Senin";
    //         break;
    //     case 2:
    //         echo "Hari Selasa";
    //         break;
    //     case 3:
    //         echo "Hari Rabu";
    //         break;
    //     default:
    //         echo "Kode hari salah";
    // }

    // perulangan / looping
    // for loops -> paling sering
    // foreach -> paling sering (khusus tipe data array)
    // while ... do ...
    // do ... while ...
    // for(
    //     inisialsasi;
    //     batas perulangan;
    //     perubahan nilai inisialisasi
    // )
    // // cetak nilai 1 - 10
    // for($i = 1; $i <= 10; $i++){
    //     echo $i;
    //     echo "<br>";
    // }
    $arrayNumeric = ['Ghazy', 'Padang', 24, 10.5, "isi baru"];
    // for($i = 0; $i <= 3; $i++){
    //     echo $arrayNumeric[$i];
    //     echo "<br>";
    // }
    // foreach($arrayNumeric as $isiArray){
    //     echo $isiArray;
    //     echo "<br>";
    // }
    // while(kondisi){
    //     statement yang dilakukan
    //     perubahan pada nilai kondisi
    // }
    // $nilai = 1;
    // while($nilai <= 10){
    //     echo $nilai;
    //     echo "<br>";
    //     $nilai++;
    // }

    // $nama = 'Ghazy';
    // echo $nama;
    // echo "<br>";
    // $nama = 'Muhari';
    // echo $nama;
    // echo "<br>";
    
    // $bilangan = 1;
    // echo $bilangan;
    // echo "<br>";
    // // $bilangan = $bilangan + 2;
    // $bilangan-=6;
    // echo $bilangan;
    // echo "<br>";
    // $bilangan/=5;
    // echo $bilangan;
    // echo "<br>";

    // cetak 1 - 10, tapi tidak melakukan cetak angka 4
    for($i = 1; $i <= 10; $i++){
        echo "$i <br>";
    }


?>