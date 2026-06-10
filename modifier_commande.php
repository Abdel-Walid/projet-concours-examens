<?php
session_start();

$message_erreur = "";
$commande = null;
$id = intval($_GET['id'] ?? $_POST['id'] ?? 0);

$bdd = null;
// --- Connexion ---
try {
    $bdd = new PDO('mysql:host=localhost;dbname=concours;charset=utf8', 'root', '');
    $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    try {
        $bdd = new PDO('mysql:host=localhost;port=3308;dbname=concours;charset=utf8', 'root', '');
        $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e2) {
        $message_erreur = "Erreur de connexion : " . $e2->getMessage();
    }
}

if ($bdd !== null && $id > 0) {
    // Si le formulaire de modification est soumis
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nom_client = trim($_POST['nom_client'] ?? '');
        $produit = trim($_POST['produit'] ?? '');
        $quantite = intval($_POST['quantite'] ?? 0);
        $prix_unitaire = floatval($_POST['prix_unitaire'] ?? 0);

        if (!empty($nom_client) && !empty($produit) && $quantite > 0 && $prix_unitaire > 0) {
            try {
                $montant = $quantite * $prix_unitaire;
                $update = $bdd->prepare("UPDATE commandes SET nom_client = :nom_client, produit = :produit, quantite = :quantite, prix_unitaire = :prix_unitaire, montant = :montant WHERE id = :id");
                $update->execute([
                    'nom_client' => $nom_client,
                    'produit' => $produit,
                    'quantite' => $quantite,
                    'prix_unitaire' => $prix_unitaire,
                    'montant' => $montant,
                    'id' => $id
                ]);
                $_SESSION['message_succes'] = "✏️ La commande #" . $id . " a bien été mise à jour !";
                header("Location: liste_commande.php");
                exit();
            } catch (PDOException $e) {
                $message_erreur = "Erreur lors de la mise à jour : " . $e->getMessage();
            }
        } else {
            $message_erreur = "Champs invalides.";
        }
    }

    // Charger les infos actuelles de la commande pour le formulaire
    try {
        $recup = $bdd->prepare("SELECT * FROM commandes WHERE id = :id");
        $recup->execute(['id' => $id]);
        $commande = $recup->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $message_erreur = "Erreur de récupération : " . $e->getMessage();
    }
}

if (!$commande) {
    die("Commande introuvable.");
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier la Commande</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', sans-serif; }
        body { background: #f0f4f8; color: #1e293b; }
        .form-container { max-width: 600px; margin: 50px auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        h1 { color: #0f172a; margin-bottom: 25px; font-size: 24px; text-align: center; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 6px; font-weight: 600; color: #334155; }
        .form-control { width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 6px; }
        .btn-send { width: 100%; padding: 12px; background: #f59e0b; color: white; border: none; border-radius: 6px; font-size: 16px; font-weight: 600; cursor: pointer; }
        .alert-error { padding: 12px; background: #fee2e2; color: #991b1b; border-radius: 6px; margin-bottom: 20px; }
    </style>
</head>
<body>

<div class="form-container">
    <h1>✏️ Modifier la Commande #<?= $commande['id'] ?></h1>

    <?php if (!empty($message_erreur)): ?>
        <div class="alert alert-error"><?= htmlspecialchars($message_erreur) ?></div>
    <?php endif; ?>

    <form action="modifier_commande.php" method="POST">
        <input type="hidden" name="id" value="<?= $commande['id'] ?>">

        <div class="form-group">
            <label>Nom du Client</label>
            <input type="text" name="nom_client" class="form-control" required value="<?= htmlspecialchars($commande['nom_client']) ?>">
        </div>

        <div class="form-group">
            <label>Produit</label>
            <input type="text" name="produit" class="form-control" required value="<?= htmlspecialchars($commande['produit']) ?>">
        </div>

        <div class="form-group">
            <label>Quantité</label>
            <input type="number" name="quantite" class="form-control" required min="1" value="<?= htmlspecialchars($commande['quantite']) ?>">
        </div>

        <div class="form-group">
            <label>Prix Unitaire</label>
            <input type="number" step="0.01" name="prix_unitaire" class="form-control" required value="<?= htmlspecialchars($commande['prix_unitaire']) ?>">
        </div>

        <button type="submit" class="btn-send">Enregistrer les modifications</button>
        <a href="liste_commande.php" style="display:block; text-align:center; margin-top:15px; color:#475569; text-decoration:none; font-size:14px;">Annuler</a>
    </form>
</div>

</body>
</html>