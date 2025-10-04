<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    function hitungDiskon($harga, $diskonPersen){
        return $harga - ($harga * $diskonPersen / 100);
    }

    $totalBelanja = 200000;
    $diskon = 10; // 10%
    $hargaAkhir = hitungDiskon($totalBelanja, $diskon);

    echo "Harga akhir: Rp " . $hargaAkhir;
?>
</body>
</html>