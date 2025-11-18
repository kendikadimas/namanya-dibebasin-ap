<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    echo "<h1> Hallo " . $_SESSION['nama'] . ", </h1>"; 
    ?>
    <h3>Selamat Datang di situs kami</h3>
    <?php
    echo "Umur anda : " . $_SESSION['umur'] . "tahun <br>";
    echo "Email anda : " . $_SESSION['email'] . "<br>";
    ?>
    <br>
</body>
</html>