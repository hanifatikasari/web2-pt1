<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>membuat map array PHP</title>
</head>
<body>
    <?php 
    // 2 tipe penulisan map array
        $hani = array (
            "id" => "hani",
            "nama" => "hanifatikasari",
            "age" => 19
        );

        $sila = [
            "id" => "sila",
            "nama" => "sila susila",
            "age" => 23
        ];
        var_dump($hani);
        echo "<br>";
        var_dump($sila);
    ?>
</body>
</html>