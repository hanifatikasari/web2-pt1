<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>operator logika php</title>
</head>
<body>
    <?php 
        var_dump(true && true); // true, krna kedua nilai true
        echo "<br>";
        var_dump(false && false); // false, krna kedua nilai false
        echo "<br>";
        var_dump(true and false); // false, krna salah satu nilai false
        echo "<br>";    
        var_dump(false || true); // true, krna salah satu nilai true
        echo "<br>";
        var_dump(false or false); // false, krna kedua nilai false
        echo "<br>";
        var_dump(true xor false); // true, krna salah satu nilai true
        echo "<br>";
        var_dump(!true); // false, krna negasi dari true
        echo "<br>";
        var_dump(!false); // true, krna negasi dari false
    ?>
</body>
</html>