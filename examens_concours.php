<?php
session_start();

// Sécurité : Vérifier si le candidat est connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: connexion.php");
    exit;
}

$nom_utilisateur = $_SESSION['user_nom'] ?? 'Candidat';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Examens & Concours - Ressources</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', system-ui, sans-serif; }
        body { background: #f0f4f8; color: #1e293b; display: flex; min-height: 100vh; }

        /* --- MENU LATÉRAL GAUCHE (SIDEBAR) --- */
        .sidebar {
            width: 280px;
            background: #1e293b;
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
            flex-grow: 1;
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

        .menu-separator {
            border-top: 1px solid #334155;
            margin: 15px 0;
            list-style: none;
        }

        .btn-contact {
            background: rgba(59, 130, 246, 0.1);
            color: #60a5fa !important;
            border: 1px solid rgba(59, 130, 246, 0.2);
        }
        
        .btn-contact:hover {
            background: #2563eb !important;
            color: #ffffff !important;
        }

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
            margin-left: 280px;
            flex-grow: 1;
            padding: 40px;
            background: #f8fafc;
        }

        .page-header {
            background: #ffffff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.02);
            margin-bottom: 30px;
        }

        .page-header h1 {
            color: #0f172a;
            font-size: 26px;
            margin-bottom: 8px;
        }

        .page-header p {
            color: #64748b;
            font-size: 16px;
        }

        /* Section des annales / sujets */
        .section-title {
            font-size: 20px;
            color: #0f172a;
            margin-bottom: 20px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .resource-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .resource-item {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: box-shadow 0.2s;
        }

        .resource-item:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
        }

        .resource-info h3 {
            font-size: 16px;
            color: #1e293b;
            margin-bottom: 4px;
        }

        .resource-info p {
            font-size: 13px;
            color: #64748b;
        }

        .badge {
            display: inline-block;
            padding: 4px 8px;
            font-size: 11px;
            font-weight: 700;
            border-radius: 4px;
            margin-right: 8px;
            text-transform: uppercase;
        }

        .badge-pdf { background: #fee2e2; color: #991b1b; }
        .badge-year { background: #e0f2fe; color: #0369a1; }

        .btn-download {
            background: #2563eb;
            color: white;
            text-decoration: none;
            padding: 10px 18px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            transition: background 0.2s;
        }

        .btn-download:hover {
            background: #1d4ed8;
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="brand">E-Concours</div>
        
        <ul class="nav-links">
            <li><a href="dashboard.php">🏠 Accueil BDD</a></li>
            <li><a href="test_aptitude_logique.php">🧠 Aptitude Logique</a></li>
            <li><a href="quiz_informatique_tech.php">💻 Informatique Technique</a></li>
            <li><a href="quiz_culture_general.php">🌍 Culture Générale</a></li>
            <li><a href="examens_concours.php" style="background: #334155; color: white;">📚 Examens & Concours</a></li>
            
            <div style="flex-grow: 1;"></div>
            
            <li class="menu-separator"></li>
            
            <li><a href="contact.php" class="btn-contact">📩 Contactez-nous</a></li>
            <li><a href="index.php" class="btn-logout">❌ Déconnexion</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="page-header">
            <h1>📚 Annales & Sujets de Concours</h1>
            <p>Consultez et téléchargez les anciennes épreuves pour vous exercer en conditions réelles d'examen.</p>
        </div>

        <h2 class="section-title">📥 Téléchargement des Épreuves Précédentes</h2>
        
        <div class="resource-list">
            
            <div class="resource-item">
                <div class="resource-info">
                    <h3><span class="badge badge-pdf">PDF</span>Culture Générale</h3>
                    <p><span class="badge badge-year">Session Précédente</span> Questions à choix multiples et sujets.</p>
                </div>
                <a href="SUJET  MAI (11) 2 (3).pdf" class="btn-download" download>Télécharger</a>
            </div>

            <div class="resource-item">
                <div class="resource-info">
                    <h3><span class="badge badge-pdf">PDF</span>Sujet d'Aptitude Numérique et Logique-</h3>
                    <p><span class="badge badge-year">Session Précédente</span> Tests psychotechniques, suites logiques et problèmes mathématiques résolus.</p>
                </div>
                <a href="SUJET  MAI (16).pdf" class="btn-download" download>Télécharger</a>
            </div>

            <div class="resource-item">
                <div class="resource-info">
                    <h3><span class="badge badge-pdf">PDF</span>Annales de Culture Générale & Actualités-</h3>
                    <p><span class="badge badge-year">Synthèse</span> Questions à choix multiples et sujets de rédaction sur l'histoire et les institutions locales.</p>
                </div>
                <a href="SUJET  MAI (08) 2 (2).pdf" class="btn-download" download>Télécharger</a>
            </div>

        </div>
    </div>

</body>
</html>