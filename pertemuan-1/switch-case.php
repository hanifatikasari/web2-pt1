<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>switch case php</title>
</head>
<body>
    <?php 
        switch($warnFavorit = "biru"){
            case "biru":
                echo "warna favorit anda adalah biru!";
                break;

            case "merah":
                echo "warna favorit anda adalah merah!";
                break;

            case "kuning":
                echo "warna favorit anda adalah kuning!";
                break;

            default:
                echo "warna favorit anda bukan biru, merah, atau kuning!";
        }
    ?>
</body>
</html>