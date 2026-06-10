<?php
session_start();

// Sécurité : Vérifier si le candidat est connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: connexion.php");
    exit;
}

// Récupération des informations de la session (nom de l'utilisateur par exemple)
$nom_utilisateur = $_SESSION['user_nom'] ?? 'Candidat';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de Bord - Évaluation</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', system-ui, sans-serif; }
        body { background: #f0f4f8; color: #1e293b; display: flex; min-height: 100vh; }

        /* --- MENU LATÉRAL GAUCHE (SIDEBAR) --- */
        .sidebar {
            width: 280px;
            background: #1e293b; /* Bleu ardoise foncé */
            color: #f8fafc;
            padding: 30px 20px;
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            display: flex;
            flex-direction: column;
            box-shadow: 4px 0 10px rgba(0, 0, 0, 0.05);
        }

        .sidebar .brand {
            font-size: 20px;
            font-weight: 700;
            color: #3b82f6;
            margin-bottom: 40px;
            text-align: center;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .nav-links {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 10px;
            flex-grow: 1; /* Permet de pousser les boutons du bas vers le bas */
        }

        .nav-links a {
            display: block;
            color: #cbd5e1;
            text-decoration: none;
            padding: 12px 15px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 15px;
            transition: all 0.2s ease;
        }

        .nav-links a:hover {
            background: #334155;
            color: #ffffff;
            padding-left: 20px;
        }

        /* Séparateur visuel avant les options de compte */
        .menu-separator {
            border-top: 1px solid #334155;
            margin: 15px 0;
            list-style: none;
        }

        /* Style spécifique pour le bouton Contact */
        .btn-contact {
            background: rgba(59, 130, 246, 0.1);
            color: #60a5fa !important;
            border: 1px solid rgba(59, 130, 246, 0.2);
        }
        
        .btn-contact:hover {
            background: #2563eb !important;
            color: #ffffff !important;
        }

        /* Style spécifique pour le bouton Déconnexion */
        .btn-logout {
            background: rgba(239, 68, 68, 0.1);
            color: #f87171 !important;
            border: 1px solid rgba(239, 68, 68, 0.2);
        }

        .btn-logout:hover {
            background: #dc2626 !important;
            color: #ffffff !important;
        }

        /* --- CONTENU PRINCIPAL --- */
        .main-content {
            margin-left: 280px; /* Laisse la place pour la sidebar fixe */
            flex-grow: 1;
            padding: 40px;
            background: #f8fafc;
        }

        .welcome-header {
            background: #ffffff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.02);
            margin-bottom: 30px;
        }

        .welcome-header h1 {
            color: #0f172a;
            font-size: 26px;
            margin-bottom: 8px;
        }

        .welcome-header p {
            color: #64748b;
            font-size: 16px;
        }

        /* Grille des modules de Quiz */
        .quiz-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
        }

        .quiz-card {
            background: #ffffff;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.02);
            border: 1px solid #e2e8f0;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .quiz-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05);
        }

        .quiz-icon {
            font-size: 32px;
            margin-bottom: 15px;
        }

        .quiz-title {
            font-size: 18px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 10px;
        }

        .quiz-desc {
            font-size: 14px;
            color: #64748b;
            line-height: 1.5;
            margin-bottom: 20px;
            flex-grow: 1;
        }

        .btn-quiz {
            display: block;
            text-align: center;
            padding: 10px 15px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
            font-size: 14px;
            transition: background 0.2s;
        }

        .btn-quiz:hover {
            background: #1d4ed8;
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="brand">PREPAGagnant</div>
        
        <ul class="nav-links">
            <li><a href="dashboard.php" style="background: #334155; color: white;">🏠 Accueil </a></li>
            <li><a href="test_aptitude_logique.php">🧠 Aptitude Logique</a></li>
            <li><a href="quiz_informatique_tech.php">💻 Informatique & Technologies</a></li>
            <li><a href="quiz_culture_general.php">🌍 Culture Générale</a></li>
            <li><a href="examens_concours.php">📚 Examens & Concours</a></li>
            <li><a href="commande.php">📦 Passer une commande</a></li>
            <li><a href="liste_commande.php">📋 Liste des commandes</a></li>
            
            <div style="flex-grow: 1;"></div>
            
            <li class="menu-separator"></li>
            
            <li><a href="contact.php" class="btn-contact">📩 Contactez-nous</a></li>
            <li><a href="index.php" class="btn-logout">❌ Déconnexion</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="welcome-header">
            <h1>Ravi de vous revoir, <?= htmlspecialchars($nom_utilisateur) ?> 👋</h1>
            <p>Sélectionnez un module ci-dessous pour démarrer votre évaluation chronométrée ou accéder à vos espaces de préparation.</p>
        </div>

        <div class="quiz-grid">
            <div class="quiz-card">
                <div>
                    <div class="quiz-icon">🧠</div>
                    <div class="quiz-title">Aptitude Logique</div>
                    <div class="quiz-desc">Évaluez vos capacités de raisonnement, de suite logique, de suites numériques et de résolution de problèmes complexes.</div>
                </div>
                <a href="test_aptitude_logique.php" class="btn-quiz">Lancer le test</a>
            </div>

            <div class="quiz-card">
                <div>
                    <div class="quiz-icon">💻</div>
                    <div class="quiz-title">Informatique & Technologies</div>
                    <div class="quiz-desc">Testez vos compétences techniques sur la programmation (PHP, Java, Python), le SQL, l'administration Linux et le réseau.</div>
                </div>
                <a href="quiz_informatique_tech.php" class="btn-quiz">Lancer le test</a>
            </div>

            <div class="quiz-card">
                <div>
                    <div class="quiz-icon">🌍</div>
                    <div class="quiz-title">Culture Générale</div>
                    <div class="quiz-desc">Mesurez vos connaissances générales sur l'histoire, la géographie, l'actualité institutionnelle et la culture globale.</div>
                </div>
                <a href="quiz_culture_general.php" class="btn-quiz">Lancer le test</a>
            </div>

            <div class="quiz-card">
                <div>
                    <div class="quiz-icon">📚</div>
                    <div class="quiz-title">Examens & Concours</div>
                    <div class="quiz-desc">Accédez aux ressources de préparation, anciennes épreuves corrigées et fiches d'accompagnement pour maximiser vos chances de réussite.</div>
                </div>
                <a href="examens_concours.php" class="btn-quiz">Accéder aux ressources</a>
            </div>
        </div>
    </div>

</body>
</html>