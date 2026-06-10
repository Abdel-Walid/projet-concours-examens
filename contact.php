<?php
session_start();
$est_connecte = isset($_SESSION['user_id']);

$message_succes = "";
$message_erreur = "";

// Traitement du formulaire après soumission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $adresse = trim($_POST['adresse'] ?? '');
    $description = trim($_POST['description'] ?? '');

    // Vérification que tous les champs sont bien remplis
    if (!empty($nom) && !empty($prenom) && !empty($adresse) && !empty($description)) {
        $bdd = null;

        // --- Tentative 1 : Port standard 3306 (Pour la majorité des PC et serveurs en ligne) ---
        try {
            $bdd = new PDO('mysql:host=localhost;dbname=concours;charset=utf8', 'root', '');
            $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            
            // --- Tentative 2 : Port alternatif 3308 (Secours automatique pour ton PC) ---
            try {
                $bdd = new PDO('mysql:host=localhost;port=3308;dbname=concours;charset=utf8', 'root', '');
                $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e2) {
                // Si les deux ports échouent, on récupère l'erreur finale
                $message_erreur = "Erreur de connexion à la base de données : " . $e2->getMessage();
            }
        }

        // Si l'une des deux connexions a réussi, on procède à l'insertion
        if ($bdd !== null) {
            try {
                // Préparation de la requête d'insertion sécurisée
                $requete = $bdd->prepare("INSERT INTO contacts (nom, prenom, adresse, description) VALUES (:nom, :prenom, :adresse, :description)");
                
                // Exécution avec les variables récupérées du formulaire
                $requete->execute([
                    'nom' => $nom,
                    'prenom' => $prenom,
                    'adresse' => $adresse,
                    'description' => $description
                ]);

                $message_succes = "Votre message a bien été enregistré dans notre système !";
                
            } catch (PDOException $e) {
                $message_erreur = "Erreur d'écriture dans la table : " . $e->getMessage();
            }
        }
    } else {
        $message_erreur = "Veuillez remplir tous les champs du formulaire.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contactez-nous</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', sans-serif; }
        body { background: #f0f4f8; color: #1e293b; }
        
        /* Entête de navigation uniforme avec alignement à gauche */
        header { background: #ffffff; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 1000; }
        .nav-container { max-width: 1200px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; padding: 18px 20px; }
        
        /* Style du logo / nom de marque à gauche */
        .brand { font-size: 22px; font-weight: 700; color: #2563eb; text-decoration: none; text-transform: uppercase; letter-spacing: 0.5px; }

        .nav-links { display: flex; align-items: center; gap: 25px; list-style: none; }
        .nav-links a { text-decoration: none; color: #475569; font-weight: 600; font-size: 15px; transition: color 0.2s ease; }
        .nav-links a:hover { color: #2563eb; }
        
        .btn-auth { background: #2563eb; color: white !important; padding: 10px 20px; border-radius: 8px; box-shadow: 0 4px 6px rgba(37, 99, 235, 0.15); transition: all 0.2s ease !important; }
        .btn-auth:hover { background: #1d4ed8; transform: translateY(-1px); box-shadow: 0 6px 12px rgba(37, 99, 235, 0.2); }

        /* Conteneur de Formulaire */
        .form-container { max-width: 600px; margin: 50px auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        h1 { color: #0f172a; margin-bottom: 20px; font-size: 24px; text-align: center; }
        
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 6px; font-weight: 600; color: #334155; font-size: 14px; }
        .form-control { width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 15px; outline: none; transition: border-color 0.2s; }
        .form-control:focus { border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1); }
        textarea.form-control { resize: vertical; min-height: 120px; }
        
        .btn-send { width: 100%; padding: 12px; background: #2563eb; color: white; border: none; border-radius: 6px; font-size: 16px; font-weight: 600; cursor: pointer; transition: background 0.2s; }
        .btn-send:hover { background: #1d4ed8; }

        .alert { padding: 12px; border-radius: 6px; margin-bottom: 20px; font-size: 14px; font-weight: 500; }
        .alert-success { background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; }
        .alert-error { background: #fee2e2; border: 1px solid #fca5a5; color: #991b1b; }
        footer{ background:#111827; color:white; text-align:center; padding:30px;}
    </style>
</head>
<body>

<?php include 'header.php'; ?>

<div class="form-container">
    <h1>📩 Formulaire de Contact</h1>

    <?php if (!empty($message_succes)): ?>
        <div class="alert alert-success"><?= htmlspecialchars($message_succes) ?></div>
    <?php endif; ?>
    <?php if (!empty($message_erreur)): ?>
        <div class="alert alert-error"><?= htmlspecialchars($message_erreur) ?></div>
    <?php endif; ?>

    <form action="contact.php" method="POST">
        <div class="form-group">
            <label for="nom">Nom</label>
            <input type="text" name="nom" id="nom" class="form-control" required placeholder="Votre nom">
        </div>

        <div class="form-group">
            <label for="prenom">Prénom</label>
            <input type="text" name="prenom" id="prenom" class="form-control" required placeholder="Votre prénom">
        </div>

        <div class="form-group">
            <label for="adresse">Email</label>
            <input type="email" name="adresse" id="adresse" class="form-control" required placeholder="Ex: email@domaine.com">
        </div>

        <div class="form-group">
            <label for="description">Description / Votre Message</label>
            <textarea name="description" id="description" class="form-control" required placeholder="Décrivez votre demande en détail..."></textarea>
        </div>

        <button type="submit" class="btn-send">Envoyer le message</button>
    </form>
</div>
<?php include 'footer.php'; ?>
</body>
</html>