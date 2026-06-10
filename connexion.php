<?php
// 1. Démarrer la session en tout premier (obligatoire pour stocker les infos de connexion)
session_start();

// 2. Inclusion du fichier de configuration de la base de données
require_once 'config.php';

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupération et nettoyage des données reçues du formulaire
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = "Veuillez remplir tous les champs.";
    } else {
        try {
            // Récupérer le candidat correspondant à l'email
            $stmt = $pdo->prepare("SELECT * FROM candidat WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            // Vérifier si l'utilisateur existe et si le mot de passe correspond au hash BCRYPT
            if ($user && password_verify($password, $user['mot_de_passe'])) {
                
                // Connexion réussie : On stocke les infos nécessaires dans la Session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_nom'] = $user['nom'];
                $_SESSION['user_prenom'] = $user['prenom'];
                $_SESSION['user_email'] = $user['email'];

                // REDIRECTION : Envoi immédiat du candidat vers son tableau de bord
                header("Location:   dashboard.php");
                exit; // Bloque l'exécution du reste du script après la redirection
                
            } else {
                $error = "Email ou mot de passe incorrect.";
            }
        } catch (PDOException $e) {
            $error = "Une erreur est survenue lors de la connexion : " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', system-ui, sans-serif; }
        body { background: #f0f4f8; display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 20px; }
        .card { background: white; width: 100%; max-width: 400px; padding: 30px; border-radius: 12px; box-shadow: 0 8px 24px rgba(149, 157, 165, 0.15); }
        h2 { color: #1e293b; margin-bottom: 24px; font-size: 24px; text-align: center; font-weight: 600; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; color: #475569; font-size: 14px; font-weight: 500; }
        input { width: 100%; padding: 12px 16px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 15px; outline: none; transition: border-color 0.2s; }
        input:focus { border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1); }
        .btn { width: 100%; padding: 12px; background: #2563eb; color: white; border: none; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer; transition: background 0.2s; margin-top: 10px; }
        .btn:hover { background: #1d4ed8; }
        .switch-link { text-align: center; margin-top: 20px; font-size: 14px; color: #64748b; }
        .switch-link a { color: #2563eb; text-decoration: none; font-weight: 600; }
        .switch-link a:hover { text-decoration: underline; }
        .alert { padding: 12px; border-radius: 6px; font-size: 14px; margin-bottom: 20px; text-align: center; }
        .alert-danger { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #86efac; }
    </style>
</head>
<body>

<div class="card">
    <h2>Se connecter</h2>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form action="connexion.php" method="POST">
        <div class="form-group">
            <label for="email">Adresse Email</label>
            <input type="email" id="email" name="email" required placeholder="nom@exemple.com" value="<?= isset($email) ? htmlspecialchars($email) : '' ?>">
        </div>

        <div class="form-group">
            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password" required placeholder="••••••••">
        </div>

        <button type="submit" class="btn">Connexion</button>

        <p class="switch-link">
            Pas encore de compte ? <a href="inscription.php">S'inscrire</a>
        </p>
    </form>
</div>

</body>
</html>