<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>array di dalam array</title>
</head>
<body>
    <?php 
       $hani = array (
            "id" => "hani",
            "nama" => "hanifatikasari",
            "age" => 19,
            "homebase" => [
                "prodi" => "Sistem Informasi",
                "fakultas" => "FTI"
            ]
        );
        var_dump($hani);

        echo "<br>========= array multidimensi =========<br>";
        $mhs = [
            [ "John", 20, "Sistem Informasi" ],
            [ "Jane", 25, "Teknik Informatika" ],
            [ "Alice", 28, "manajemen" ]
        ];
        echo $mhs[0][1]; // Output: 20
        echo "<br>";
        echo $mhs[1][0]; // Output: Jane
        echo "<br>";
        echo $mhs[2][2]; // Output: manajemen

    ?>
</body>
</html>