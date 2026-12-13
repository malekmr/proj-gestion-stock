<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un produit</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php
    require "connexion.php";
    $message = "";
    $message_type = "";

    $id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
    if ($id <= 0) {
        die("ID de produit invalide.");
    }

    if ($_POST) {
        $nom = $_POST["nom"];
        $desc = $_POST["desc"];
        $prix = $_POST["prix"];
        $qs = $_POST["qs"];

        $r = "update produits set nom='$nom',description='$desc',prix='$prix',quantité_stock='$qs' where id_produit=$id";
        $res = mysqli_query($conn, $r);
        if ($res) {
            $message = "Produit modifié avec succès.";
            $message_type = "alert-success";
        } else {
            $message = "Erreur lors de la modification : " . mysqli_error($conn);
            $message_type = "alert-error";
        }
    }

    $rsel = "select * from produits where id_produit=$id";
    $ress = mysqli_query($conn, $rsel);
    $produit = mysqli_fetch_assoc($ress);
    ?>

    <nav class="navbar">
        <a href="index.php" class="brand">📦 Gestion de Stock</a>
        <div class="nav-links">
            <a href="index.php">Accueil</a>
            <a href="liste.php" class="active">Produits</a>
            <a href="ajouter.php">+ Ajouter</a>
            <a href="bon_entree.php">Bon d'entrée</a>
            <a href="bon_sortie.php">Bon de sortie</a>
            <a href="historique.php">Historique</a>
        </div>
    </nav>

    <div class="container">
        <div class="page-header">
            <h2>Modifier un produit</h2>
            <div>
                <a href="liste.php" class="back-link">← Liste des produits</a>
                <a href="index.php" class="back-link">Accueil</a>
            </div>
        </div>

        <?php if ($message !== ""): ?>
            <div class="alert <?php echo $message_type; ?>"><?php echo $message; ?></div>
        <?php endif; ?>

        <form action="" method="post">
            <div class="form-group">
                <label>Nom du produit :</label>
                <input type="text" name="nom" value="<?php echo $produit["nom"]; ?>" required>
            </div>

            <div class="form-group">
                <label>Description :</label>
                <textarea name="desc" rows="3"><?php echo $produit["description"]; ?></textarea>
            </div>

            <div class="form-group">
                <label>Prix :</label>
                <input type="number" name="prix" step="0.01" min="0" value="<?php echo $produit["prix"]; ?>" required>
            </div>

            <div class="form-group">
                <label>Quantité en stock :</label>
                <input type="number" name="qs" min="0" value="<?php echo $produit["quantité_stock"]; ?>" required>
            </div>

            <button type="submit">Enregistrer les modifications</button>
        </form>
    </div>
</body>
</html>