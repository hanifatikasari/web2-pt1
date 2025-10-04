<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>operasi array php</title>
</head>
<body>
    <?php 
        $prodi = ["Teknik Informatika", "Siste Informasi", "Bisnis Digital"];
        var_dump($prodi[0]);
        echo "<br>";

        $prodi[0] = "TI";
        var_dump($prodi);
        echo "<br>";
        
        unset($prodi[1]); //menghapus array di kolom 1
        var_dump($prodi);
        echo "<br>";

        $prodi[]="DKV"; /*menambah array*/
        var_dump($prodi);
        echo "<br>";
        var_dump(count($prodi)); /*menghitung jumlah array*/    
    ?>
</body>
</html>