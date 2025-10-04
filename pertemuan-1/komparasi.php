<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>komparasi/perbandingan php</title>
</head>
<body>
    <?php 
        $nilai=80;
        if ($nilai>=70){
            echo "Lulus";
        } else {
            echo "Tidak Lulus";
        }

        echo "<br>";

        $nilai=0;
        $nilai=75;
        if ($nilai>=90){
            echo "A";
        } elseif($nilai>=80){
            echo"B";
        } elseif($nilai>=70){
            echo"C";
        } else {
            echo"D";
        }
    ?>
</body>
</html>