<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>looping php</title>
</head>
<body>
    <?php 
        echo "<h3>Perulangan dengan for</h3>";
        for ($i=0; $i <= 10; $i++) { 
            echo "Perulangan ke-$i <br>";
        }

        echo "<h3>Perulangan dengan while</h3>";
        $j = 1;
        while ($j <= 10) {
            echo "Perulangan ke-$j <br>";
            $j++;
        }

        echo "<h3>Perulangan dengan do...while</h3>";
        $k = 0;
        do {
            echo "Perulangan ke-$k <br>";
            $k++;
        } while ($k <10);

        echo "<h3>Perulangan dengan foreach</h3>";
        $warna = ["merah", "kuning", "hijau", "biru"];
        foreach ($warna as $w) {
            echo "Warna : $w <br>";
        }
    ?>
    
</body>
</html>