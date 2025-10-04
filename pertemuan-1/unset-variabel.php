<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>unset variabel</title>
</head>
<body>
    <?php
     $nama = "hani";
     unset($nama); /*untuk menghapus variabel*/
     var_dump(isset($nama)); /*bernilai false karena variabel sudah dihapus*/
    ?>
</body>
</html>