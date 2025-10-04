<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>operator perbandingan</title>
</head>
<body>
    <?php 
        var_dump(1 == "1"); // true, karena nilai sama
        echo "<br>";
        var_dump(1 === "1"); // false, karena tipe data berbeda
        echo "<br>";    
        var_dump(1 != "1"); // false, karena nilai sama
        echo "<br>";
        var_dump(1 !== "1"); // true, karena tipe data berbeda
        echo "<br>";
        var_dump(1 < 2); // true
        echo "<br>";
        var_dump(10 >= 2); // true
        echo "<br>";
        var_dump(1 <=> 2); // -1, karena 1 lebih kecil dari 2
        echo "<br>";
        var_dump(2 <=> 2); // 0, karena 2 sama dengan 2
        echo "<br>";    
        var_dump(30 <=> 2); // 1, karena 30 lebih besar dari 2
    ?>
</body>
</html>