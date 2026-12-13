<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php 
    require"connexion.php";
    $id=$_GET["id"];
    $r="delete from produits where id_produit=$id";
    if(mysqli_query($conn,$r)){
        header("location: liste.php"); //yrajjaa el user ll page lokhra
        exit; //ywa9ef execution 
    }else{
        echo"erreur lors de la suppression ".mysqli_error($conn);
    }
    ?>
</body>
</html>