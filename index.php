<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Produits et du Stock</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php
    require "connexion.php";

    $nb_produits = 0;
    $total_stock = 0;
    $nb_mouvements = 0;

    if ($conn) {
        $res_prod = mysqli_query($conn, "SELECT COUNT(*) AS total_prod, COALESCE(SUM(quantité_stock), 0) AS total_qt FROM produits");
        if ($res_prod && $row_prod = mysqli_fetch_assoc($res_prod)) {
            $nb_produits = $row_prod["total_prod"];
            $total_stock = $row_prod["total_qt"];
        }

        $res_hist = mysqli_query($conn, "SELECT COUNT(*) AS total_mouv FROM historique_stock");
        if ($res_hist && $row_hist = mysqli_fetch_assoc($res_hist)) {
            $nb_mouvements = $row_hist["total_mouv"];
        }
    }
    ?>

    <nav class="navbar">
        <a href="index.php" class="brand">📦 Gestion de Stock</a>
        <div class="nav-links">
            <a href="index.php" class="active">Accueil</a>
            <a href="liste.php">Produits</a>
            <a href="ajouter.php">+ Ajouter</a>
            <a href="bon_entree.php">Bon d'entrée</a>
            <a href="bon_sortie.php">Bon de sortie</a>
            <a href="historique.php">Historique</a>
        </div>
    </nav>

    <div class="container">
        <div class="page-header">
            <h1>Menu Principal</h1>
        </div>

        <?php if (!$conn): ?>
            <div class="alert alert-error">Erreur de connexion à la base de données.</div>
        <?php endif; ?>

        <div class="menu-grid">
            <a href="liste.php" class="menu-card">📋 Liste des produits</a>
            <a href="ajouter.php" class="menu-card">➕ Ajouter un produit</a>
            <a href="bon_entree.php" class="menu-card">📥 Bon d'entrée</a>
            <a href="bon_sortie.php" class="menu-card">📤 Bon de sortie</a>
            <a href="historique.php" class="menu-card">🕒 Historique des mouvements</a>
        </div>

        <!-- Partie mel louta lel aperçu rapide w ajout -->
        <div class="bottom-overview">
            <div class="bottom-overview-header">
                <h3>Aperçu rapide du stock</h3>
                <a href="ajouter.php" class="btn btn-success">+ Ajouter un nouveau produit</a>
            </div>

            <div class="stats-grid">
                <div class="stat-box">
                    <div class="stat-label">Total Produits</div>
                    <div class="stat-value"><?php echo $nb_produits; ?></div>
                </div>
                <div class="stat-box green">
                    <div class="stat-label">Quantité Totale en Stock</div>
                    <div class="stat-value"><?php echo $total_stock; ?></div>
                </div>
                <div class="stat-box amber">
                    <div class="stat-label">Mouvements Enregistrés</div>
                    <div class="stat-value"><?php echo $nb_mouvements; ?></div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>