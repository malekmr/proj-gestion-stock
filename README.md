# 📦 Application de Gestion des Produits et du Stock

Projet académique réalisé en classe dans le cadre du cours de Développement Web (PHP / MySQL). Cette application web permet de gérer un catalogue de produits, de suivre les mouvements d'entrée et de sortie de stock, et de consulter l'historique complet des opérations.

---

## ✨ Fonctionnalités principales

* **Tableau de bord (`index.php`) :** Navigation centralisée et aperçu rapide des statistiques (nombre total de produits, quantité globale en stock, total des mouvements).
* **Gestion des produits (`liste.php`, `ajouter.php`, `modifier.php`, `supprimer.php`) :**
  * Affichage de la liste complète des produits (nom, description, prix, quantité en stock).
  * Ajout d'un nouveau produit avec stock initial.
  * Modification et suppression d'un produit existant.
* **Gestion des mouvements de stock (`bon_entree.php`, `bon_sortie.php`) :**
  * Enregistrement des bons d'entrée avec incrémentation automatique du stock.
  * Enregistrement des bons de sortie avec vérification de la disponibilité du stock avant décrémentation.
* **Historique des mouvements (`historique.php`) :** Traçabilité chronologique de toutes les entrées et sorties (numéro de bon, produit concerné, quantité, date et heure).

---

## 🛠️ Technologies utilisées

* **Back-end :** PHP (extension `mysqli`)
* **Base de données :** MySQL / MariaDB (`bd_gestion_stock`)
* **Front-end :** HTML5, CSS3 (interface responsive et barre de navigation unifiée)
* **Environnement local :** XAMPP / WAMP

---

## 📁 Structure du projet

```text
proj-gestion-stock/
├── index.php          # Page d'accueil et aperçu statistique
├── connexion.php      # Configuration de la connexion à la base de données
├── liste.php          # Liste des produits avec actions (Modifier / Supprimer)
├── ajouter.php        # Formulaire d'ajout d'un produit
├── modifier.php       # Formulaire de modification d'un produit
├── supprimer.php      # Suppression d'un produit
├── bon_entree.php     # Création d'un bon d'entrée en stock
├── bon_sortie.php     # Création d'un bon de sortie de stock
├── historique.php     # Journal des mouvements de stock
└── style.css          # Feuille de style globale
