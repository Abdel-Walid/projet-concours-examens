<?php
session_start();

$message_succes = "";
$message_erreur = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom_client = trim($_POST['nom_client'] ?? '');
    $produit = trim($_POST['produit'] ?? '');
    $quantite = intval($_POST['quantite'] ?? 0);
    $prix_unitaire = floatval($_POST['prix_unitaire'] ?? 0);

    if (!empty($nom_client) && !empty($produit) && $quantite > 0 && $prix_unitaire > 0) {
        $bdd = null;

        // --- Tentative de connexion automatique (Port 3306 puis 3308) ---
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

        if ($bdd !== null) {
            try {
                // Calcul automatique du montant à insérer en base de données
                $montant = $quantite * $prix_unitaire;

                // Requête adaptée avec ta colonne 'montant'
                $requete = $bdd->prepare("INSERT INTO commandes (nom_client, produit, quantite, prix_unitaire, montant, date_commande) VALUES (:nom_client, :produit, :quantite, :prix_unitaire, :montant, NOW())");
                
                $requete->execute([
                    'nom_client'    => $nom_client,
                    'produit'       => $produit,
                    'quantite'      => $quantite,
                    'prix_unitaire' => $prix_unitaire,
                    'montant'       => $montant
                ]);

                $message_succes = "🎉 Commande enregistrée avec succès !";
            } catch (PDOException $e) {
                $message_erreur = "❌ Erreur SQL : " . $e->getMessage();
            }
        }
    } else {
        $message_erreur = "Veuillez remplir tous les champs correctement.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Passer une Commande</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', sans-serif; }
        body { background: #f0f4f8; color: #1e293b; }
        
        header { background: #ffffff; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 1000; }
        .nav-container { max-width: 1200px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; padding: 18px 20px; }
        .brand { font-size: 22px; font-weight: 700; color: #2563eb; text-decoration: none; text-transform: uppercase; letter-spacing: 0.5px; }
        .nav-links { display: flex; align-items: center; gap: 25px; list-style: none; }
        .nav-links a { text-decoration: none; color: #475569; font-weight: 600; font-size: 15px; }
        .nav-links a:hover { color: #2563eb; }

        .form-container { max-width: 600px; margin: 50px auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        h1 { color: #0f172a; margin-bottom: 25px; font-size: 24px; text-align: center; }
        
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 6px; font-weight: 600; color: #334155; font-size: 14px; }
        .form-control { width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 15px; outline: none; }
        .form-control:focus { border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1); }
        
        .btn-send { width: 100%; padding: 12px; background: #059669; color: white; border: none; border-radius: 6px; font-size: 16px; font-weight: 600; cursor: pointer; transition: background 0.2s; }
        .btn-send:hover { background: #047857; }

        .alert { padding: 12px; border-radius: 6px; margin-bottom: 20px; font-size: 14px; font-weight: 500; }
        .alert-success { background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; }
        .alert-error { background: #fee2e2; border: 1px solid #fca5a5; color: #991b1b; }
        footer{ background:#111827; color:white; text-align:center; padding:30px;}
    </style>
</head>
<body>

<?php include 'header.php'; ?>

<div class="form-container">
    <h1>📦 Enregistrer une Commande</h1>

    <?php if (!empty($message_succes)): ?>
        <div class="alert alert-success"><?= htmlspecialchars($message_succes) ?></div>
    <?php endif; ?>
    <?php if (!empty($message_erreur)): ?>
        <div class="alert alert-error"><?= htmlspecialchars($message_erreur) ?></div>
    <?php endif; ?>

    <form action="commande.php" method="POST">
        <div class="form-group">
            <label for="nom_client">Nom du Client</label>
            <input type="text" name="nom_client" id="nom_client" class="form-control" required placeholder="Nom complet de l'acheteur">
        </div>

        <div class="form-group">
            <label for="produit">Désignation du Produit / Service</label>
            <input type="text" name="produit" id="produit" class="form-control" required placeholder="Ex: Pack de préparation">
        </div>

        <div class="form-group">
            <label for="quantite">Quantité</label>
            <input type="number" name="quantite" id="quantite" class="form-control" required min="1" value="1">
        </div>

        <div class="form-group">
            <label for="prix_unitaire">Prix Unitaire (FCFA / €)</label>
            <input type="number" step="0.01" name="prix_unitaire" id="prix_unitaire" class="form-control" required placeholder="Ex: 5000">
        </div>

        <button type="submit" class="btn-send">Valider la commande</button>
    </form>
</div>
<?php include 'footer.php'; ?>
</body>
</html>