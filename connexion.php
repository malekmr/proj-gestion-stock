<?php
    $host = "localhost";
    $user = "root";
    $password = ""; 
    $dbname = "bd_gestion_stock";
    $conn = mysqli_connect($host, $user, $password, $dbname);
    if (!$conn) {
        die("Erreur de connexion : " . mysqli_connect_error());
    }
    mysqli_set_charset($conn, "utf8mb4");
?>
