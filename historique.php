<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historique des mouvements</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php
    require "connexion.php";
    $r = "select id_historique,id_bon,id_produit,type_mouvement,quantité,date_mouvement from historique_stock ORDER BY date_mouvement DESC, id_historique DESC";
    $res = mysqli_query($conn, $r);
    ?>

    <nav class="navbar">
        <a href="index.php" class="brand">📦 Gestion de Stock</a>
        <div class="nav-links">
            <a href="index.php">Accueil</a>
            <a href="liste.php">Produits</a>
            <a href="ajouter.php">+ Ajouter</a>
            <a href="bon_entree.php">Bon d'entrée</a>
            <a href="bon_sortie.php">Bon de sortie</a>
            <a href="historique.php" class="active">Historique</a>
        </div>
    </nav>

    <div class="container">
        <div class="page-header">
            <h2>Historique des mouvements de stock</h2>
            <div>
                <a href="bon_entree.php" class="btn btn-success">+ Bon d'entrée</a>
                <a href="index.php" class="back-link">← Retour à l'accueil</a>
            </div>
        </div>

        <?php if (!$res): ?>
            <div class="alert alert-error">Erreur lors du chargement de l'historique : <?php echo mysqli_error($conn); ?></div>
        <?php elseif (mysqli_num_rows($res) === 0): ?>
            <div class="alert">Aucun mouvement de stock enregistré pour le moment.</div>
        <?php else: ?>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>ID Produit</th>
                            <th>Type de mouvement</th>
                            <th>Quantité</th>
                            <th>N° Bon</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($res)): ?>
                            <tr>
                                <td><?php echo $row["id_historique"]; ?></td>
                                <td><?php echo $row["id_produit"]; ?></td>
                                <td><?php echo $row["type_mouvement"]; ?></td>
                                <td><?php echo $row["quantité"]; ?></td>
                                <td><?php echo $row["id_bon"]; ?></td>
                                <td><?php echo $row["date_mouvement"]; ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>