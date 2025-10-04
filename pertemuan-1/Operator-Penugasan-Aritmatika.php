<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>operator penugasan aritmatika</title>
</head>
<body>
    <?php 
        $total = 0;
        $buah=20000;
        $sayuran=30000;
        $ayam=10000;

        $total += $buah; // $total = $total + $buah
        $total += $ayam; // $total = $total + $ayam
        $total += $sayuran; // $total = $total + $sayuran
        echo "Total Belanja : ".$total;
        echo "<br>";
        var_dump($total);
    ?>
</body>
</html>