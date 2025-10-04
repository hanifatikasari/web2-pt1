<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>is null php</title>
</head>
<body>
    <?php
    $nama = "hani";
    $nama= null;

    $isNull = is_null($nama);
    var_dump($isNull);
    /*bernilai true karena benar bernilai kosong*/
    ?>
</body>
</html>