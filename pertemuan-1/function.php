<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>function php</title>
</head>
<body>
    <?php 
    // 1. Membuat Function di PHP
        function salam(){
            echo"Assalamualaikum Wr. Wb.";
        }

    //  2. memanggil function salam 
        salam(); //output: Assalamualaikum Wr. Wb.

    // 3. fungsi dengan parameter
        function rumusPersegiPanjang($panjang, $lebar){
           return $panjang * $lebar;
        }
        $luas = rumusPersegiPanjang(10, 5);
        echo "<br>Luas persegi panjang: $luas cm"; //output: Luas persegi panjang akan bernilai 50

    // 4. fungsi dengan multiple parameter
        function biodata($nama, $umur, $alamat){
            echo "<br>Perkenalkan, nama saya ".$nama.", umur saya ".$umur." tahun, alamat saya di ".$alamat;
        }   
        biodata("Hanifatikasari", 19, "Jalan Merdeka No. 1"); //output: Perkenalkan, nama saya Hanifatikasari, umur saya 19 tahun, alamat saya di Jalan Merdeka No. 1

    // 5. fungsi dengan nilai default
        function setUmur ($umur = 25){
            echo "<br>Umur saya adalah $umur tahun";
        }
        setUmur(); //output: Umur saya adalah 25 tahun/default 
        setUmur(30); //output: Umur saya adalah 30 tahun

    // 6. fungsi dengan return value
        function penjumlahan($a, $b){
            return $a + $b;
        }
        $hasil = penjumlahan(10, 20);
        echo "<br>Hasil penjumlahan: $hasil"; //output: Hasil penjumlahan: 30

    // 7. fungsi rekursif
        function faktorial($n){
            if($n <= 1){
                return 1;
            } else {
                return $n * faktorial($n - 1);
            }
        }
        $angka = 5;
        $hasilFaktorial = faktorial($angka);
        echo "<br>Faktorial dari $angka adalah $hasilFaktorial"; //output: Faktorial dari 5 adalah 120

    ?>
</body>
</html>