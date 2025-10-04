<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Array php</title>
</head>
<body>
    <?php
        $values = array (1, 2, 3, 4);
        $prodi = ["SI", "TI", "BD"];
        var_dump($values);
        echo "<br>";
        var_dump ($prodi);

         echo"<br>=================== <br>";
        $buah = array("Apel", "semangka", "jeruk");
        echo $buah[0];  // menampilkan apel
        echo "<br>";
        echo $buah[1];  // menampilkan semangka

        echo"<br>=================== <br>";
        echo" tiket film : ";
        $list = array (
            "1" => "avengers",
            "2" => "spiderman",
            "3" => "batman");
        echo $list[2]; // menampilkan spiderman
        echo "<br>";
        echo" harga tiket film : ";
        $film = [
            "avengers"=> 30000,
            "spiderman"=> 25000,
            "batman"=> 20000
        ];
        echo $film["spiderman"]; // menampilkan 25000
    ?>
</body>
</html>