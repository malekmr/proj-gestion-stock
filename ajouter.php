<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un produit</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <a href="index.php" class="brand">📦 Gestion de Stock</a>
        <div class="nav-links">
            <a href="index.php">Accueil</a>
            <a href="liste.php">Produits</a>
            <a href="ajouter.php" class="active">+ Ajouter</a>
            <a href="bon_entree.php">Bon d'entrée</a>
            <a href="bon_sortie.php">Bon de sortie</a>
            <a href="historique.php">Historique</a>
        </div>
    </nav>

    <div class="container">
        <div class="page-header">
            <h2>Ajouter un produit</h2>
            <a href="index.php" class="back-link">← Retour à l'accueil</a>
        </div>

        <form action="" method="post">
            <div class="form-group">
                <label>Nom du produit :</label>
                <input type="text" name="nom" required>
            </div>

            <div class="form-group">
                <label>Description :</label>
                <textarea name="desc" rows="3"></textarea>
            </div>

            <div class="form-group">
                <label>Prix :</label>
                <input type="number" name="prix" step="0.01" min="0" required>
            </div>

            <div class="form-group">
                <label>Quantité initiale en stock :</label>
                <input type="number" name="qs" min="0" value="0" required>
            </div>

            <button type="submit" class="btn-success">Enregistrer</button>
        </form>

        <?php
        require "connexion.php";
        if ($_POST) {
            $nom = $_POST["nom"];
            $desc = $_POST["desc"];
            $prix = $_POST["prix"];
            $qs = $_POST["qs"];

            if ($nom == "" || $prix < 0 || $qs < 0) {
                echo '<div class="alert alert-error">Erreur : vérifiez les données saisies.</div>';
            } else {
                $r = "insert into produits (nom,description,prix,quantité_stock) values ('$nom','$desc','$prix','$qs')";
                $res = mysqli_query($conn, $r);
                if ($res) {
                    echo '<div class="alert alert-success">Produit ajouté avec succès.</div>';
                } else {
                    echo '<div class="alert alert-error">Erreur lors de l\'ajout : ' . mysqli_error($conn) . '</div>';
                }
            }
        }
        ?>

        <br>
        <a href="liste.php" class="back-link">Voir la liste des produits</a>
    </div>
</body>
</html>