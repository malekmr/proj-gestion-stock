<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des produits</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php
    require_once "connexion.php";
    $r = "select id_produit,nom,description,prix,quantité_stock FROM produits ORDER BY id_produit DESC";
    $res = mysqli_query($conn, $r);
    if (!$res) {
        die("Erreur lors de la récupération des produits : " . mysqli_error($conn));
    }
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
            <h2>Liste des produits</h2>
            <div>
                <a href="ajouter.php" class="btn btn-success">+ Ajouter un produit</a>
                <a href="index.php" class="back-link">← Accueil</a>
            </div>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Description</th>
                        <th>Prix</th>
                        <th>Quantité en stock</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($res)): ?>
                        <tr>
                            <td><?php echo $row["id_produit"]; ?></td>
                            <td><?php echo $row["nom"]; ?></td>
                            <td><?php echo $row["description"]; ?></td>
                            <td><?php echo $row["prix"]; ?></td>
                            <td><?php echo $row["quantité_stock"]; ?></td>
                            <td>
                                <a href="modifier.php?id=<?php echo $row["id_produit"]; ?>" class="btn btn-edit">Modifier</a>
                                <a href="supprimer.php?id=<?php echo $row["id_produit"]; ?>" class="btn btn-danger" onclick="return confirm('Supprimer ce produit ?');">Supprimer</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>