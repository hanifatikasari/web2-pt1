<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>constant php</title>
</head>
<body>
    <?php 
        define("AUTHOR", "hanifatikasari");
        define("VERSION", 1.0);
        echo AUTHOR;
        echo "<br>";
        echo VERSION;

        // AUTHOR nilainya "hanifatikasari"
        // VERSION nilainya 1.0
        // $author = "hanifatikasari"; 
        // bisa diubah kapan saja. Tapi konstanta dari define() tetap permanen.
    ?>
</body>
</html>