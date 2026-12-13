<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bon de sortie</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php
    require "connexion.php";
    $message = "";
    $message_type = "";

    if ($_POST) {
        $id = $_POST["id_produit"];
        $qt = $_POST["qt"];

        if ($qt > 0) {
            $r = "select quantité_stock from produits where id_produit=$id";
            $resp = mysqli_query($conn, $r);
            $prod = mysqli_fetch_assoc($resp);
            $stock_actuel = $prod["quantité_stock"];

            if ($prod && $stock_actuel >= $qt) {
                $r_bon = "INSERT INTO Bons_sortie (date_sortie) values (NOW())";
                if (mysqli_query($conn, $r_bon)) {
                    $id_bon = mysqli_insert_id($conn);
                    $rstock = "update produits set quantité_stock=quantité_stock-$qt where id_produit=$id";
                    mysqli_query($conn, $rstock);
                    $rhist = "insert into historique_stock (id_bon,id_produit,type_mouvement,quantité,date_mouvement) values ($id_bon,$id, 'sortie',$qt, NOW())";
                    mysqli_query($conn, $rhist);
                    $message = "Bon de sortie enregistré et stock mis à jour avec succès.";
                    $message_type = "alert-success";
                } else {
                    $message = "Erreur lors de la création du bon de sortie : " . mysqli_error($conn);
                    $message_type = "alert-error";
                }
            } else {
                $message = "Stock insuffisant pour effectuer cette sortie.";
                $message_type = "alert-error";
            }
        } else {
            $message = "La quantité doit être supérieure à 0.";
            $message_type = "alert-error";
        }
    }

    $rf = "select id_produit,nom,quantité_stock from produits";
    $produits_result = mysqli_query($conn, $rf);
    ?>

    <nav class="navbar">
        <a href="index.php" class="brand">📦 Gestion de Stock</a>
        <div class="nav-links">
            <a href="index.php">Accueil</a>
            <a href="liste.php">Produits</a>
            <a href="ajouter.php">+ Ajouter</a>
            <a href="bon_entree.php">Bon d'entrée</a>
            <a href="bon_sortie.php" class="active">Bon de sortie</a>
            <a href="historique.php">Historique</a>
        </div>
    </nav>

    <div class="container">
        <div class="page-header">
            <h2>Bon de sortie</h2>
            <a href="index.php" class="back-link">← Retour à l'accueil</a>
        </div>

        <?php if ($message !== ""): ?>
            <div class="alert <?php echo $message_type; ?>"><?php echo $message; ?></div>
        <?php endif; ?>

        <form action="bon_sortie.php" method="post">
            <div class="form-group">
                <label>Produit :</label>
                <select name="id_produit" required>
                    <option value="">-- Choisir un produit --</option>
                    <?php
                    while ($row = mysqli_fetch_assoc($produits_result)) {
                        echo "<option value='" . $row["id_produit"] . "'>"
                            . $row["nom"] . " (Stock : " . $row["quantité_stock"] . ")"
                            . "</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label>Quantité à retirer :</label>
                <input type="number" name="qt" min="1" required>
            </div>

            <button type="submit">Enregistrer la sortie</button>
        </form>

        <br>
        <a href="liste.php" class="back-link">Retour à la liste des produits</a>
    </div>
</body>
</html>