<?php
// Inclusion du fichier de configuration
require_once 'config.php';

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = filter_input(INPUT_POST, 'nom', FILTER_SANITIZE_SPECIAL_CHARS);
    $prenom = filter_input(INPUT_POST, 'prenom', FILTER_SANITIZE_SPECIAL_CHARS);
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'] ?? '';

    if (empty($nom) || empty($prenom) || empty($email) || empty($password)) {
        $error = "Veuillez remplir tous les champs obligatoires.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format d'email invalide.";
    } elseif (strlen($password) < 6) {
        $error = "Le mot de passe doit contenir au moins 6 caractères.";
    } else {
        try {
            // 1. Vérifier si l'email existe déjà
            $stmt = $pdo->prepare("SELECT id FROM candidat WHERE email = ?");
            $stmt->execute([$email]);
            
            if ($stmt->rowCount() > 0) {
                $error = "Cette adresse email est déjà utilisée.";
            } else {
                // 2. Hacher le mot de passe de manière sécurisée
                $hashed_password = password_hash($password, PASSWORD_BCRYPT);

                // 3. Insérer l'utilisateur dans la base de données
                $sql = "INSERT INTO candidat (nom, prenom, email, mot_de_passe) VALUES (?, ?, ?, ?)";
                $insertStmt = $pdo->prepare($sql);
                $insertStmt->execute([$nom, $prenom, $email, $hashed_password]);

                $success = "Inscription réussie ! Vous pouvez maintenant vous connecter.";
                // Réinitialisation des champs pour vider le formulaire
                $nom = $prenom = $email = "";
            }
        } catch (PDOException $e) {
            $error = "Une erreur est survenue lors de l'inscription : " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', system-ui, sans-serif; }
        body { background: #f0f4f8; display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 20px; }
        .card { background: white; width: 100%; max-width: 450px; padding: 30px; border-radius: 12px; box-shadow: 0 8px 24px rgba(149, 157, 165, 0.15); }
        h2 { color: #1e293b; margin-bottom: 24px; font-size: 24px; text-align: center; font-weight: 600; }
        .form-row { display: flex; gap: 15px; margin-bottom: 20px; }
        .form-group { margin-bottom: 20px; flex: 1; }
        .form-row .form-group { margin-bottom: 0; }
        label { display: block; margin-bottom: 8px; color: #475569; font-size: 14px; font-weight: 500; }
        input { width: 100%; padding: 12px 16px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 15px; outline: none; transition: border-color 0.2s; }
        input:focus { border-color: #10b981; box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1); }
        .btn { width: 100%; padding: 12px; background: #10b981; color: white; border: none; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer; transition: background 0.2s; margin-top: 10px; }
        .btn:hover { background: #059669; }
        .switch-link { text-align: center; margin-top: 20px; font-size: 14px; color: #64748b; }
        .switch-link a { color: #10b981; text-decoration: none; font-weight: 600; }
        .switch-link a:hover { text-decoration: underline; }
        .alert { padding: 12px; border-radius: 6px; font-size: 14px; margin-bottom: 20px; text-align: center; }
        .alert-danger { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #86efac; }
    </style>
</head>
<body>

<div class="card">
    <h2>Créer un compte</h2>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form action="inscription.php" method="POST">
        <div class="form-row">
            <div class="form-group">
                <label for="nom">Nom</label>
                <input type="text" id="nom" name="nom" required placeholder="Dupont" value="<?= isset($nom) ? htmlspecialchars($nom) : '' ?>">
            </div>
            <div class="form-group">
                <label for="prenom">Prénom</label>
                <input type="text" id="prenom" name="prenom" required placeholder="Jean" value="<?= isset($prenom) ? htmlspecialchars($prenom) : '' ?>">
            </div>
        </div>

        <div class="form-group">
            <label for="email">Adresse Email</label>
            <input type="email" id="email" name="email" required placeholder="jean.dupont@exemple.com" value="<?= isset($email) ? htmlspecialchars($email) : '' ?>">
        </div>

        <div class="form-group">
            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password" required placeholder="6 caractères minimun.">
        </div>

        <button type="submit" class="btn">S'inscrire</button>

        <p class="switch-link">
            Déjà inscrit ? <a href="connexion.php">Se connecter</a>
        </p>
    </form>
</div>

</body>
</html>