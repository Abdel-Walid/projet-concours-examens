<?php
session_start();

$commandes = [];
$message_erreur = "";
$message_succes = $_SESSION['message_succes'] ?? "";
unset($_SESSION['message_succes']); // Efface le message après affichage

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

// Récupération des données depuis la table 'commandes'
if ($bdd !== null) {
    try {
        $reponse = $bdd->query("SELECT * FROM commandes ORDER BY date_commande DESC");
        $commandes = $reponse->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $message_erreur = "Erreur lors de la récupération : " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Commandes</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', sans-serif; }
        body { background: #f0f4f8; color: #1e293b; }
        
        header { background: #ffffff; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 1000; }
        .nav-container { max-width: 1200px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; padding: 18px 20px; }
        .brand { font-size: 22px; font-weight: 700; color: #2563eb; text-decoration: none; text-transform: uppercase; letter-spacing: 0.5px; }
        .nav-links { display: flex; align-items: center; gap: 25px; list-style: none; }
        .nav-links a { text-decoration: none; color: #475569; font-weight: 600; font-size: 15px; }
        .nav-links a:hover { color: #2563eb; }

        .table-container { max-width: 1100px; margin: 50px auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        h1 { color: #0f172a; margin-bottom: 25px; font-size: 24px; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 15px; text-align: left; }
        th, td { padding: 14px; border-bottom: 1px solid #e2e8f0; vertical-align: middle; }
        th { background-color: #f8fafc; color: #475569; font-weight: 700; }
        tr:hover { background-color: #f1f5f9; }

        .badge-total { font-weight: 700; color: #059669; }
        
        /* Styles des boutons d'action */
        .btn-action { display: inline-block; padding: 6px 12px; border-radius: 4px; text-decoration: none; font-size: 13px; font-weight: 600; border: none; cursor: pointer; margin-right: 5px; }
        .btn-edit { background: #f59e0b; color: white; }
        .btn-edit:hover { background: #d97706; }
        .btn-delete { background: #ef4444; color: white; }
        .btn-delete:hover { background: #dc2626; }

        .alert { padding: 12px; border-radius: 6px; margin-bottom: 20px; font-size: 14px; font-weight: 500; }
        .alert-success { background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; }
        .alert-error { background: #fee2e2; border: 1px solid #fca5a5; color: #991b1b; }
        .empty-msg { text-align: center; color: #64748b; padding: 30px; font-style: italic; }
        footer{ background:#111827; color:white; text-align:center; padding:30px;}
    </style>
</head>
<body>

<?php include 'header.php'; ?>

<div class="table-container">
    <h1>📋 Historique des Commandes</h1>

    <?php if (!empty($message_succes)): ?>
        <div class="alert alert-success"><?= htmlspecialchars($message_succes) ?></div>
    <?php endif; ?>
    <?php if (!empty($message_erreur)): ?>
        <div class="alert alert-error"><?= htmlspecialchars($message_erreur) ?></div>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Client</th>
                <th>Produit / Module</th>
                <th>Quantité</th>
                <th>Prix Unitaire</th>
                <th>Montant Total</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($commandes)): ?>
                <?php foreach ($commandes as $commande): ?>
                    <tr>
                        <td>#<?= htmlspecialchars($commande['id'] ?? '') ?></td>
                        <td><strong><?= htmlspecialchars($commande['nom_client'] ?? '') ?></strong></td>
                        <td><?= htmlspecialchars($commande['produit'] ?? '') ?></td>
                        <td><?= htmlspecialchars($commande['quantite'] ?? '') ?></td>
                        <td><?= number_format($commande['prix_unitaire'] ?? 0, 2, ',', ' ') ?></td>
                        <td class="badge-total"><?= number_format($commande['montant'] ?? 0, 2, ',', ' ') ?></td>
                        <td><?= isset($commande['date_commande']) ? date('d/m/Y H:i', strtotime($commande['date_commande'])) : 'N/A' ?></td>
                        <td>
                            <a href="modifier_commande.php?id=<?= $commande['id'] ?>" class="btn-action btn-edit">✏️ Modifier</a>
                            
                            <form action="supprimer_commande.php" method="POST" style="display:inline;" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette commande ?');">
                                <input type="hidden" name="id" value="<?= $commande['id'] ?>">
                                <button type="submit" name="action" value="supprimer" class="btn-action btn-delete">🗑️ Supprimer</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8" class="empty-msg">Aucune commande trouvée dans la table 'commandes'.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php include 'footer.php'; ?>
</body>
</html>